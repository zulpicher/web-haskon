@if ($summary['is_admin'])
    <div x-data="{ showMissing: false }" class="space-y-3">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- 1. Laporan Hari Ini --}}
            <div class="rounded-2xl bg-zinc-900 text-white p-5 shadow-sm border border-zinc-800">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Lapor Hari Ini</p>
                    <span class="w-9 h-9 rounded-xl bg-zinc-800 text-amber-400 flex items-center justify-center border border-zinc-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-black">
                    {{ $summary['today_submitted'] }}
                    <span class="text-sm font-medium text-zinc-400">/ {{ $summary['total_employees'] }}</span>
                </p>
                <p class="mt-1 text-xs text-zinc-400">{{ today()->translatedFormat('d M Y') }}</p>
            </div>

            {{-- 2. Belum Lapor Hari Ini --}}
            <div class="rounded-2xl bg-white p-5 shadow-2xs border {{ $summary['missing_count'] > 0 ? 'border-amber-300 bg-amber-50/30' : 'border-zinc-200' }}">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Belum Lapor</p>
                    <span class="w-9 h-9 rounded-xl {{ $summary['missing_count'] > 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }} flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-black {{ $summary['missing_count'] > 0 ? 'text-amber-700' : 'text-emerald-600' }}">
                    {{ $summary['missing_count'] }}
                </p>
                @if ($summary['missing_count'] > 0)
                    <button
                        type="button"
                        @click="showMissing = !showMissing"
                        class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-amber-800 hover:underline"
                    >
                        <span x-text="showMissing ? 'Sembunyikan nama' : 'Lihat daftar nama'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform" :class="showMissing ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @else
                    <p class="mt-1 text-xs text-emerald-700 font-medium">Seluruh tim sudah lapor</p>
                @endif
            </div>

            {{-- 3. Menunggu Pemeriksaan --}}
            <div class="rounded-2xl bg-white p-5 shadow-2xs border border-zinc-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Belum Diperiksa</p>
                    <span class="w-9 h-9 rounded-xl bg-zinc-100 text-zinc-700 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-black text-zinc-900">{{ $summary['unreviewed_count'] }}</p>
                <p class="mt-1 text-xs text-zinc-500">Menunggu tanda baca Admin</p>
            </div>

            {{-- 4. Total Bulan Ini --}}
            <div class="rounded-2xl bg-white p-5 shadow-2xs border border-zinc-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Total Bulan Ini</p>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-black text-zinc-900">{{ $summary['monthly_total'] }}</p>
                <p class="mt-1 text-xs text-zinc-500">Periode {{ now()->translatedFormat('F Y') }}</p>
            </div>
        </div>

        {{-- Panel Daftar Karyawan Belum Lapor Hari Ini --}}
        @if ($summary['missing_count'] > 0)
            <div
                x-cloak
                x-show="showMissing"
                x-transition
                class="rounded-2xl border border-amber-200 bg-amber-50/70 px-4 py-3.5"
            >
                <p class="text-xs font-bold text-amber-900 mb-2">
                    Karyawan yang belum mengirim laporan hari ini ({{ today()->translatedFormat('d M Y') }}):
                </p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($summary['missing_users'] as $missingUser)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-xs font-semibold text-zinc-800 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            {{ $missingUser->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        {{-- 1. Status Hari Ini --}}
        <div class="rounded-2xl bg-zinc-900 text-white p-5 shadow-sm border border-zinc-800 flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Status Hari Ini</p>
                @if ($summary['has_reported_today'])
                    <p class="mt-2 text-xl font-black text-emerald-400 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        Sudah Lapor
                    </p>
                    <p class="mt-1 text-xs text-zinc-400">Terima kasih, laporan tercatat.</p>
                @else
                    <p class="mt-2 text-xl font-black text-amber-400 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                        Belum Lapor
                    </p>
                    <button
                        type="button"
                        @click="$dispatch('open-create-report', { date: '{{ today()->toDateString() }}' })"
                        class="mt-1.5 text-xs font-semibold text-white underline hover:text-amber-300"
                    >
                        Isi laporan sekarang &rarr;
                    </button>
                @endif
            </div>
            <span class="w-11 h-11 rounded-xl bg-zinc-800 text-amber-400 flex items-center justify-center border border-zinc-700 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>

        {{-- 2. Total Laporan Bulan Ini --}}
        <div class="rounded-2xl bg-white p-5 shadow-2xs border border-zinc-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Laporan Saya Bulan Ini</p>
            <p class="mt-2 text-3xl font-black text-zinc-900">{{ $summary['monthly_total'] }}</p>
            <p class="mt-1 text-xs text-zinc-500">Periode {{ now()->translatedFormat('F Y') }}</p>
        </div>

        {{-- 3. Sudah Diperiksa Admin --}}
        <div class="rounded-2xl bg-white p-5 shadow-2xs border border-zinc-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Diperiksa Admin</p>
            <p class="mt-2 text-3xl font-black text-emerald-600">{{ $summary['reviewed_total'] }}</p>
            <p class="mt-1 text-xs text-zinc-500">Dari laporan bulan ini</p>
        </div>
    </div>
@endif