@php
    $isAdmin = Auth::user()->isAdmin();
    $activeFilterCount = collect([
        request('start_date'),
        request('end_date'),
        request('review_status'),
        $isAdmin ? request('group_id') : null,
        $isAdmin ? request('user_id') : null,
    ])->filter(fn ($v) => filled($v))->count();
@endphp

<div
    x-data="{ filterOpen: {{ $activeFilterCount > 0 ? 'true' : 'false' }} }"
    class="haskon-card rounded-2xl bg-white border border-slate-200/90 overflow-hidden"
>
    {{-- Header + Search & Collapsible Filter --}}
    <div class="p-4 sm:p-5 border-b border-slate-200/80 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 shadow-2xs flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">
                        {{ $isAdmin ? 'Team Daily Reports' : 'My Daily Reports' }}
                    </h2>
                    <p class="text-xs text-slate-500">Tap the eye icon to view full details & work photos.</p>
                </div>
            </div>

            <span class="self-start sm:self-center inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-200/80">
                {{ $reports->total() }} {{ \Illuminate\Support\Str::plural('report', $reports->total()) }}
            </span>
        </div>

        <form method="GET" action="{{ route('daily-reports.index') }}" class="space-y-3">
            <div class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ $isAdmin ? 'Search employee, site/location, or activities...' : 'Search site/location, activities, or issues...' }}"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border-slate-300 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="filterOpen = !filterOpen"
                        class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border text-xs sm:text-sm font-semibold transition cursor-pointer"
                        :class="filterOpen || {{ $activeFilterCount > 0 ? 'true' : 'false' }}
                            ? 'border-blue-300 bg-blue-50 text-blue-700'
                            : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filters
                        @if ($activeFilterCount > 0)
                            <span class="px-1.5 py-0.5 rounded-full bg-blue-600 text-white text-[10px] font-extrabold">
                                {{ $activeFilterCount }}
                            </span>
                        @endif
                    </button>

                    <button
                        type="submit"
                        class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-xs sm:text-sm font-semibold hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition shadow-2xs cursor-pointer"
                    >
                        Search
                    </button>

                    @if (request()->hasAny(['search', 'start_date', 'end_date', 'review_status', 'group_id', 'user_id']))
                        <a
                            href="{{ route('daily-reports.index') }}"
                            class="px-3 py-2.5 rounded-xl border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-600 hover:bg-rose-100 transition"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            {{-- Collapsible Filter Panel --}}
            <div
                x-cloak
                x-show="filterOpen"
                x-transition
                class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 {{ $isAdmin ? 'lg:grid-cols-5' : 'lg:grid-cols-3' }} gap-3"
            >
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">From Date</label>
                    <input
                        type="date"
                        name="start_date"
                        value="{{ request('start_date') }}"
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">To Date</label>
                    <input
                        type="date"
                        name="end_date"
                        value="{{ request('end_date') }}"
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                @if ($isAdmin)
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Group / Department</label>
                        <select name="group_id" class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">All Groups</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}" @selected(request('group_id') == $group->id)>
                                    {{ $group->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Employee</label>
                        <select name="user_id" class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">All Employees</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>
                                    {{ $u->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Review Status</label>
                    <select name="review_status" class="w-full rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">All Statuses</option>
                        <option value="pending" @selected(request('review_status') === 'pending')>Pending Review</option>
                        <option value="reviewed" @selected(request('review_status') === 'reviewed')>Reviewed</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    @if ($reports->count() > 0)
        {{-- ================================================= --}}
        {{-- 1. DESKTOP TABLE (md and up) --}}
        {{-- ================================================= --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/80">
                <thead class="bg-slate-50/90">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Date</th>
                        @if ($isAdmin)
                            <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Employee</th>
                        @endif
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Activities & Location</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Photos</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($reports as $report)
                        @php
                            $canModify = $report->canBeModifiedBy(Auth::user());
                            $reportPayload = [
                                'id' => $report->id,
                                'user_name' => $report->user?->name ?? '-',
                                'groups' => $report->user?->groups->pluck('name')->values()->all() ?? [],
                                'report_date' => $report->report_date->format('Y-m-d'),
                                'date_formatted' => $report->report_date->translatedFormat('d M Y'),
                                'day_name' => $report->report_date->translatedFormat('l'),
                                'location' => $report->location,
                                'activities' => $report->activities,
                                'obstacles' => $report->obstacles,
                                'next_plan' => $report->next_plan,
                                'is_reviewed' => $report->isReviewed(),
                                'reviewer_name' => $report->reviewer?->name,
                                'reviewed_at_formatted' => $report->reviewed_at?->format('d M Y, H:i'),
                                'created_at_formatted' => $report->created_at->format('d M Y, H:i'),
                                'can_modify' => $canModify,
                                'attachments' => $report->attachments->map(fn ($att) => [
                                    'id' => $att->id,
                                    'name' => $att->file_name,
                                    'url' => route('daily-reports.attachments.show', $att),
                                    'download_url' => route('daily-reports.attachments.show', ['attachment' => $att->id, 'download' => 1]),
                                ])->values()->all(),
                            ];
                        @endphp

                        <tr class="hover:bg-blue-50/30 transition">
                            {{-- Date --}}
                            <td class="px-5 py-4 whitespace-nowrap align-top">
                                <div class="text-sm font-bold text-slate-900">
                                    {{ $report->report_date->translatedFormat('d M Y') }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $report->report_date->translatedFormat('l') }}
                                </div>
                            </td>

                            {{-- Employee (Admin) --}}
                            @if ($isAdmin)
                                <td class="px-5 py-4 whitespace-nowrap align-top">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-full haskon-avatar-blue text-xs font-bold flex items-center justify-center flex-shrink-0 shadow-2xs">
                                            {{ strtoupper(substr($report->user?->name ?? 'U', 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">{{ $report->user?->name }}</div>
                                            <div class="flex flex-wrap gap-1 mt-0.5">
                                                @forelse ($report->user?->groups ?? [] as $g)
                                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                                        {{ $g->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-[11px] text-slate-400">No Group</span>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            @endif

                            {{-- Activities & Location --}}
                            <td class="px-5 py-4 align-top max-w-md">
                                @if ($report->location)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 mb-1.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-semibold">
                                        <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $report->location }}
                                    </span>
                                @endif
                                <p class="text-sm text-slate-800 line-clamp-2 whitespace-pre-line">{{ $report->activities }}</p>

                                @if ($report->obstacles)
                                    <p class="mt-1 text-xs text-rose-600 font-medium line-clamp-1">
                                        Issue: {{ $report->obstacles }}
                                    </p>
                                @endif
                            </td>

                            {{-- Photo Proof --}}
                            <td class="px-5 py-4 whitespace-nowrap align-top">
                                @if ($report->attachments->count() > 0)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200/90">
                                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $report->attachments->count() }} {{ \Illuminate\Support\Str::plural('photo', $report->attachments->count()) }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>

                            {{-- Review Status --}}
                            <td class="px-5 py-4 whitespace-nowrap align-top">
                                @if ($report->isReviewed())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Reviewed
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Pending
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4 whitespace-nowrap text-right align-top">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click='openDetail(@json($reportPayload))'
                                        class="p-2 rounded-xl border border-slate-200/90 bg-white text-slate-600 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition cursor-pointer"
                                        title="View Details"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    @if ($canModify)
                                        <button
                                            type="button"
                                            @click='openEdit(@json($reportPayload))'
                                            class="p-2 rounded-xl border border-slate-200/90 bg-white text-slate-600 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition cursor-pointer"
                                            title="Edit Report"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click='openDelete(@json($reportPayload))'
                                            class="p-2 rounded-xl border border-rose-200/90 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition cursor-pointer"
                                            title="Delete Report"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @else
                                        <span
                                            class="p-2 rounded-xl border border-slate-100 text-slate-300 cursor-not-allowed"
                                            title="Automatically locked after 24 hours"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ================================================= --}}
        {{-- 2. MOBILE CARD LIST (below md) --}}
        {{-- ================================================= --}}
        <div class="md:hidden divide-y divide-slate-200/80">
            @foreach ($reports as $report)
                @php
                    $canModify = $report->canBeModifiedBy(Auth::user());
                    $reportPayload = [
                        'id' => $report->id,
                        'user_name' => $report->user?->name ?? '-',
                        'groups' => $report->user?->groups->pluck('name')->values()->all() ?? [],
                        'report_date' => $report->report_date->format('Y-m-d'),
                        'date_formatted' => $report->report_date->translatedFormat('d M Y'),
                        'day_name' => $report->report_date->translatedFormat('l'),
                        'location' => $report->location,
                        'activities' => $report->activities,
                        'obstacles' => $report->obstacles,
                        'next_plan' => $report->next_plan,
                        'is_reviewed' => $report->isReviewed(),
                        'reviewer_name' => $report->reviewer?->name,
                        'reviewed_at_formatted' => $report->reviewed_at?->format('d M Y, H:i'),
                        'created_at_formatted' => $report->created_at->format('d M Y, H:i'),
                        'can_modify' => $canModify,
                        'attachments' => $report->attachments->map(fn ($att) => [
                            'id' => $att->id,
                            'name' => $att->file_name,
                            'url' => route('daily-reports.attachments.show', $att),
                            'download_url' => route('daily-reports.attachments.show', ['attachment' => $att->id, 'download' => 1]),
                        ])->values()->all(),
                    ];
                @endphp

                <div class="p-4 space-y-3 bg-white">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="text-sm font-bold text-slate-900">
                                {{ $report->report_date->translatedFormat('l, d M Y') }}
                            </div>
                            @if ($isAdmin)
                                <div class="text-xs font-semibold text-slate-600 mt-0.5">
                                    {{ $report->user?->name }}
                                    @if ($report->user?->groups->isNotEmpty())
                                        <span class="text-slate-400">&bull; {{ $report->user->groups->pluck('name')->join(', ') }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if ($report->isReviewed())
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[11px] font-semibold">
                                Reviewed
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-semibold">
                                Pending
                            </span>
                        @endif
                    </div>

                    @if ($report->location)
                        <div>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200/80 text-[11px] font-semibold">
                                {{ $report->location }}
                            </span>
                        </div>
                    @endif

                    <p class="text-sm text-slate-700 line-clamp-3 whitespace-pre-line">{{ $report->activities }}</p>

                    @if ($report->obstacles)
                        <p class="text-xs text-rose-600 font-medium line-clamp-1">
                            Issue: {{ $report->obstacles }}
                        </p>
                    @endif

                    <div class="pt-2 flex items-center justify-between gap-2 border-t border-slate-100">
                        <div class="text-xs text-slate-500">
                            @if ($report->attachments->count() > 0)
                                <span class="font-semibold text-slate-700">{{ $report->attachments->count() }} {{ \Illuminate\Support\Str::plural('photo', $report->attachments->count()) }} attached</span>
                            @else
                                <span>No photos</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click='openDetail(@json($reportPayload))'
                                class="px-3 py-1.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition"
                            >
                                Details
                            </button>

                            @if ($canModify)
                                <button
                                    type="button"
                                    @click='openEdit(@json($reportPayload))'
                                    class="px-2.5 py-1.5 rounded-xl border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    @click='openDelete(@json($reportPayload))'
                                    class="px-2.5 py-1.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-600 text-xs font-semibold"
                                >
                                    Delete
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($reports->hasPages())
            <div class="px-5 py-4 border-t border-slate-200/80 bg-slate-50/40">
                {{ $reports->links() }}
            </div>
        @endif
    @else
        <div class="px-6 py-14 text-center">
            <div class="w-12 h-12 mx-auto rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">No daily reports yet</h3>
            <p class="mt-1 text-xs text-slate-500 max-w-sm mx-auto">
                Submitted daily work reports will appear here.
            </p>
        </div>
    @endif
</div>
