<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Admin Panel
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Centralized administration for employee accounts, company groups, and WhatsApp gateway.
                </p>
            </div>

            <a
                href="{{ route('admin.users.index', ['action' => 'add']) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" /></svg>
                New User Account
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            @include('admin.partials.subnav')

            {{-- Summary Metrics --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="haskon-card-hero p-5 flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">Active Users</p>
                        <p class="mt-2 text-3xl font-black text-white">{{ $stats['active_users'] }}</p>
                        <p class="mt-1 text-xs text-blue-100/90">{{ $stats['inactive_users'] }} inactive &bull; {{ $stats['admin_users'] }} admin</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </span>
                </div>

                <div class="haskon-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">WhatsApp Linked</p>
                    <p class="mt-2 text-3xl font-black text-emerald-600">{{ $stats['wa_linked_users'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $stats['wa_missing_users'] }} active {{ \Illuminate\Support\Str::plural('user', $stats['wa_missing_users']) }} without WA</p>
                </div>

                <div class="haskon-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Company Groups</p>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ $stats['total_groups'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">Departments & work teams</p>
                </div>

                <div class="haskon-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Cash Book Access</p>
                    <p class="mt-2 text-3xl font-black text-blue-600">{{ $stats['accountant_members'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">Active Accountant members</p>
                </div>
            </div>

            {{-- 3 Execution Sub-System Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('admin.users.index') }}" class="group haskon-card p-6 bg-white hover:border-blue-300 hover:-translate-y-0.5 transition flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-bold text-slate-900 group-hover:text-blue-700 transition">User Management</h3>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                            Create employee accounts, edit names & WhatsApp numbers, assign groups, reset passwords, or deactivate access.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-blue-600">
                        <span>Manage {{ $stats['total_users'] }} accounts</span>
                        <span>&rarr;</span>
                    </div>
                </a>

                <a href="{{ route('admin.groups.index') }}" class="group haskon-card p-6 bg-white hover:border-blue-300 hover:-translate-y-0.5 transition flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-bold text-slate-900 group-hover:text-blue-700 transition">Group Management</h3>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                            Organize company divisions for task routing and manage members of the core Accountant group.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-blue-600">
                        <span>Manage {{ $stats['total_groups'] }} groups</span>
                        <span>&rarr;</span>
                    </div>
                </a>

                <a href="{{ route('admin.whatsapp.index') }}" class="group haskon-card p-6 bg-white hover:border-blue-300 hover:-translate-y-0.5 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>

                            @if ($stats['wa_connected'])
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Connected
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Scan QR Needed
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-4 text-base font-bold text-slate-900 group-hover:text-blue-700 transition">WhatsApp Gateway</h3>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                            Scan bot QR code, monitor NodeJS Baileys connection status, and test cross-module notifications.
                        </p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-blue-600">
                        <span>
                            {{ $stats['wa_connected'] && $stats['wa_bot_phone'] ? 'Bot +' . $stats['wa_bot_phone'] : 'Open QR Scanner' }}
                        </span>
                        <span>&rarr;</span>
                    </div>
                </a>
            </div>

            {{-- Recent Accounts Quick Preview --}}
            <div class="haskon-card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Recently Added Accounts</h3>
                        <p class="text-xs text-slate-500">Quick overview of latest registered employee accounts.</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        View All Users &rarr;
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($recentUsers as $recent)
                        <div class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-full haskon-avatar-blue text-xs font-bold flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(substr($recent->name, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900">{{ $recent->name }}</span>
                                        @if (! $recent->is_active)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Inactive</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500">{{ $recent->email }}</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if ($recent->phone)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        {{ $recent->formattedPhone() }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-500">
                                        No WA
                                    </span>
                                @endif

                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $recent->isAdmin() ? 'bg-blue-50 text-blue-700 border border-blue-200/80' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $recent->isAdmin() ? 'Admin' : 'Employee' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
