{{-- resources/views/tasks/components/task-table.blade.php --}}
<div class="mt-6 haskon-card overflow-hidden">
    {{-- Tab Navigasi Scope Task (Scrollable horizontal halus di layar HP sangat sempit) --}}
    <div class="px-4 sm:px-5 pt-3 sm:pt-4 border-b border-zinc-200 bg-zinc-50/60 flex items-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar">
        @if (auth()->user()->isAdmin())
            <a
                href="{{ route('tasks.index', array_merge(request()->except('page'), ['tab' => 'all'])) }}"
                class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition {{ $activeTab === 'all' ? 'border-zinc-900 text-zinc-900 bg-white rounded-t-lg' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}"
            >
                Semua Task
                <span class="px-2 py-0.5 text-[11px] sm:text-xs rounded-full {{ $activeTab === 'all' ? 'bg-zinc-900 text-amber-400' : 'bg-zinc-200 text-zinc-700' }}">
                    {{ $allCount }}
                </span>
            </a>
        @endif

        <a
            href="{{ route('tasks.index', array_merge(request()->except('page'), ['tab' => 'incoming'])) }}"
            class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition {{ $activeTab === 'incoming' ? 'border-zinc-900 text-zinc-900 bg-white rounded-t-lg' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}"
        >
            Tugas Masuk
            <span class="px-2 py-0.5 text-[11px] sm:text-xs rounded-full {{ $activeTab === 'incoming' ? 'bg-zinc-900 text-amber-400' : 'bg-zinc-200 text-zinc-700' }}">
                {{ $incomingCount }}
            </span>
        </a>

        <a
            href="{{ route('tasks.index', array_merge(request()->except('page'), ['tab' => 'sent'])) }}"
            class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition {{ $activeTab === 'sent' ? 'border-zinc-900 text-zinc-900 bg-white rounded-t-lg' : 'border-transparent text-zinc-500 hover:text-zinc-800' }}"
        >
            Tugas Terkirim
            <span class="px-2 py-0.5 text-[11px] sm:text-xs rounded-full {{ $activeTab === 'sent' ? 'bg-zinc-900 text-amber-400' : 'bg-zinc-200 text-zinc-700' }}">
                {{ $sentCount }}
            </span>
        </a>
    </div>

    {{-- Header Card --}}
    <div class="px-4 sm:px-5 py-4 border-b border-zinc-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-zinc-900 text-white flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <div class="min-w-0">
                <h3 class="font-bold text-zinc-900 truncate">
                    @if ($activeTab === 'incoming')
                        Daftar Tugas Masuk
                    @elseif ($activeTab === 'sent')
                        Daftar Tugas Terkirim
                    @else
                        Daftar Seluruh Pekerjaan
                    @endif
                </h3>
                <p class="text-xs font-medium text-zinc-500 mt-0.5 truncate">
                    @if ($activeTab === 'incoming')
                        Task yang ditugaskan kepada Anda.
                    @elseif ($activeTab === 'sent')
                        Task yang Anda kirimkan ke anggota atau divisi lain.
                    @else
                        Seluruh task perusahaan beserta status dan deadline-nya.
                    @endif
                </p>
            </div>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg bg-zinc-100 border border-zinc-200 text-xs sm:text-sm font-semibold text-zinc-800 flex-shrink-0">
            {{ $tasks->total() }} task
        </span>
    </div>

    {{-- Filter & Pencarian Bar --}}
    <form method="GET" action="{{ route('tasks.index') }}" class="px-4 sm:px-5 py-3.5 border-b border-zinc-200 bg-zinc-50/70">
        <input type="hidden" name="tab" value="{{ $activeTab }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 sm:gap-3 items-center">
            {{-- Input Pencarian --}}
            <div class="sm:col-span-2 lg:col-span-4 relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-zinc-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                    </svg>
                </div>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul atau deskripsi task..."
                    class="w-full pl-9 pr-3 py-2 rounded-lg border border-zinc-300 bg-white text-sm text-zinc-800 placeholder-zinc-400 focus:border-amber-400 focus:ring-amber-400"
                >
            </div>

            {{-- Filter Status --}}
            <div class="lg:col-span-2">
                <select
                    name="status"
                    class="w-full py-2 px-3 rounded-lg border border-zinc-300 bg-white text-sm text-zinc-800 focus:border-amber-400 focus:ring-amber-400"
                >
                    <option value="">Semua Status</option>
                    <option value="todo" {{ request('status') === 'todo' ? 'selected' : '' }}>To Do</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            {{-- Filter Prioritas --}}
            <div class="lg:col-span-2">
                <select
                    name="priority"
                    class="w-full py-2 px-3 rounded-lg border border-zinc-300 bg-white text-sm text-zinc-800 focus:border-amber-400 focus:ring-amber-400"
                >
                    <option value="">Semua Prioritas</option>
                    <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>

            {{-- Filter Group --}}
            <div class="lg:col-span-2">
                <select
                    name="group_id"
                    class="w-full py-2 px-3 rounded-lg border border-zinc-300 bg-white text-sm text-zinc-800 focus:border-amber-400 focus:ring-amber-400"
                >
                    <option value="">Semua Group</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" {{ (string) request('group_id') === (string) $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol Aksi Filter --}}
            <div class="lg:col-span-2 flex items-center gap-2">
                <button
                    type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-sm font-semibold hover:bg-zinc-800 focus:ring-2 focus:ring-amber-400 transition"
                >
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter
                </button>

                @if (request()->filled('search') || request()->filled('status') || request()->filled('priority') || request()->filled('group_id'))
                    <a
                        href="{{ route('tasks.index', ['tab' => $activeTab]) }}"
                        title="Reset Filter"
                        class="inline-flex items-center justify-center px-3 py-2 rounded-lg border border-zinc-300 bg-white text-sm font-semibold text-zinc-700 hover:bg-zinc-100 transition"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    @if ($tasks->isEmpty())
        {{-- ========================================================= --}}
        {{-- EMPTY STATE BERSAMA (MOBILE & DESKTOP) --}}
        {{-- ========================================================= --}}
        <div class="px-5 py-12 text-center">
            <div class="mx-auto mb-3 flex items-center justify-center w-12 h-12 rounded-xl bg-zinc-100 text-zinc-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $statusMap['todo']['icon'] }}"/>
                </svg>
            </div>

            @if (request()->filled('search') || request()->filled('status') || request()->filled('priority') || request()->filled('group_id'))
                <p class="font-semibold text-zinc-800">Tidak ada task yang sesuai filter</p>
                <p class="text-xs text-zinc-500 mt-1">
                    Coba ubah kata kunci pencarian atau klik
                    <a href="{{ route('tasks.index', ['tab' => $activeTab]) }}" class="font-semibold text-amber-600 hover:underline">Reset filter</a>.
                </p>
            @else
                <p class="font-semibold text-zinc-800">
                    @if ($activeTab === 'incoming')
                        Belum ada tugas masuk untuk Anda
                    @elseif ($activeTab === 'sent')
                        Anda belum mengirim task apa pun
                    @else
                        Belum ada task
                    @endif
                </p>
                <p class="text-xs text-zinc-500 mt-1">Klik <span class="font-semibold text-zinc-700">Tambah Task</span> untuk membuat task baru.</p>
            @endif
        </div>
    @else
        {{-- ========================================================= --}}
        {{-- 1. TAMPILAN MOBILE: CARD LIST (< 768px / md:hidden) --}}
        {{-- ========================================================= --}}
        <div class="md:hidden divide-y divide-zinc-200">
            @foreach ($tasks as $task)
                @php
                    $isOverdue = $task->isOverdue();
                    $status = $statusMap[$task->status] ?? $fallbackStatus;
                    $statusLabel = $status['label'] ?? ucfirst(str_replace('_', ' ', $task->status));
                    $canManage = $task->canBeManagedBy(auth()->user());
                    $canUpdateStatus = $task->canUpdateStatusBy(auth()->user());
                    $pColor = match($task->priority) {
                        'urgent' => 'text-rose-700 bg-rose-100 border-rose-200',
                        'high'   => 'text-orange-700 bg-orange-100 border-orange-200',
                        'medium' => 'text-amber-700 bg-amber-100 border-amber-200',
                        'low'    => 'text-emerald-700 bg-emerald-100 border-emerald-200',
                        default  => 'text-zinc-700 bg-zinc-100 border-zinc-200',
                    };
                @endphp

                <div class="p-4 space-y-3.5 {{ $isOverdue ? 'bg-red-50/35' : 'bg-white' }}">
                    {{-- Baris Atas: Group, Prioritas, & Badge Overdue --}}
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-zinc-100 border border-zinc-200 text-xs font-medium text-zinc-700">
                                <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                {{ $task->group->name }}
                            </span>

                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $pColor }}">
                                {{ $task->priority }}
                            </span>
                        </div>

                        @if ($isOverdue)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-red-100 text-[11px] font-semibold text-red-600 flex-shrink-0">
                                Overdue
                            </span>
                        @endif
                    </div>

                    {{-- Judul Task & Info Pengirim --}}
                    <div>
                        <button
                            type="button"
                            @click="openDetail(@js($task))"
                            class="text-left font-bold text-base text-zinc-900 hover:text-amber-700 transition leading-snug line-clamp-2"
                        >
                            {{ $task->title }}
                        </button>

                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-zinc-500">
                            <span>
                                Dari: <strong class="font-semibold text-zinc-700">{{ $task->creator?->name ?? '-' }}</strong>
                            </span>

                            @if ($task->comments->isNotEmpty())
                                <span class="inline-flex items-center gap-1 text-zinc-500">
                                    <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    {{ $task->comments->count() }} komentar
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Kotak Ringkas Assignee & Deadline --}}
                    <div class="grid grid-cols-2 gap-2.5 rounded-xl bg-zinc-50 border border-zinc-200/80 p-3 text-xs">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-400">Penerima</span>
                            @if ($task->assignees->isNotEmpty())
                                <div class="mt-1.5 flex items-center gap-1.5">
                                    <div class="flex -space-x-1.5 flex-shrink-0">
                                        @foreach ($task->assignees->take(2) as $assignee)
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-zinc-900 text-amber-400 text-[10px] font-bold ring-2 ring-white">
                                                {{ mb_strtoupper(mb_substr($assignee->name, 0, 1)) }}
                                            </span>
                                        @endforeach
                                        @if ($task->assignees->count() > 2)
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-zinc-200 text-zinc-700 text-[10px] font-bold ring-2 ring-white">
                                                +{{ $task->assignees->count() - 2 }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="font-medium text-zinc-800 truncate">
                                        {{ $task->assignees->pluck('name')->join(', ') }}
                                    </span>
                                </div>
                            @else
                                <span class="mt-1.5 block text-zinc-400">-</span>
                            @endif
                        </div>

                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-400">Deadline</span>
                            @if ($task->due_date)
                                <div class="mt-1.5 inline-flex items-center gap-1 {{ $isOverdue ? 'font-semibold text-red-600' : 'font-medium text-zinc-800' }}">
                                    <svg class="w-3.5 h-3.5 {{ $isOverdue ? 'text-red-500' : 'text-zinc-400' }} flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $task->due_date->format('d M Y') }}
                                </div>
                            @else
                                <span class="mt-1.5 block text-zinc-400">Tanpa deadline</span>
                            @endif
                        </div>
                    </div>

                    {{-- Baris Bawah: Kontrol Status & Tombol Aksi --}}
                    <div class="pt-1 flex items-center justify-between gap-2">
                        {{-- Status Dropdown / Badge --}}
                        <div class="flex-1 min-w-0">
                            @if ($canUpdateStatus)
                                <form action="{{ route('tasks.status.update', $task->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <div class="relative inline-flex items-center w-full max-w-[11rem]">
                                        <select
                                            name="status"
                                            onchange="this.form.submit()"
                                            class="w-full appearance-none pl-3 pr-8 py-2 rounded-lg border text-xs font-semibold {{ $status['badge'] }} focus:ring-2 focus:ring-amber-400 cursor-pointer outline-none transition-colors"
                                        >
                                            <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>To Do</option>
                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="cancelled" {{ $task->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        <svg class="pointer-events-none absolute right-2.5 w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-semibold {{ $status['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            @endif
                        </div>

                        {{-- Tombol Aksi Mobile --}}
                        <div class="inline-flex items-center gap-1.5 flex-shrink-0">
                            <button
                                type="button"
                                @click="openDetail(@js($task))"
                                class="inline-flex items-center gap-1.5 px-3 h-9 rounded-lg border border-zinc-200 bg-zinc-100 text-xs font-semibold text-zinc-800 active:bg-zinc-900 active:text-white transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Detail
                            </button>

                            @if ($canManage)
                                <button
                                    type="button"
                                    @click="openEdit(@js($task))"
                                    title="Edit"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-zinc-200 bg-zinc-100 text-zinc-700 active:bg-zinc-900 active:text-white transition"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>

                                <button
                                    type="button"
                                    @click="openDelete(@js($task))"
                                    title="Hapus"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 active:bg-rose-600 active:text-white transition"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ========================================================= --}}
        {{-- 2. TAMPILAN TABLET & DESKTOP: TABEL (>= 768px / hidden md:block) --}}
        {{-- ========================================================= --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-zinc-900 text-xs font-semibold text-zinc-200 uppercase tracking-wider">
                        <th class="px-5 py-3.5">Task</th>
                        <th class="px-5 py-3.5">Assignee</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Deadline</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 text-sm">
                    @foreach ($tasks as $task)
                        @php
                            $isOverdue = $task->isOverdue();
                            $status    = $statusMap[$task->status] ?? $fallbackStatus;
                            $statusLabel = $status['label'] ?? ucfirst(str_replace('_', ' ', $task->status));
                            $canManage = $task->canBeManagedBy(auth()->user());
                            $canUpdateStatus = $task->canUpdateStatusBy(auth()->user());
                            $pColor = match($task->priority) {
                                'urgent' => 'text-rose-700 bg-rose-100 border-rose-200',
                                'high'   => 'text-orange-700 bg-orange-100 border-orange-200',
                                'medium' => 'text-amber-700 bg-amber-100 border-amber-200',
                                'low'    => 'text-emerald-700 bg-emerald-100 border-emerald-200',
                                default  => 'text-zinc-700 bg-zinc-100 border-zinc-200',
                            };
                        @endphp
                        <tr class="{{ $isOverdue ? 'bg-red-50/30' : '' }} hover:bg-zinc-50/70 transition">
                            {{-- Task Info --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="min-w-0">
                                        <div class="font-semibold text-zinc-900 truncate">{{ $task->title }}</div>
                                        <div class="mt-1 flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-zinc-500">
                                                <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                                {{ $task->group->name }}
                                            </span>
                                            <span class="text-zinc-300">•</span>
                                            <span class="text-xs text-zinc-500">
                                                Dari: <span class="font-medium text-zinc-700">{{ $task->creator?->name ?? '-' }}</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $pColor }}">
                                                {{ $task->priority }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Assignees --}}
                            <td class="px-5 py-4">
                                @if ($task->assignees->isNotEmpty())
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex -space-x-2">
                                            @foreach ($task->assignees->take(3) as $assignee)
                                                <span title="{{ $assignee->name }}" class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-zinc-900 text-amber-400 text-xs font-bold ring-2 ring-white">
                                                    {{ mb_strtoupper(mb_substr($assignee->name, 0, 1)) }}
                                                </span>
                                            @endforeach
                                            @if ($task->assignees->count() > 3)
                                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-zinc-100 text-zinc-600 text-[10px] font-bold ring-2 ring-white">
                                                    +{{ $task->assignees->count() - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-zinc-900 font-medium truncate max-w-[10rem]">
                                            {{ $task->assignees->pluck('name')->join(', ') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-zinc-400">-</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                @if ($canUpdateStatus)
                                    <form action="{{ route('tasks.status.update', $task->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <div class="relative inline-flex items-center">
                                            <select name="status" onchange="this.form.submit()" class="appearance-none pl-3 pr-8 py-1 rounded-md border text-sm font-medium {{ $status['badge'] }} focus:ring-2 focus:ring-amber-400 cursor-pointer outline-none transition-colors w-36">
                                                <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>To Do</option>
                                                <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ $task->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                            <svg class="pointer-events-none absolute right-2.5 w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </form>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border text-sm font-medium {{ $status['badge'] }} opacity-90 cursor-not-allowed" title="Hanya penerima task atau Admin yang dapat mengubah status ini.">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
                                        {{ $statusLabel }}
                                    </span>
                                @endif
                            </td>

                            {{-- Deadline --}}
                            <td class="px-5 py-4">
                                @if ($task->due_date)
                                    <div class="inline-flex items-center gap-1.5 {{ $isOverdue ? 'font-semibold text-red-600' : 'text-zinc-700' }}">
                                        <svg class="w-4 h-4 {{ $isOverdue ? 'text-red-500' : 'text-zinc-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $task->due_date->format('d M Y') }}
                                    </div>
                                    @if ($isOverdue)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-red-100 text-[11px] font-semibold text-red-600">Overdue</span>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-zinc-400">Tidak ada Deadline</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" @click="openDetail(@js($task))" title="Detail & Diskusi" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-zinc-200 bg-zinc-100 text-zinc-700 hover:bg-zinc-900 hover:border-zinc-900 hover:text-white transition">
                                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    @if ($canManage)
                                        <button type="button" @click="openEdit(@js($task))" title="Edit" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-zinc-200 bg-zinc-100 text-zinc-700 hover:bg-zinc-900 hover:border-zinc-900 hover:text-white transition">
                                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button type="button" @click="openDelete(@js($task))" title="Hapus" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-500 hover:border-rose-500 hover:text-white transition">
                                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($tasks->hasPages())
        <div class="px-4 sm:px-5 py-4 border-t border-zinc-200 bg-zinc-50/40">
            {{ $tasks->links() }}
        </div>
    @endif
</div>