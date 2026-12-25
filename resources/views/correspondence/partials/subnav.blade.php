@php
    $isRegisterPage = request()->routeIs('correspondence.index');
    $currentGroup = request()->query('group', 'all');
    $navTabs = [
        ['key' => 'all', 'label' => 'All Records'],
        ['key' => 'project', 'label' => 'Project'],
        ['key' => 'tender', 'label' => 'Tender'],
        ['key' => 'legal', 'label' => 'Project Legal'],
        ['key' => 'office', 'label' => 'Office Letter'],
        ['key' => 'submittals', 'label' => 'Submittals'],
    ];
@endphp

<div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-slate-200/80 bg-white p-2 shadow-2xs">
    <div class="flex flex-wrap items-center gap-1.5">
        @foreach ($navTabs as $tab)
            @php
                $active = $isRegisterPage && $currentGroup === $tab['key'];
            @endphp
            <a
                href="{{ route('correspondence.index', ['group' => $tab['key']]) }}"
                class="inline-flex items-center rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ $active ? 'bg-blue-600 text-white shadow-xs shadow-blue-600/20' : 'text-slate-600 hover:bg-blue-50/70 hover:text-blue-700' }}"
            >
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-1.5 border-t border-slate-100 pt-2 sm:border-t-0 sm:pt-0">
        <a
            href="{{ route('correspondence.templates.index') }}"
            class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('correspondence.templates.*') ? 'bg-blue-600 text-white shadow-xs shadow-blue-600/20' : 'bg-slate-50 text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200/80' }}"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Sample Templates
        </a>

        @if (auth()->user()->isAdmin())
            <a
                href="{{ route('correspondence.projects.index') }}"
                class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('correspondence.projects.*') ? 'bg-blue-600 text-white shadow-xs shadow-blue-600/20' : 'bg-slate-50 text-slate-700 hover:bg-blue-50 hover:text-blue-700 border border-slate-200/80' }}"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Master Projects
            </a>
        @endif
    </div>
</div>
