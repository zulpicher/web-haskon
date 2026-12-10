<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">
                    Beranda
                </h1>
                <p class="mt-0.5 text-sm font-medium text-zinc-500">
                    Selamat datang kembali, <span class="text-zinc-800 font-semibold">{{ Auth::user()->name }}</span>
                </p>
            </div>

            <div class="flex items-center gap-2">
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.groups.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition">
                        Kelola Group
                    </a>
                @endif
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-zinc-900 text-white shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem Aktif
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                {{-- ================================================= --}}
                {{-- 1. BUKU KAS --}}
                {{-- ================================================= --}}
                @if (Auth::user()->canAccessBukuKas())
                    {{-- STATE: TERBUKA --}}
                    <a href="{{ route('buku-kas.dashboard') }}" class="group flex flex-col justify-between haskon-card border border-zinc-200 hover:border-zinc-900 transition duration-200 hover:-translate-y-1 hover:shadow-lg bg-white overflow-hidden relative">
                        <div>
                            <div class="h-1 bg-zinc-900 w-full"></div>
                            <div class="p-6 pb-0">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-zinc-900 text-amber-400 flex items-center justify-center shadow-xs border border-zinc-800">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-zinc-900 group-hover:text-zinc-950 transition">Buku Kas</h3>
                                            <p class="mt-0.5 text-sm text-zinc-500">Kelola pemasukan, pengeluaran, dan kondisi kas.</p>
                                        </div>
                                    </div>
                                    <div class="w-8 h-8 rounded-lg bg-zinc-100 flex items-center justify-center text-zinc-400 group-hover:bg-zinc-900 group-hover:text-white transition flex-shrink-0">
                                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(isset($bukuKasSummary))
                            <div class="p-6 pt-5">
                                <div class="p-4 rounded-xl bg-zinc-50 border border-zinc-100">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Saldo saat ini</p>
                                    <p class="mt-1 text-2xl font-black {{ $bukuKasSummary['balance'] < 0 ? 'text-rose-600' : 'text-zinc-900' }}">
                                        Rp {{ number_format($bukuKasSummary['balance'], 0, ',', '.') }}
                                    </p>
                                    <div class="mt-3 pt-3 border-t border-zinc-200/80 flex flex-wrap items-center justify-between gap-2 text-xs">
                                        <span class="font-medium text-emerald-700 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            Masuk: <strong>Rp {{ number_format($bukuKasSummary['income'], 0, ',', '.') }}</strong>
                                        </span>
                                        <span class="font-medium text-rose-700 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                            Keluar: <strong>Rp {{ number_format($bukuKasSummary['expense'], 0, ',', '.') }}</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </a>
                @else
                    {{-- STATE: TERKUNCI (DISABLED) --}}
                    <div class="flex flex-col justify-between haskon-card border border-zinc-200 bg-zinc-50 overflow-hidden relative opacity-80 cursor-not-allowed">
                        <div>
                            <div class="h-1 bg-zinc-300 w-full"></div>
                            <div class="p-6 pb-0">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-zinc-200 text-zinc-400 flex items-center justify-center border border-zinc-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-zinc-500">Buku Kas</h3>
                                        <p class="mt-0.5 text-sm text-zinc-400">Kelola pemasukan, pengeluaran, dan laporan kas perusahaan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 pt-5">
                            <div class="pt-5 border-t border-zinc-200 flex items-center justify-between">
                                <span class="text-xs font-medium text-zinc-400">Akses terbatas</span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-200">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Khusus Finance
                                </span>
                            </div>
                        </div>
                    </div>
                @endif


                {{-- ================================================= --}}
                {{-- 2. TASK MANAGEMENT --}}
                {{-- ================================================= --}}
                <a href="{{ route('tasks.index') }}" class="group flex flex-col justify-between haskon-card border border-zinc-200 hover:border-zinc-900 transition duration-200 hover:-translate-y-1 hover:shadow-lg bg-white overflow-hidden relative">
                    <div>
                        <div class="h-1 bg-zinc-900 w-full"></div>
                        <div class="p-6 pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-zinc-900 text-amber-400 flex items-center justify-center shadow-xs border border-zinc-800">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-zinc-900 group-hover:text-zinc-950 transition">Task Management</h3>
                                        <p class="mt-0.5 text-sm text-zinc-500">Kelola pekerjaan, tiket divisi, dan progres tim.</p>
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-lg bg-zinc-100 flex items-center justify-center text-zinc-400 group-hover:bg-zinc-900 group-hover:text-white transition flex-shrink-0">
                                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-5">
                        <div class="p-4 rounded-xl bg-zinc-50 border border-zinc-100">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                                    {{ $taskSummary['is_admin'] ? 'Task Aktif Perusahaan' : 'Tugas Masuk Aktif' }}
                                </p>
                                @if ($taskSummary['overdue'] > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700">
                                        {{ $taskSummary['overdue'] }} Overdue
                                    </span>
                                @endif
                            </div>

                            <p class="mt-1 text-2xl font-black text-zinc-900">
                                {{ $taskSummary['active'] }} <span class="text-sm font-semibold text-zinc-500">pekerjaan</span>
                            </p>

                            <div class="mt-3 pt-3 border-t border-zinc-200/80 flex items-center justify-between text-xs">
                                <span class="font-medium text-amber-700 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    Dikerjakan: <strong>{{ $taskSummary['in_progress'] }}</strong>
                                </span>
                                <span class="font-medium text-emerald-700 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Selesai: <strong>{{ $taskSummary['completed'] }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>


                {{-- ================================================= --}}
                {{-- 3. MODUL MENDATANG (PLACEHOLDER RAPI) --}}
                {{-- ================================================= --}}
                <div class="flex flex-col justify-between haskon-card border border-dashed border-zinc-300 bg-zinc-50/70 overflow-hidden relative">
                    <div>
                        <div class="h-1 bg-amber-400/60 w-full"></div>
                        <div class="p-6 pb-0">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-zinc-200/80 text-zinc-500 flex items-center justify-center border border-zinc-300/80">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-zinc-700">Modul Operasional</h3>
                                    <p class="mt-0.5 text-sm text-zinc-500">Ruang ekspansi sistem internal PT HASKON CITRA PERDANA berikutnya.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-5">
                        <div class="pt-5 border-t border-zinc-200/80 flex items-center justify-between">
                            <span class="text-xs font-medium text-zinc-400">Status Modul</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white text-zinc-600 border border-zinc-200 shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                Segera Hadir
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>