@php
    $isCoreGroup = $group->isSystemGroup();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                        Manage Group: {{ $group->name }}
                    </h2>
                    @if ($isCoreGroup)
                        <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider text-blue-700 border border-blue-200/80">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Core
                        </span>
                    @endif
                </div>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Update group details and manage team members.
                </p>
            </div>

            <a
                href="{{ route('admin.groups.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-50 hover:border-blue-300 hover:text-blue-700 shadow-2xs transition"
            >
                &larr; Back to Groups
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            @include('admin.partials.subnav')

            <div class="mx-auto max-w-5xl space-y-6">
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
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="haskon-card overflow-hidden">
                    <div class="h-1 w-full bg-gradient-to-r from-blue-600 via-indigo-500 to-sky-500"></div>

                    <div class="p-6 sm:p-8">
                        <div class="mb-6">
                            <h1 class="text-lg font-bold text-slate-900">
                                Group Details
                            </h1>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Update the group name and description.
                            </p>
                        </div>

                        <form
                            action="{{ route('admin.groups.update', $group) }}"
                            method="POST"
                            class="space-y-5"
                        >
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                    Group Name
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ $isCoreGroup ? $group->name : old('name', $group->name) }}"
                                    @if ($isCoreGroup) readonly @else required @endif
                                    class="block w-full rounded-xl border-slate-300 text-sm shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 {{ $isCoreGroup ? 'bg-slate-50 cursor-not-allowed text-slate-600' : 'bg-white text-slate-900' }}"
                                >
                                @if ($isCoreGroup)
                                    <p class="mt-1.5 text-xs text-slate-500">Core system group name is locked because it controls Cash Book access.</p>
                                @endif
                                @error('name')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                    Description
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="3"
                                    class="block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >{{ old('description', $group->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end border-t border-slate-100 pt-5">
                                <button
                                    type="submit"
                                    class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
                                >
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="haskon-card p-6 sm:p-8">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">
                                Group Members
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                <strong class="text-slate-800">{{ $group->users->count() }}</strong> {{ \Illuminate\Support\Str::plural('member', $group->users->count()) }} assigned to this group.
                            </p>
                        </div>

                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-xs font-semibold text-blue-700">
                            {{ $group->users->count() }} {{ \Illuminate\Support\Str::plural('member', $group->users->count()) }}
                        </span>
                    </div>

                    @if ($availableUsers->count())
                        <div class="mb-6 rounded-xl border border-blue-100 haskon-gradient-soft p-5">
                            <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-blue-800">
                                Add Member to Group
                            </h3>

                            <form
                                action="{{ route('admin.groups.members.add', $group) }}"
                                method="POST"
                                class="flex flex-col gap-3 sm:flex-row"
                            >
                                @csrf

                                <select
                                    name="user_id"
                                    required
                                    class="block flex-1 rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >
                                    <option value="">Select employee...</option>
                                    @foreach ($availableUsers as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->name }} — {{ $user->email }}{{ ! $user->is_active ? ' (Inactive)' : '' }}
                                        </option>
                                    @endforeach
                                </select>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 cursor-pointer"
                                >
                                    + Add Member
                                </button>
                            </form>

                            @error('user_id')
                                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    @if ($group->users->count())
                        <div class="overflow-hidden rounded-xl border border-slate-200/90">
                            <div class="divide-y divide-slate-100 bg-white">
                                @foreach ($group->users as $user)
                                    <div class="flex flex-col gap-4 px-5 py-4 transition hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-center gap-3.5">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $user->is_active ? 'haskon-avatar-blue' : 'bg-slate-300 text-slate-700' }} text-sm font-bold shadow-2xs">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <p class="text-sm font-bold text-slate-900">{{ $user->name }}</p>
                                                    @if (! $user->is_active)
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600">Inactive</span>
                                                    @endif
                                                </div>
                                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2.5">
                                            @if ($user->phone)
                                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                    {{ $user->formattedPhone() }}
                                                </span>
                                            @else
                                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200/80">
                                                    No WA
                                                </span>
                                            @endif

                                            <span class="rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider {{ $user->role === 'admin' ? 'bg-blue-50 text-blue-700 border border-blue-200/80' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                                {{ $user->role }}
                                            </span>

                                            <form
                                                action="{{ route('admin.groups.members.remove', [$group, $user]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Remove this member from the group?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-xl border border-rose-200/90 bg-rose-50 px-3.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white cursor-pointer"
                                                >
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/50 px-6 py-10 text-center">
                            <p class="text-sm font-bold text-slate-700">No members yet</p>
                            <p class="mt-1 text-xs text-slate-500">Select an employee above to add them to this group.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
