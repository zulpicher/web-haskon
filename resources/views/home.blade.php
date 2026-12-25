@php
    $currentUser = Auth::user();
    $canBukuKas = $currentUser->canAccessBukuKas();
    $isAdmin = $currentUser->isAdmin();

    $visibleModulesCount = 3 + ($canBukuKas ? 1 : 0) + ($isAdmin ? 1 : 0);
    $gridColsClass = in_array($visibleModulesCount, [2, 4], true)
        ? 'grid-cols-1 md:grid-cols-2'
        : 'grid-cols-1 md:grid-cols-2 xl:grid-cols-3';

    $monthStart = now()->startOfMonth()->toDateString();
    $monthEnd = now()->endOfMonth()->toDateString();
    $todayDate = today()->toDateString();

    $correspondenceSummary ??= [
        'month_total' => \App\Models\Correspondence::whereBetween('document_date', [$monthStart, $monthEnd])
            ->where('is_void', false)
            ->count(),
        'today_total' => \App\Models\Correspondence::where('document_date', $todayDate)
            ->where('is_void', false)
            ->count(),
        'my_month' => \App\Models\Correspondence::where('user_id', $currentUser->id)
            ->whereBetween('document_date', [$monthStart, $monthEnd])
            ->where('is_void', false)
            ->count(),
    ];
@endphp

