<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::withCount('users', 'tasks')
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

        Group::create($validated);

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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('groups', 'name')->ignore($group->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        if (strcasecmp($group->name, 'Finance') === 0 && strcasecmp($validated['name'], 'Finance') !== 0) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'The "Finance" group name cannot be changed because it controls Cash Book access.']);
        }

        $group->update($validated);

        return redirect()
            ->route('admin.groups.edit', $group)
            ->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group)
    {
        if (strcasecmp($group->name, 'Finance') === 0) {
            return redirect()
                ->route('admin.groups.index')
                ->withErrors(['group' => 'The "Finance" group is a core system group and cannot be deleted.']);
        }

        $activeTasksCount = $group->tasks()->count();
        if ($activeTasksCount > 0) {
            return redirect()
                ->route('admin.groups.index')
                ->withErrors(['group' => "Cannot delete \"{$group->name}\" because it still has {$activeTasksCount} active task(s)."]);
        }

        $group->delete();

        return redirect()
            ->route('admin.groups.index')
            ->with('success', 'Group deleted successfully.');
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
