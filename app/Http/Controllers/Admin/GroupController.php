<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::withCount('users', 'tasks')
            ->orderByRaw('CASE WHEN LOWER(name) = ? THEN 0 ELSE 1 END', [strtolower(Group::ACCOUNTANT)])
            ->latest()
            ->paginate(10);

        return view('admin.groups.index', compact('groups'));
    }

    public function create()
    {
        return view('admin.groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('groups', 'name')],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Group::create([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.groups.index')
            ->with('success', 'Group created successfully.');
    }

    public function edit(Group $group)
    {
        $group->load('users');

        $availableUsers = User::whereDoesntHave(
            'groups',
            function ($query) use ($group) {
                $query->where('groups.id', $group->id);
            }
        )
            ->orderBy('name')
            ->get();

        return view(
            'admin.groups.edit',
            compact('group', 'availableUsers')
        );
    }

    public function update(Request $request, Group $group)
    {
        if ($group->isSystemGroup()) {
            if (
                $request->filled('name')
                && strcasecmp(trim((string) $request->input('name')), Group::ACCOUNTANT) !== 0
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'name' => 'The "' . Group::ACCOUNTANT . '" group name is locked because it controls Cash Book access.',
                    ]);
            }

            $validated = $request->validate([
                'description' => ['nullable', 'string', 'max:1000'],
            ]);

            $group->update([
                'name' => Group::ACCOUNTANT,
                'description' => $validated['description'] ?? null,
            ]);

            return redirect()
                ->route('admin.groups.edit', $group)
                ->with('success', 'Group updated successfully.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('groups', 'name')->ignore($group->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $group->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.groups.edit', $group)
            ->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group)
    {
        if ($group->isSystemGroup()) {
            return redirect()
                ->route('admin.groups.index')
                ->withErrors([
                    'group' => 'The "' . Group::ACCOUNTANT . '" group is a core system group and cannot be deleted.',
                ]);
        }

        $activeTasksCount = $group->tasks()->count();

        if ($activeTasksCount > 0) {
            return redirect()
                ->route('admin.groups.index')
                ->withErrors([
                    'group' => "Cannot delete \"{$group->name}\" because it still has {$activeTasksCount} active task(s). Please delete those tasks first.",
                ]);
        }

        DB::transaction(function () use ($group) {
            $trashedTasks = $group->tasks()->onlyTrashed()->with('comments')->get();

            foreach ($trashedTasks as $trashedTask) {
                foreach ($trashedTask->comments as $comment) {
                    if ($comment->attachment_path) {
                        Storage::disk('local')->delete($comment->attachment_path);
                        Storage::disk('public')->delete($comment->attachment_path);
                    }
                }

                $trashedTask->comments()->delete();
                $trashedTask->assignees()->detach();
                $trashedTask->forceDelete();
            }

            $group->users()->detach();
            $group->delete();
        });

        return redirect()
            ->route('admin.groups.index')
            ->with('success', "Group \"{$group->name}\" deleted successfully.");
    }

    public function addMember(
        Request $request,
        Group $group
    ) {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $group->users()->syncWithoutDetaching([
            $request->user_id,
        ]);

        return redirect()
            ->route('admin.groups.edit', $group)
            ->with('success', 'Member added to group.');
    }

    public function removeMember(
        Group $group,
        User $user
    ) {
        $group->users()->detach($user->id);

        return redirect()
            ->route('admin.groups.edit', $group)
            ->with('success', 'Member removed from group.');
    }
}