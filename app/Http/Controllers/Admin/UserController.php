<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $normalizedPhoneSearch = User::normalizePhone($search);

            $query->where(function (Builder $q) use ($search, $normalizedPhoneSearch) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('initials', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");

                if ($normalizedPhoneSearch) {
                    $q->orWhere('phone', 'like', "%{$normalizedPhoneSearch}%");
                }
            });
        }

        if ($request->filled('role') && in_array($request->role, ['admin', 'user'], true)) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('wa')) {
            if ($request->wa === 'linked') {
                $query->whereNotNull('phone')->where('phone', '!=', '');
            } elseif ($request->wa === 'missing') {
                $query->where(fn (Builder $q) => $q->whereNull('phone')->orWhere('phone', ''));
            }
        }

        if ($request->filled('group_id')) {
            $query->whereHas('groups', fn (Builder $q) => $q->where('groups.id', $request->group_id));
        }

        $users = $query
            ->with('groups:id,name')
            ->withCount([
                'transactions as transactions_count' => fn ($q) => $q->withTrashed(),
                'createdTasks as created_tasks_count' => fn ($q) => $q->withTrashed(),
                'tasks as assigned_tasks_count' => fn ($q) => $q->withTrashed(),
                'taskComments as task_comments_count',
                'dailyReports as daily_reports_count',
                'reviewedDailyReports as reviewed_reports_count',
                'correspondences as correspondences_count',
            ])
            ->orderByDesc('is_active')
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $currentAdminId = (int) $request->user()->id;

        $usersPayload = $users->getCollection()->mapWithKeys(function (User $u) use ($currentAdminId) {
            $historyCount = (int) $u->transactions_count
                + (int) $u->created_tasks_count
                + (int) $u->assigned_tasks_count
                + (int) $u->task_comments_count
                + (int) $u->daily_reports_count
                + (int) $u->reviewed_reports_count
                + (int) $u->correspondences_count;

            return [
                $u->id => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'initials' => $u->initials ?? '',
                    'email' => $u->email,
                    'phone' => $u->phone ?? '',
                    'role' => $u->role,
                    'is_active' => $u->is_active ? '1' : '0',
                    'group_ids' => $u->groups->pluck('id')->map(fn ($id) => (string) $id)->values()->all(),
                    'history_count' => $historyCount,
                    'is_self' => (int) $u->id === $currentAdminId,
                ],
            ];
        });

        $summary = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'wa_linked' => User::where('is_active', true)->whereNotNull('phone')->where('phone', '!=', '')->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];

        $groups = Group::orderByRaw('CASE WHEN LOWER(name) = ? THEN 0 ELSE 1 END', [strtolower(Group::ACCOUNTANT)])
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.users.index', compact('users', 'usersPayload', 'summary', 'groups'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'initials' => User::normalizeInitials($request->input('initials')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => User::normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'initials' => [
                'nullable',
                'string',
                'regex:/^[A-Z0-9]{2,6}$/',
                Rule::unique('users', 'initials'),
            ],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'regex:/^62[0-9]{8,15}$/', Rule::unique('users', 'phone')],
            'role' => ['required', 'in:admin,user'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'groups' => ['nullable', 'array'],
            'groups.*' => ['integer', 'exists:groups,id'],
        ], [
            'initials.regex' => 'Staff Initials must be 2–6 letters or numbers without spaces (e.g. AR, KD, HRP).',
            'initials.unique' => 'These Staff Initials are already assigned to another user.',
            'phone.regex' => 'Invalid WhatsApp number format. Use 08xxxxxxxxxx or 628xxxxxxxxxx.',
            'phone.unique' => 'This WhatsApp number is already registered to another user.',
        ]);

        DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name' => trim($validated['name']),
                'initials' => $validated['initials'] ?? null,
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'is_active' => true,
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            if (! empty($validated['groups'])) {
                $newUser->groups()->sync($validated['groups']);
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User account \"{$validated['name']}\" created successfully.");
    }

    public function update(Request $request, User $user)
    {
        $isSelf = (int) $user->id === (int) $request->user()->id;

        $request->merge([
            'initials' => User::normalizeInitials($request->input('initials')),
            'phone' => User::normalizePhone($request->input('phone')),
            'role' => $isSelf ? 'admin' : $request->input('role'),
            'is_active' => $isSelf ? true : $request->boolean('is_active'),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'initials' => [
                'nullable',
                'string',
                'regex:/^[A-Z0-9]{2,6}$/',
                Rule::unique('users', 'initials')->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'regex:/^62[0-9]{8,15}$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'role' => ['required', 'in:admin,user'],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
            'groups' => ['nullable', 'array'],
            'groups.*' => ['integer', 'exists:groups,id'],
        ], [
            'initials.regex' => 'Staff Initials must be 2–6 letters or numbers without spaces (e.g. AR, KD, HRP).',
            'initials.unique' => 'These Staff Initials are already assigned to another user.',
            'phone.regex' => 'Invalid WhatsApp number format. Use 08xxxxxxxxxx or 628xxxxxxxxxx.',
            'phone.unique' => 'This WhatsApp number is already registered to another user.',
        ]);

        DB::transaction(function () use ($user, $validated) {
            // Email tetap dikunci sebagai primary identity akun
            $payload = [
                'name' => trim($validated['name']),
                'initials' => $validated['initials'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'is_active' => (bool) $validated['is_active'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
            }

            $user->update($payload);
            $user->groups()->sync($validated['groups'] ?? []);

            if (! $user->is_active) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }
        });

        return redirect()
            ->back()
            ->with('success', "Account details for \"{$user->name}\" updated successfully.");
    }

    public function toggleStatus(Request $request, User $user)
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return redirect()
                ->back()
                ->withErrors(['user' => 'You cannot deactivate your own administrator account.']);
        }

        $newState = ! $user->is_active;
        $user->update(['is_active' => $newState]);

        if (! $newState) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $statusLabel = $newState ? 'activated' : 'deactivated';

        return redirect()
            ->back()
            ->with('success', "Account \"{$user->name}\" has been {$statusLabel}.");
    }

    public function destroy(Request $request, User $user)
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return redirect()
                ->back()
                ->withErrors(['user' => 'You cannot delete your own administrator account.']);
        }

        if ($user->hasOperationalHistory()) {
            return redirect()
                ->back()
                ->withErrors([
                    'user' => "Cannot permanently delete \"{$user->name}\" because this account has operational records (Cash Book, Tasks, Daily Reports, or Correspondence). Set the account to Inactive instead.",
                ]);
        }

        $deletedName = $user->name;

        DB::transaction(function () use ($user) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
            $user->notifications()->delete();
            $user->groups()->detach();
            $user->delete();
        });

        return redirect()
            ->back()
            ->with('success', "Account \"{$deletedName}\" permanently deleted.");
    }
}