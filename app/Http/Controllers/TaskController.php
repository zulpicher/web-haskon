<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Group;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use App\Notifications\TaskActivityNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $allowedTabs = $isAdmin ? ['all', 'incoming', 'sent'] : ['incoming', 'sent'];
        $defaultTab = $isAdmin ? 'all' : 'incoming';

        $activeTab = $request->query('tab', $defaultTab);
        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = $defaultTab;
        }

        $applyTabScope = function (Builder $q) use ($activeTab, $user) {
            if ($activeTab === 'incoming') {
                $q->whereHas('assignees', fn (Builder $sub) => $sub->where('users.id', $user->id));
            } elseif ($activeTab === 'sent') {
                $q->where('created_by', $user->id);
            }
        };

        $incomingCount = Task::whereHas('assignees', fn (Builder $sub) => $sub->where('users.id', $user->id))->count();
        $sentCount = Task::where('created_by', $user->id)->count();
        $allCount = $isAdmin ? Task::count() : null;

        $query = Task::with([
            'creator',
            'assignees',
            'group',
            'comments.user',
        ]);

        $applyTabScope($query);

        // Deep-link spesifik dari notifikasi (?task_id=...)
        if ($request->filled('task_id')) {
            $query->where('tasks.id', (int) $request->query('task_id'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function (Builder $sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('group_id')) {
            $query->where('group_id',$request->group_id);
        }

        if ($request->boolean('overdue')) {$query->whereNotNull('due_date')
                ->whereDate('due_date', '<', today())
                ->whereNotIn('status', ['completed', 'cancelled']);
        }

        $tasks =$query
            ->orderByRaw("FIELD(status, 'in_progress', 'todo', 'completed', 'cancelled')")
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $groups = Group::with('users:id,name')->orderBy('name')->get();

        $summaryBase = Task::query();
        $applyTabScope($summaryBase);

        $totalTasks = (clone$summaryBase)->count();
        $todoTasks = (clone$summaryBase)->where('status', 'todo')->count();
        $inProgressTasks = (clone$summaryBase)->where('status', 'in_progress')->count();
        $completedTasks = (clone$summaryBase)->where('status', 'completed')->count();
        $overdueTasks = (clone$summaryBase)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();

        return view('tasks.index', compact(
            'tasks',
            'groups',
            'activeTab',
            'incomingCount',
            'sentCount',
            'allCount',
            'totalTasks',
            'todoTasks',
            'inProgressTasks',
            'completedTasks',
            'overdueTasks'
        ));
    }

    public function store(TaskRequest $request)
    {
        $user =$request->user();
        $validated =$request->validated();

        $assignedUserIds =$this->validateGroupAssignees(
            (int) $validated['group_id'],$validated['assigned_to']
        );

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'created_by' => $user->id,
            'group_id' => $validated['group_id'],
            'status' => $validated['status'] ?? 'todo',
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'] ?? null,
        ]);

        $task->assignees()->sync($assignedUserIds);

        $newAssignees = User::whereIn('id',$assignedUserIds)
            ->where('id', '!=', $user->id)
            ->get();

        foreach ($newAssignees as $assignee) {$assignee->notify(new TaskActivityNotification(
                task: $task,
                type: 'assigned',
                title: 'Tugas Baru Masuk',
                message: "{$user->name} menugaskan Anda pada \"{$task->title}\".",
                actorName: $user->name,
                targetTab: 'incoming',
            ));
        }

        $redirectTab =$user->isAdmin()
            ? 'all'
            : ($assignedUserIds->contains($user->id) ? 'incoming' : 'sent');

        return redirect()
            ->route('tasks.index', ['tab' => $redirectTab])
            ->with('success', 'Task berhasil dibuat.');
    }

    public function update(TaskRequest $request, Task$task)
    {
        $actor =$request->user();

        abort_unless(
            $task->canBeManagedBy($actor),
            403,
            'Hanya pembuat task atau Admin yang dapat mengedit task ini.'
        );

        $validated =$request->validated();

        $assignedUserIds =$this->validateGroupAssignees(
            (int) $validated['group_id'],$validated['assigned_to']
        );

        $newStatus = $validated['status'] ?? $task->status;
        $completedAt =$newStatus === 'completed'
            ? ($task->completed_at ?? now())
            : null;

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'group_id' => $validated['group_id'],
            'status' => $newStatus,
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'] ?? null,
            'completed_at' => $completedAt,
        ]);

        $syncResult = $task->assignees()->sync($assignedUserIds);

        $newlyAttachedIds = collect($syncResult['attached'] ?? [])
            ->filter(fn ($id) => (int) $id !== (int)$actor->id);

        if ($newlyAttachedIds->isNotEmpty()) {
            $newUsers = User::whereIn('id',$newlyAttachedIds)->get();

            foreach ($newUsers as $assignee) {$assignee->notify(new TaskActivityNotification(
                    task: $task,
                    type: 'assigned',
                    title: 'Tugas Baru Masuk',
                    message: "{$actor->name} menambahkan Anda ke task \"{$task->title}\".",
                    actorName: $actor->name,
                    targetTab: 'incoming',
                ));
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Task berhasil diperbarui.');
    }

    public function destroy(Request $request, Task$task)
    {
        abort_unless(
            $task->canBeManagedBy($request->user()),
            403,
            'Hanya pembuat task atau Admin yang dapat menghapus task ini.'
        );

        $task->delete();

        return redirect()
            ->back()
            ->with('success', 'Task berhasil dihapus.');
    }

    public function updateStatus(Request $request, Task$task)
    {
        $actor =$request->user();

        abort_unless(
            $task->canUpdateStatusBy($actor),
            403,
            'Anda tidak memiliki izin untuk mengubah status task ini.'
        );

        $validated =$request->validate([
            'status' => 'required|in:todo,in_progress,completed,cancelled',
            'completion_note' => 'nullable|string|max:2000',
            'attachment' => [
                'nullable',
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,txt,zip',
            ],
        ], [
            'completion_note.max' => 'Catatan penyelesaian maksimal 2000 karakter.',
            'attachment.file' => 'Lampiran harus berupa file yang valid.',
            'attachment.max' => 'Ukuran lampiran maksimal 10 MB.',
            'attachment.mimes' => 'Format lampiran tidak didukung (gunakan jpg, png, webp, pdf, doc, xls, txt, atau zip).',
        ]);

        $isFinishing = in_array($validated['status'], ['completed', 'cancelled'], true);$hasAttachment = $isFinishing &&$request->hasFile('attachment');

        $task->hasCompletionAttachment =$hasAttachment;

        $task->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
            'completion_note' => $isFinishing
                ? ($validated['completion_note'] ?? $task->completion_note)
                : null,
        ]);

        if ($hasAttachment) {
            $file =$request->file('attachment');
            $attachmentPath =$file->store('task-comments', 'local');

            $defaultCaption =$validated['status'] === 'cancelled'
                ? 'Lampiran pembatalan pekerjaan.'
                : 'Dokumentasi penyelesaian pekerjaan.';

            TaskComment::create([
                'task_id' => $task->id,
                'user_id' => $actor->id,
                'comment' => filled($validated['completion_note'] ?? null)
                    ? trim($validated['completion_note'])
                    : $defaultCaption,
                'is_system' => false,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $file->getClientOriginalName(),
                'attachment_mime' => $file->getMimeType(),
                'attachment_size' => $file->getSize(),
            ]);
        }

        return redirect()->back()->with('success', 'Status task berhasil diperbarui.');
    }

    private function validateGroupAssignees(int $groupId, array$assignedTo)
    {
        $group = Group::with('users:id')->findOrFail($groupId);

        $groupUserIds =$group->users
            ->pluck('id')
            ->map(fn ($id) => (int)$id);

        $assignedUserIds = collect($assignedTo)
            ->map(fn ($id) => (int)$id);

        abort_if(
            $assignedUserIds->diff($groupUserIds)->isNotEmpty(),
            422,
            'Semua user yang ditugaskan harus menjadi anggota group.'
        );

        return $assignedUserIds;
    }
}