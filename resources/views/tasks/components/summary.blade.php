{{-- resources/views/tasks/components/summary.blade.php --}}
@php
    $currentStatus = request('status');
    $isOverdueFilter = request()->boolean('overdue');
@endphp

<div class="grid grid-cols-2 md:grid-cols-5 gap-3 sm:gap-4">

    {{-- Total Task (Signature Blue-Indigo Gradient Card) --}}
    <a
        href="{{ route('tasks.index', ['tab' => $activeTab]) }}"
        class="haskon-card-hero relative overflow-hidden col-span-2 md:col-span-1 p-4 sm:p-5 block transition hover:-translate-y-0.5 {{ !$currentStatus && !$isOverdueFilter ? 'ring-2 ring-blue-500 ring-offset-2' : '' }}"
    >
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/15 rounded-full blur-xl pointer-events-none"></div>
        <div class="flex items-start justify-between gap-3 relative z-10">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-blue-100">Total Task</p>
                <p class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-black text-white">{{ $totalTasks }}</p>
            </div>
            <div class="p-2 rounded-xl bg-white/15 text-white border border-white/25 backdrop-blur-xs flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-xs font-medium text-blue-100/90 relative z-10">
            @if ($activeTab === 'incoming')
                Tugas masuk untuk Anda
            @elseif ($activeTab === 'sent')
                Tugas yang Anda kirim
            @else
                Seluruh task perusahaan
            @endif
        </p>
    </a>

    {{-- To Do --}}
    <a
        href="{{ route('tasks.index', ['tab' => $activeTab, 'status' => 'todo']) }}"
        class="haskon-card p-3.5 sm:p-5 block transition hover:-translate-y-0.5 {{ $currentStatus === 'todo' ? 'ring-2 ring-blue-600 border-blue-600' : '' }}"
    >
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs sm:text-sm font-medium text-slate-500">To Do</p>
                <p class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-black text-slate-900">{{ $todoTasks }}</p>
            </div>
            <div class="p-1.5 sm:p-2 rounded-xl bg-slate-100 text-slate-600 border border-slate-200/80 flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $statusMap['todo']['icon'] }}"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-[11px] sm:text-xs font-medium text-slate-400">Belum dikerjakan</p>
    </a>

    {{-- In Progress --}}
    <a
        href="{{ route('tasks.index', ['tab' => $activeTab, 'status' => 'in_progress']) }}"
        class="haskon-card p-3.5 sm:p-5 block transition hover:-translate-y-0.5 {{ $currentStatus === 'in_progress' ? 'ring-2 ring-amber-400 border-amber-400' : '' }}"
    >
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs sm:text-sm font-medium text-slate-500">In Progress</p>
                <p class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-black text-amber-500">{{ $inProgressTasks }}</p>
            </div>
            <div class="p-1.5 sm:p-2 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/80 flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $statusMap['in_progress']['icon'] }}"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-[11px] sm:text-xs font-medium text-slate-400">Sedang dikerjakan</p>
    </a>

    {{-- Completed --}}
    <a
        href="{{ route('tasks.index', ['tab' => $activeTab, 'status' => 'completed']) }}"
        class="haskon-card p-3.5 sm:p-5 block transition hover:-translate-y-0.5 {{ $currentStatus === 'completed' ? 'ring-2 ring-emerald-500 border-emerald-500' : '' }}"
    >
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs sm:text-sm font-medium text-slate-500">Completed</p>
                <p class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-black text-emerald-600">{{ $completedTasks }}</p>
            </div>
            <div class="p-1.5 sm:p-2 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/80 flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $statusMap['completed']['icon'] }}"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-[11px] sm:text-xs font-medium text-slate-400">Sudah selesai</p>
    </a>

    {{-- Overdue --}}
    <a
        href="{{ route('tasks.index', ['tab' => $activeTab, 'overdue' => 1]) }}"
        class="bg-rose-50/60 border border-rose-200/90 rounded-[0.875rem] p-3.5 sm:p-5 shadow-2xs block transition hover:-translate-y-0.5 {{ $isOverdueFilter ? 'ring-2 ring-rose-500 border-rose-500' : '' }}"
    >
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-rose-600">Overdue</p>
                <p class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-black text-rose-600">{{ $overdueTasks }}</p>
            </div>
            <div class="p-1.5 sm:p-2 rounded-xl bg-rose-100/80 text-rose-600 border border-rose-200/80 flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 3h15.58a2 2 0 001.74-3l-7.82-14a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
        </div>
        <p class="mt-2 sm:mt-3 text-[11px] sm:text-xs font-medium text-rose-500">Melewati deadline</p>
    </a>

</div>
