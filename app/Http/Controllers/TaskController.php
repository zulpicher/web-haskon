<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Group;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        // Default tab: Admin melihat 'all', User biasa melihat 'incoming' (Tugas Masuk)
        $allowedTabs = $isAdmin ? ['all', 'incoming', 'sent'] : ['incoming', 'sent'];
        $defaultTab = $isAdmin ? 'all' : 'incoming';

        $activeTab = $request->query('tab', $defaultTab);
        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = $defaultTab;
        }

        // Helper scope berdasarkan tab yang sedang aktif
        $applyTabScope = function (Builder $q) use ($activeTab, $user) {
            if ($activeTab === 'incoming') {
                $q->whereHas('assignees', fn (Builder $sub) => $sub->where('users.id', $user->id));
            } elseif ($activeTab === 'sent') {
                $q->where('created_by', $user->id);
            }
            // Jika 'all' (hanya Admin yang bisa masuk sini), tidak dibatasi user
        };

        // Hitung badge jumlah di masing-masing tab
        $incomingCount = Task::whereHas('assignees', fn (Builder $sub) => $sub->where('users.id', $user->id))->count();
        $sentCount = Task::where('created_by', $user->id)->count();
        $allCount = $isAdmin ? Task::count() : null;

        // Query utama daftar task sesuai tab aktif
        $query = Task::with([
            'creator',
            'assignees',
            'group',
            'comments.user',
        ]);

        $applyTabScope($query);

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
            $query->where('group_id', $request->group_id);
        }

        $tasks = $query
            ->orderByRaw("FIELD(status, 'in_progress', 'todo', 'completed', 'cancelled')")
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $groups = Group::with('users:id,name')->orderBy('name')->get();

        // Summary mengikuti scope tab aktif (agar user biasa hanya melihat metriknya sendiri)
        $summaryBase = Task::query();
        $applyTabScope($summaryBase);

        $totalTasks = (clone $summaryBase)->count();
        $todoTasks = (clone $summaryBase)->where('status', 'todo')->count();
        $inProgressTasks = (clone $summaryBase)->where('status', 'in_progress')->count();
        $completedTasks = (clone $summaryBase)->where('status', 'completed')->count();
        $overdueTasks = (clone $summaryBase)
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
        $user = $request->user();
        $validated = $request->validated();

        $assignedUserIds = $this->validateGroupAssignees(
            (int) $validated['group_id'],
            $validated['assigned_to']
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

        // Jika user menugaskan orang lain (bukan dirinya), arahkan ke tab 'sent' agar task barunya terlihat
        $redirectTab = $user->isAdmin()
            ? 'all'
            : ($assignedUserIds->contains($user->id) ? 'incoming' : 'sent');

        return redirect()
            ->route('tasks.index', ['tab' => $redirectTab])
            ->with('success', 'Task berhasil dibuat.');
    }

    public function update(TaskRequest $request, Task $task)
    {
        abort_unless(
            $task->canBeManagedBy($request->user()),
            403,
            'Hanya pembuat task atau Admin yang dapat mengedit task ini.'
        );

        $validated = $request->validated();

        $assignedUserIds = $this->validateGroupAssignees(
            (int) $validated['group_id'],
            $validated['assigned_to']
        );

        $newStatus = $validated['status'] ?? $task->status;
        $completedAt = $newStatus === 'completed'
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

        $task->assignees()->sync($assignedUserIds);

        return redirect()
            ->back()
            ->with('success', 'Task berhasil diperbarui.');
    }

    public function destroy(Request $request, Task $task)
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

    public function updateStatus(Request $request, Task $task)
    {
        abort_unless(
            $task->canUpdateStatusBy($request->user()),
            403,
            'Anda tidak memiliki izin untuk mengubah status task ini.'
        );

        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,completed,cancelled',
        ]);

        $completedAt = $validated['status'] === 'completed' ? now() : null;

        $task->update([
            'status' => $validated['status'],
            'completed_at' => $completedAt,
        ]);

        return redirect()->back()->with('success', 'Status task berhasil diperbarui.');
    }

    /**
     * Pastikan seluruh assignee merupakan anggota dari group yang dipilih.
     */
    private function validateGroupAssignees(int $groupId, array $assignedTo)
    {
        $group = Group::with('users:id')->findOrFail($groupId);

        $groupUserIds = $group->users
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        $assignedUserIds = collect($assignedTo)
            ->map(fn ($id) => (int) $id);

        abort_if(
            $assignedUserIds->diff($groupUserIds)->isNotEmpty(),
            422,
            'Semua user yang ditugaskan harus menjadi anggota group.'
        );

        return $assignedUserIds;
    }
}