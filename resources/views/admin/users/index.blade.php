<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    User Management
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Manage employee accounts, correspondence initials, WhatsApp numbers, group memberships, and access status.
                </p>
            </div>

            <button
                type="button"
                onclick="window.dispatchEvent(new CustomEvent('open-user-add'))"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                </svg>
                New User
            </button>
        </div>
    </x-slot>

    <div
        x-data="{
            modal: @js(request('action') === 'add' ? 'add' : null),
            users: @js($usersPayload),
            addPassword: '',
            editAction: '',
            deleteAction: '',
            selectedUser: null,
            editForm: {
                id: null,
                name: '',
                initials: '',
                email: '',
                phone: '',
                role: 'user',
                is_active: '1',
                groups: [],
                password: '',
                is_self: false
            },
            openAdd() {
                this.modal = 'add';
            },
            openEdit(id) {
                const u = this.users[id];
                if (!u) return;
                this.selectedUser = u;
                this.editAction = '/admin/users/' + u.id;
                this.editForm = {
                    id: u.id,
                    name: u.name,
                    initials: u.initials || '',
                    email: u.email,
                    phone: u.phone || '',
                    role: u.role,
                    is_active: u.is_active,
                    groups: [...u.group_ids],
                    password: '',
                    is_self: u.is_self
                };
                this.modal = 'edit';
            },
            openDelete(id) {
                const u = this.users[id];
                if (!u || u.is_self || u.history_count > 0) return;
                this.selectedUser = u;
                this.deleteAction = '/admin/users/' + u.id;
                this.modal = 'delete';
            },
            closeModal() {
                this.modal = null;
            }
        }"
        @open-user-add.window="openAdd()"
        @keydown.escape.window="closeModal()"
    >
        <div class="py-4">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

                @include('admin.partials.subnav')

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs">
                        <p class="font-bold text-rose-900 mb-1 text-xs uppercase tracking-wider">Please fix the following:</p>
                        <ul class="list-disc space-y-0.5 pl-5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Summary Cards --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="haskon-card-hero p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">Total Accounts</p>
                        <p class="mt-2 text-3xl font-black text-white">{{ $summary['total'] }}</p>
                        <p class="mt-1 text-xs text-blue-100/90">Internal employee directory</p>
                    </div>

                    <div class="haskon-card p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Accounts</p>
                        <p class="mt-2 text-3xl font-black text-emerald-600">{{ $summary['active'] }}</p>
                        <p class="mt-1 text-xs text-slate-400">Allowed to sign in</p>
                    </div>

                    <div class="haskon-card p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">WhatsApp Linked</p>
                        <p class="mt-2 text-3xl font-black text-blue-600">{{ $summary['wa_linked'] }}</p>
                        <p class="mt-1 text-xs text-slate-400">Active users with WA number</p>
                    </div>

                    <div class="haskon-card p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Administrators</p>
                        <p class="mt-2 text-3xl font-black text-slate-900">{{ $summary['admins'] }}</p>
                        <p class="mt-1 text-xs text-slate-400">Full system access</p>
                    </div>
                </div>

                {{-- Filter & Table Card --}}
                <div class="haskon-card overflow-hidden">
                    <div class="border-b border-slate-200/80 bg-white p-4 sm:px-6">
                        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                            <div class="sm:col-span-2">
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Search name, initials, email, or WhatsApp..."
                                    class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >
                            </div>

                            <div>
                                <select name="group_id" class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">All Groups</option>
                                    @foreach ($groups as $group)
                                        <option value="{{ $group->id }}" {{ (string) request('group_id') === (string) $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <select name="wa" class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">All WA Status</option>
                                    <option value="linked" {{ request('wa') === 'linked' ? 'selected' : '' }}>WA Linked</option>
                                    <option value="missing" {{ request('wa') === 'missing' ? 'selected' : '' }}>No WA Number</option>
                                </select>
                            </div>

                            <div>
                                <select name="status" class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">All Status</option>
                                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                                </select>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="submit" class="flex-1 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition cursor-pointer">
                                    Filter
                                </button>
                                @if (request()->anyFilled(['search', 'group_id', 'wa', 'status', 'role']))
                                    <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    @if ($users->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200/80">
                                <thead class="bg-slate-50/90">
                                    <tr>
                                        <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Employee</th>
                                        <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">WhatsApp</th>
                                        <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Role & Groups</th>
                                        <th class="px-6 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                                        <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @foreach ($users as $u)
                                        @php
                                            $isSelf = (int) $u->id === (int) auth()->id();
                                            $historyCount = (int) $u->transactions_count
                                                + (int) $u->created_tasks_count
                                                + (int) $u->assigned_tasks_count
                                                + (int) $u->task_comments_count
                                                + (int) $u->daily_reports_count
                                                + (int) $u->reviewed_reports_count
                                                + (int) $u->correspondences_count;
                                            $cannotDelete = $isSelf || $historyCount > 0;
                                            $avatarText = $u->initials ?: strtoupper(substr($u->name, 0, 1));
                                        @endphp
                                        <tr class="transition hover:bg-blue-50/30 {{ ! $u->is_active ? 'bg-slate-50/70 opacity-80' : '' }}">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3.5">
                                                    <span class="w-10 h-10 rounded-full {{ $u->is_active ? 'haskon-avatar-blue' : 'bg-slate-300 text-slate-700' }} {{ strlen($avatarText) > 2 ? 'text-[11px]' : 'text-xs' }} font-extrabold flex items-center justify-center flex-shrink-0">
                                                        {{ $avatarText }}
                                                    </span>
                                                    <div class="min-w-0">
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <span class="text-sm font-bold text-slate-900">{{ $u->name }}</span>

                                                            @if ($u->initials)
                                                                <span
                                                                    title="Correspondence Initials"
                                                                    class="px-2 py-0.5 rounded-md text-[11px] font-mono font-bold uppercase bg-slate-100 text-slate-700 border border-slate-300/80"
                                                                >
                                                                    {{ $u->initials }}
                                                                </span>
                                                            @else
                                                                <span
                                                                    title="Set Staff Initials to enable Correspondence numbering"
                                                                    class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/80"
                                                                >
                                                                    No Initials
                                                                </span>
                                                            @endif

                                                            @if ($isSelf)
                                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200/80">You</span>
                                                            @endif
                                                        </div>
                                                        <div class="flex items-center gap-1.5 text-xs text-slate-500 mt-0.5">
                                                            <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                            <span class="truncate">{{ $u->email }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="whitespace-nowrap px-6 py-4">
                                                @if ($u->phone)
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        {{ $u->formattedPhone() }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200/80">
                                                        No WA Number
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $u->isAdmin() ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                                        {{ $u->isAdmin() ? 'Admin' : 'Employee' }}
                                                    </span>

                                                    @forelse ($u->groups as $g)
                                                        <span class="px-2 py-0.5 rounded-md text-xs font-medium {{ $g->isSystemGroup() ? 'bg-indigo-50 text-indigo-700 border border-indigo-200/80' : 'bg-blue-50/70 text-blue-700 border border-blue-200/60' }}">
                                                            {{ $g->name }}
                                                        </span>
                                                    @empty
                                                        <span class="text-xs text-slate-400 italic">No group</span>
                                                    @endforelse
                                                </div>
                                            </td>

                                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                                @if ($u->is_active)
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200/80 text-slate-600 border border-slate-300">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                                <div class="inline-flex items-center justify-end gap-2">
                                                    <button
                                                        type="button"
                                                        @click="openEdit({{ $u->id }})"
                                                        class="rounded-xl border border-slate-200/90 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 cursor-pointer"
                                                    >
                                                        Edit
                                                    </button>

                                                    @if (! $isSelf)
                                                        <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button
                                                                type="submit"
                                                                class="rounded-xl border px-3 py-1.5 text-xs font-semibold transition cursor-pointer {{ $u->is_active ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white' }}"
                                                            >
                                                                {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if ($cannotDelete)
                                                        <button
                                                            type="button"
                                                            disabled
                                                            title="{{ $isSelf ? 'Cannot delete your own account' : 'Protected: account has ' . $historyCount . ' operational record(s). Use Deactivate instead.' }}"
                                                            class="inline-flex items-center gap-1 cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-400"
                                                        >
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                            Delete
                                                        </button>
                                                    @else
                                                        <button
                                                            type="button"
                                                            @click="openDelete({{ $u->id }})"
                                                            class="rounded-xl border border-rose-200/90 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white cursor-pointer"
                                                        >
                                                            Delete
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($users->hasPages())
                            <div class="border-t border-slate-200/80 bg-slate-50/40 px-6 py-4">
                                {{ $users->links() }}
                            </div>
                        @endif
                    @else
                        <div class="px-6 py-14 text-center">
                            <p class="text-base font-bold text-slate-900">No users match your filter</p>
                            <p class="mt-1 text-xs text-slate-500">Try clearing your search or create a new employee account.</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- ================================================= --}}
        {{-- MODAL 1: ADD NEW USER --}}
        {{-- ================================================= --}}
        <div x-cloak x-show="modal === 'add'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

            <div x-show="modal === 'add'" x-transition class="relative z-10 w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">New User Account</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Email serves as the permanent account ID and cannot be changed later.</p>
                    </div>
                    <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 cursor-pointer">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-4 overflow-y-auto max-h-[78vh]">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Sukandar" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Staff Initials</label>
                            <input type="text" name="initials" value="{{ old('initials') }}" maxlength="6" placeholder="e.g. KD, HRP" class="w-full rounded-xl border-slate-300 font-mono text-sm uppercase text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                            <p class="mt-1 text-[11px] text-slate-400">Used in letter Ref No.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Email (Permanent ID)</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="sukandar@haskon.co.id" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">WhatsApp Number</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                            <p class="mt-1 text-[11px] text-slate-400">Auto-normalized to 628xxx format.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">System Role</label>
                            <select name="role" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Employee (Standard)</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Initial Password</label>
                                <button
                                    type="button"
                                    @click="addPassword = 'password123'"
                                    class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                                >
                                    Fill default
                                </button>
                            </div>
                            <input type="text" name="password" x-model="addPassword" required minlength="6" placeholder="Minimum 6 characters" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Assign to Groups (Optional)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-36 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/50 p-3">
                            @foreach ($groups as $group)
                                <label class="flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer p-1 rounded-lg hover:bg-white transition">
                                    <input type="checkbox" name="groups[]" value="{{ $group->id }}" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>{{ $group->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 hover:bg-blue-700 cursor-pointer">
                            Create User
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ================================================= --}}
        {{-- MODAL 2: EDIT USER (EMAIL LOCKED) --}}
        {{-- ================================================= --}}
        <div x-cloak x-show="modal === 'edit'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

            <div x-show="modal === 'edit'" x-transition class="relative z-10 w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Edit User Account</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Update personal details, correspondence initials, WhatsApp number, group memberships, or reset password.</p>
                    </div>
                    <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 cursor-pointer">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" :action="editAction" class="p-6 space-y-4 overflow-y-auto max-h-[78vh]">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Email (Locked Primary ID)</label>
                            <input type="email" :value="editForm.email" readonly disabled class="w-full rounded-xl border-slate-200 bg-slate-100 text-sm text-slate-500 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Staff Initials</label>
                            <input type="text" name="initials" x-model="editForm.initials" maxlength="6" placeholder="e.g. KD, AR" class="w-full rounded-xl border-slate-300 font-mono text-sm uppercase text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Full Name</label>
                        <input type="text" name="name" x-model="editForm.name" required class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">WhatsApp Number</label>
                            <input type="text" name="phone" x-model="editForm.phone" placeholder="0812... or 628..." class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">System Role</label>
                            <select name="role" x-model="editForm.role" :disabled="editForm.is_self" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 disabled:bg-slate-100 disabled:text-slate-500">
                                <option value="user">Employee</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Account Status</label>
                            <select name="is_active" x-model="editForm.is_active" :disabled="editForm.is_self" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 disabled:bg-slate-100 disabled:text-slate-500">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Group Memberships</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-36 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/50 p-3">
                            @foreach ($groups as $group)
                                <label class="flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer p-1 rounded-lg hover:bg-white transition">
                                    <input type="checkbox" name="groups[]" value="{{ $group->id }}" x-model="editForm.groups" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>{{ $group->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Reset Password (Optional)</label>
                            <button
                                type="button"
                                @click="editForm.password = 'password123'"
                                class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
                            >
                                Set to password123
                            </button>
                        </div>
                        <input type="text" name="password" x-model="editForm.password" minlength="6" placeholder="Leave blank to keep current password" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 hover:bg-blue-700 cursor-pointer">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ================================================= --}}
        {{-- MODAL 3: DELETE USER (SMART DELETE) --}}
        {{-- ================================================= --}}
        <div x-cloak x-show="modal === 'delete'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

            <div x-show="modal === 'delete'" x-transition class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 border border-rose-100 mb-4">
                    <svg class="h-7 w-7 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-slate-900">Permanently Delete Account?</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Are you sure you want to delete <span class="font-semibold text-slate-800" x-text="selectedUser?.name"></span> (<span x-text="selectedUser?.email"></span>)? This account has no operational records and will be removed permanently.
                </p>

                <form method="POST" :action="deleteAction" class="mt-6 flex justify-center gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="rounded-xl bg-rose-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-rose-700 shadow-xs cursor-pointer">
                        Yes, Delete
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>