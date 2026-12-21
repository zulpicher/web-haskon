<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Manage Groups
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Manage departments, work teams, and member assignments.
                </p>
            </div>

            <a
                href="{{ route('admin.groups.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                </svg>
                New Group
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash message --}}
            @if (session('success'))
                <div class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error --}}
            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Group Table Card --}}
            <div class="haskon-card overflow-hidden">
                <div class="border-b border-slate-200/80 bg-white px-6 py-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Company Groups</h3>
                            <p class="text-xs text-slate-500">Core groups and groups with active tasks are protected from deletion.</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-xs font-semibold text-blue-700">
                        {{ $groups->total() }} {{ \Illuminate\Support\Str::plural('group', $groups->total()) }}
                    </span>
                </div>

                @if ($groups->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200/80">
                            <thead class="bg-slate-50/90">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Group
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Description
                                    </th>
                                    <th class="px-6 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Members
                                    </th>
                                    <th class="px-6 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Tasks
                                    </th>
                                    <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($groups as $group)
                                    @php
                                        $isCoreGroup = $group->isSystemGroup();
                                        $cannotDelete = $isCoreGroup || $group->tasks_count > 0;
                                    @endphp
                                    <tr class="transition hover:bg-blue-50/30">
                                        <td class="whitespace-nowrap px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-slate-900">{{ $group->name }}</span>
                                                @if ($isCoreGroup)
                                                    <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-blue-700 border border-blue-200/80">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                        </svg>
                                                        Core
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="mt-0.5 text-xs text-slate-400">
                                                Created {{ $group->created_at->format('d M Y') }}
                                            </div>
                                        </td>

                                        <td class="max-w-md px-6 py-4">
                                            <p class="truncate text-sm text-slate-600">
                                                {{ $group->description ?: 'No description.' }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex min-w-9 items-center justify-center rounded-full bg-blue-50 border border-blue-200/70 px-2.5 py-0.5 text-xs font-bold text-blue-700">
                                                {{ $group->users_count }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex min-w-9 items-center justify-center rounded-full bg-indigo-50 border border-indigo-200/70 px-2.5 py-0.5 text-xs font-bold text-indigo-700">
                                                {{ $group->tasks_count }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <a
                                                    href="{{ route('admin.groups.edit', $group) }}"
                                                    class="rounded-xl border border-slate-200/90 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700"
                                                >
                                                    Manage
                                                </a>

                                                @if ($cannotDelete)
                                                    <button
                                                        type="button"
                                                        disabled
                                                        title="{{ $isCoreGroup ? 'Core system group (Cash Book access) cannot be deleted' : 'Cannot delete: group still has ' . $group->tasks_count . ' active task(s)' }}"
                                                        class="inline-flex items-center gap-1 cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-400"
                                                    >
                                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                @else
                                                    <form
                                                        action="{{ route('admin.groups.destroy', $group) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Delete group {{ addslashes($group->name) }}?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="rounded-xl border border-rose-200/90 bg-rose-50 px-3.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white cursor-pointer"
                                                        >
                                                            Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($groups->hasPages())
                        <div class="border-t border-slate-200/80 bg-slate-50/40 px-6 py-4">
                            {{ $groups->links() }}
                        </div>
                    @endif
                @else
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 border border-blue-100 text-xl font-bold text-blue-600">
                            G
                        </div>
                        <h3 class="mt-4 text-base font-bold text-slate-900">
                            No groups yet
                        </h3>
                        <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                            Create your first group to organize team members and tasks.
                        </p>
                        <a
                            href="{{ route('admin.groups.create') }}"
                            class="mt-5 inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700"
                        >
                            + New Group
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>