<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                    Dashboard
                </h1>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Welcome back, <span class="text-blue-700 font-semibold">{{ $currentUser->name }}</span>
                    @if ($currentUser->initials)
                        <span class="ml-1 inline-flex items-center rounded-md bg-blue-50 px-2 py-0.5 font-mono text-xs font-bold text-blue-700 border border-blue-200/80">{{ $currentUser->initials }}</span>
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/90 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    System Online
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid {{ $gridColsClass }} gap-6">

                {{-- ================================================= --}}
                {{-- 1. CASH BOOK (Accountant & Admin Only) --}}
                {{-- ================================================= --}}
                @if ($canBukuKas)
                    <a href="{{ route('buku-kas.dashboard') }}" class="group flex flex-col justify-between haskon-card border border-slate-200/90 hover:border-blue-300 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/5 bg-white overflow-hidden relative">
                        <div>
                            <div class="p-6 pb-0">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs group-hover:from-blue-600 group-hover:to-indigo-600 group-hover:text-white group-hover:border-transparent transition duration-200">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition">Cash Book</h3>
                                            <p class="mt-0.5 text-sm text-slate-500">Track cash in, cash out, and current balance.</p>
                                        </div>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200/70 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition flex-shrink-0">
                                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if (isset($bukuKasSummary))
                            <div class="p-6 pt-5">
                                <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70 group-hover:bg-blue-50/30 group-hover:border-blue-100 transition">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Current Balance</p>
                                    <p class="mt-1 text-2xl font-black {{ $bukuKasSummary['balance'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">
                                        Rp {{ number_format($bukuKasSummary['balance'], 0, ',', '.') }}
                                    </p>
                                    <div class="mt-3 pt-3 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2 text-xs">
                                        <span class="font-medium text-emerald-700 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            Cash In: <strong>Rp {{ number_format($bukuKasSummary['income'], 0, ',', '.') }}</strong>
                                        </span>
                                        <span class="font-medium text-rose-700 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                            Cash Out: <strong>Rp {{ number_format($bukuKasSummary['expense'], 0, ',', '.') }}</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </a>
                @endif

                {{-- ================================================= --}}
                {{-- 2. CORRESPONDENCE & DOCUMENT NUMBERING --}}
                {{-- ================================================= --}}
                <a href="{{ route('correspondence.index') }}" class="group flex flex-col justify-between haskon-card border border-slate-200/90 hover:border-blue-300 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/5 bg-white overflow-hidden relative">
                    <div>
                        <div class="p-6 pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs group-hover:from-blue-600 group-hover:to-indigo-600 group-hover:text-white group-hover:border-transparent transition duration-200">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition">Correspondence</h3>
                                        <p class="mt-0.5 text-sm text-slate-500">Generate reference numbers, Outlook drafts, and letter logs.</p>
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200/70 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition flex-shrink-0">
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-5">
                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70 group-hover:bg-blue-50/30 group-hover:border-blue-100 transition">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Issued in {{ now()->format('M Y') }}</p>
                                @if ($currentUser->initials)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full font-mono text-[11px] font-bold bg-blue-100 text-blue-700">
                                        ID: {{ $currentUser->initials }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        No Initials
                                    </span>
                                @endif
                            </div>

                            <p class="mt-1 text-2xl font-black text-slate-900">
                                {{ number_format($correspondenceSummary['month_total']) }}
                                <span class="text-sm font-semibold text-slate-500">{{ \Illuminate\Support\Str::plural('reference', $correspondenceSummary['month_total']) }}</span>
                            </p>

                            <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                                <span class="font-medium text-emerald-700 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Today: <strong>{{ number_format($correspondenceSummary['today_total']) }}</strong>
                                </span>
                                <span class="font-medium text-blue-700 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    My Month: <strong>{{ number_format($correspondenceSummary['my_month']) }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>

                {{-- ================================================= --}}
                {{-- 3. TASK MANAGEMENT --}}
                {{-- ================================================= --}}
                <a href="{{ route('tasks.index') }}" class="group flex flex-col justify-between haskon-card border border-slate-200/90 hover:border-blue-300 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/5 bg-white overflow-hidden relative">
                    <div>
                        <div class="p-6 pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs group-hover:from-blue-600 group-hover:to-indigo-600 group-hover:text-white group-hover:border-transparent transition duration-200">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition">Task Management</h3>
                                        <p class="mt-0.5 text-sm text-slate-500">Manage tasks, department tickets, and team progress.</p>
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200/70 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition flex-shrink-0">
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-5">
                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70 group-hover:bg-blue-50/30 group-hover:border-blue-100 transition">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    {{ $taskSummary['is_admin'] ? 'Active Company Tasks' : 'Assigned Active Tasks' }}
                                </p>
                                @if ($taskSummary['overdue'] > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700">
                                        {{ $taskSummary['overdue'] }} Overdue
                                    </span>
                                @endif
                            </div>

                            <p class="mt-1 text-2xl font-black text-slate-900">
                                {{ $taskSummary['active'] }} <span class="text-sm font-semibold text-slate-500">{{ \Illuminate\Support\Str::plural('task', $taskSummary['active']) }}</span>
                            </p>

                            <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                                <span class="font-medium text-amber-700 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    In Progress: <strong>{{ $taskSummary['in_progress'] }}</strong>
                                </span>
                                <span class="font-medium text-emerald-700 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Completed: <strong>{{ $taskSummary['completed'] }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>

                {{-- ================================================= --}}
                {{-- 4. DAILY REPORT --}}
                {{-- ================================================= --}}
                <a href="{{ route('daily-reports.index') }}" class="group flex flex-col justify-between haskon-card border border-slate-200/90 hover:border-blue-300 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/5 bg-white overflow-hidden relative">
                    <div>
                        <div class="p-6 pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs group-hover:from-blue-600 group-hover:to-indigo-600 group-hover:text-white group-hover:border-transparent transition duration-200">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition">Daily Report</h3>
                                        <p class="mt-0.5 text-sm text-slate-500">Log daily work progress, site issues, and photos.</p>
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200/70 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition flex-shrink-0">
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-5">
                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70 group-hover:bg-blue-50/30 group-hover:border-blue-100 transition">
                            @if ($dailyReportSummary['is_admin'])
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Submitted Today</p>
                                    @if ($dailyReportSummary['unreviewed'] > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                            {{ $dailyReportSummary['unreviewed'] }} pending review
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-2xl font-black text-slate-900">
                                    {{ $dailyReportSummary['today_submitted'] }}
                                    <span class="text-sm font-semibold text-slate-500">/ {{ $dailyReportSummary['total_employees'] }} {{ \Illuminate\Support\Str::plural('employee', $dailyReportSummary['total_employees']) }}</span>
                                </p>

                                <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-600">
                                        This month: <strong>{{ $dailyReportSummary['monthly_total'] }} {{ \Illuminate\Support\Str::plural('report', $dailyReportSummary['monthly_total']) }}</strong>
                                    </span>
                                    <span class="font-semibold text-blue-600 group-hover:text-blue-700">View Team &rarr;</span>
                                </div>
                            @else
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Today's Status</p>
                                    @if ($dailyReportSummary['has_reported_today'])
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">
                                            Logged
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                            Due Today
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-2xl font-black {{ $dailyReportSummary['has_reported_today'] ? 'text-emerald-600' : 'text-slate-900' }}">
                                    {{ $dailyReportSummary['has_reported_today'] ? 'Submitted' : 'Not Submitted' }}
                                </p>

                                <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-600">
                                        This month: <strong>{{ $dailyReportSummary['monthly_total'] }}</strong>
                                    </span>
                                    <span class="font-medium text-emerald-700 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Reviewed: <strong>{{ $dailyReportSummary['reviewed_total'] }}</strong>
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </a>

                {{-- ================================================= --}}
                {{-- 5. ADMIN PANEL (Admin Only) --}}
                {{-- ================================================= --}}
                @if ($isAdmin && isset($adminSummary))
                    <a href="{{ route('admin.dashboard') }}" class="group flex flex-col justify-between haskon-card border border-slate-200/90 hover:border-blue-300 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-900/5 bg-white overflow-hidden relative">
                        <div>
                            <div class="p-6 pb-0">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs group-hover:from-blue-600 group-hover:to-indigo-600 group-hover:text-white group-hover:border-transparent transition duration-200">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition">Admin Panel</h3>
                                            <p class="mt-0.5 text-sm text-slate-500">Centralized user accounts, company groups, and WhatsApp gateway.</p>
                                        </div>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-200/70 flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition flex-shrink-0">
                                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 pt-5">
                            <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70 group-hover:bg-blue-50/30 group-hover:border-blue-100 transition">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Accounts</p>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-700">
                                        {{ $adminSummary['total_groups'] }} {{ \Illuminate\Support\Str::plural('group', $adminSummary['total_groups']) }}
                                    </span>
                                </div>

                                <p class="mt-1 text-2xl font-black text-slate-900">
                                    {{ $adminSummary['active_users'] }}
                                    <span class="text-sm font-semibold text-slate-500">/ {{ $adminSummary['total_users'] }} {{ \Illuminate\Support\Str::plural('user', $adminSummary['total_users']) }}</span>
                                </p>

                                <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                                    <span class="font-medium text-emerald-700 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        WA Linked: <strong>{{ $adminSummary['wa_linked'] }}</strong>
                                    </span>
                                    <span class="font-semibold text-blue-600 group-hover:text-blue-700">Open Console &rarr;</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
