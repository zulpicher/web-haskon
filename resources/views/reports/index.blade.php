{{-- ========================================================= --}}
{{-- HALAMAN LAPORAN BUKU KAS --}}
{{-- ========================================================= --}}

<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Laporan Buku Kas
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Buat dan unduh rekap aktivitas keuangan berdasarkan periode.
                </p>
            </div>

            <a
                href="{{ route('buku-kas.dashboard') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-50 hover:border-blue-300 hover:text-blue-700 shadow-2xs transition"
            >
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Buku Kas
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- ================================================= --}}
            {{-- FORM PARAMETER LAPORAN --}}
            {{-- ================================================= --}}
            <div class="haskon-card overflow-hidden">
                <div class="border-b border-slate-200/80 bg-white px-6 py-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">
                            Parameter Laporan
                        </h3>
                        <p class="text-xs text-slate-500">
                            Tentukan jenis dan periode laporan yang ingin ditampilkan.
                        </p>
                    </div>
                </div>

                <form
                    method="GET"
                    action="{{ route('buku-kas.reports.generate') }}"
                    class="p-6"
                    x-data="{
                        reportType: '{{ request('report_type', 'monthly') }}'
                    }"
                >
                    <div class="space-y-6">
                        {{-- JENIS LAPORAN --}}
                        <div>
                            <label class="mb-2.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                Jenis Laporan
                            </label>

                            <div class="flex flex-col gap-3 sm:flex-row sm:gap-4">
                                {{-- Bulanan --}}
                                <label
                                    class="inline-flex cursor-pointer items-center rounded-xl border px-4 py-3 transition"
                                    :class="reportType === 'monthly'
                                        ? 'border-blue-500 bg-blue-50/60 text-blue-800 ring-1 ring-blue-500/20'
                                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                                >
                                    <input
                                        type="radio"
                                        name="report_type"
                                        value="monthly"
                                        x-model="reportType"
                                        class="border-slate-300 text-blue-600 focus:ring-blue-500"
                                    >
                                    <span class="ml-3 text-sm font-semibold">
                                        Laporan Bulanan
                                    </span>
                                </label>

                                {{-- Custom --}}
                                <label
                                    class="inline-flex cursor-pointer items-center rounded-xl border px-4 py-3 transition"
                                    :class="reportType === 'custom'
                                        ? 'border-blue-500 bg-blue-50/60 text-blue-800 ring-1 ring-blue-500/20'
                                        : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                                >
                                    <input
                                        type="radio"
                                        name="report_type"
                                        value="custom"
                                        x-model="reportType"
                                        class="border-slate-300 text-blue-600 focus:ring-blue-500"
                                    >
                                    <span class="ml-3 text-sm font-semibold">
                                        Periode Custom
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- LAPORAN BULANAN --}}
                        <div x-show="reportType === 'monthly'" x-transition>
                            <label for="month" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                Bulan
                            </label>
                            <input
                                type="month"
                                id="month"
                                name="month"
                                value="{{ request('month', now()->format('Y-m')) }}"
                                :disabled="reportType !== 'monthly'"
                                class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 sm:max-w-sm"
                            >
                        </div>

                        {{-- PERIODE CUSTOM --}}
                        <div
                            x-show="reportType === 'custom'"
                            x-transition
                            class="grid grid-cols-1 gap-4 md:grid-cols-2"
                        >
                            <div>
                                <label for="start_date" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                    Tanggal Mulai
                                </label>
                                <input
                                    type="date"
                                    id="start_date"
                                    name="start_date"
                                    value="{{ request('start_date') }}"
                                    :disabled="reportType !== 'custom'"
                                    class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >
                            </div>

                            <div>
                                <label for="end_date" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                    Tanggal Akhir
                                </label>
                                <input
                                    type="date"
                                    id="end_date"
                                    name="end_date"
                                    value="{{ request('end_date') }}"
                                    :disabled="reportType !== 'custom'"
                                    class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >
                            </div>
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
                            >
                                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z" />
                                </svg>
                                Tampilkan Laporan
                            </button>

                            <a
                                href="{{ route('buku-kas.dashboard') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/25"
                            >
                                Kembali ke Buku Kas
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ========================================================= --}}
            {{-- HASIL LAPORAN --}}
            {{-- ========================================================= --}}
            @isset($report)
                <div class="haskon-card overflow-hidden">
                    {{-- REPORT HEADER --}}
                    <div class="border-b border-slate-200/80 bg-white px-6 py-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">
                                    Hasil Laporan
                                </h3>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Ringkasan dan rincian mutasi transaksi pada periode terpilih.
                                </p>
                            </div>

                            <div class="inline-flex items-center rounded-full bg-blue-50 border border-blue-200/80 px-3.5 py-1.5 text-xs font-semibold text-blue-700">
                                <svg class="w-3.5 h-3.5 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $report['start_date']->format('d/m/Y') }}
                                <span class="mx-2 text-blue-400">&mdash;</span>
                                {{ $report['end_date']->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    {{-- NEGATIVE BALANCE WARNING --}}
                    @if ($report['is_negative'])
                        <div class="mx-6 mt-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-rose-800">
                            <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 3h15.58a2 2 0 001.74-3l-7.82-14a2 2 0 00-3.42 0z" />
                            </svg>
                            <div>
                                <p class="text-sm font-bold text-rose-900">
                                    Saldo akhir periode negatif
                                </p>
                                <p class="mt-0.5 text-xs text-rose-700">
                                    Periksa kembali aktivitas pemasukan dan pengeluaran pada periode ini.
                                </p>
                            </div>
                        </div>
                    @endif

                    {{-- SUMMARY 4 KARTU --}}
                    <div class="grid grid-cols-1 gap-4 px-6 py-6 md:grid-cols-2 xl:grid-cols-4">
                        {{-- Saldo Awal --}}
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/80 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Saldo Awal
                            </p>
                            <p class="mt-2 text-xl font-black text-slate-900">
                                Rp{{ number_format($report['opening_balance'], 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Kas Masuk --}}
                        <div class="rounded-xl border border-emerald-200/70 bg-emerald-50/40 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">
                                Kas Masuk
                            </p>
                            <p class="mt-2 text-xl font-black text-emerald-600">
                                Rp{{ number_format($report['total_income'], 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Kas Keluar --}}
                        <div class="rounded-xl border border-rose-200/70 bg-rose-50/40 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-rose-700">
                                Kas Keluar
                            </p>
                            <p class="mt-2 text-xl font-black text-rose-600">
                                Rp{{ number_format($report['total_expense'], 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Saldo Akhir (Signature Gradient) --}}
                        <div class="relative overflow-hidden rounded-xl p-4 text-white {{ $report['is_negative'] ? 'bg-gradient-to-br from-rose-600 to-red-700 shadow-md shadow-rose-600/20' : 'haskon-card-hero' }}">
                            <div class="absolute -right-6 -top-6 w-20 h-20 bg-white/15 rounded-full blur-xl pointer-events-none"></div>
                            <p class="text-xs font-semibold uppercase tracking-wider {{ $report['is_negative'] ? 'text-rose-100' : 'text-blue-100' }}">
                                Saldo Akhir
                            </p>
                            <p class="mt-2 text-xl font-black text-white">
                                Rp{{ number_format($report['closing_balance'], 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- DETAIL TRANSAKSI --}}
                    <div class="px-6 pb-6">
                        <div class="overflow-hidden rounded-xl border border-slate-200/90">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-200/80">
                                    <thead class="bg-slate-50/90">
                                        <tr>
                                            <th class="whitespace-nowrap px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                Tanggal
                                            </th>
                                            <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                Keterangan
                                            </th>
                                            <th class="whitespace-nowrap px-4 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                Kas Masuk
                                            </th>
                                            <th class="whitespace-nowrap px-4 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                Kas Keluar
                                            </th>
                                            <th class="whitespace-nowrap px-4 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                                Saldo
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-slate-100 bg-white">
                                        @forelse ($report['rows'] as $row)
                                            <tr class="transition hover:bg-blue-50/30">
                                                <td class="whitespace-nowrap px-4 py-3 text-xs font-medium text-slate-500">
                                                    {{ $row['date']->format('d/m/Y') }}
                                                </td>
                                                <td class="px-4 py-3 text-sm font-medium text-slate-900">
                                                    {{ $row['description'] }}
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-semibold text-emerald-600">
                                                    @if ($row['income'] !== null)
                                                        Rp{{ number_format($row['income'], 0, ',', '.') }}
                                                    @else
                                                        <span class="text-slate-300">-</span>
                                                    @endif
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-semibold text-rose-600">
                                                    @if ($row['expense'] !== null)
                                                        Rp{{ number_format($row['expense'], 0, ',', '.') }}
                                                    @else
                                                        <span class="text-slate-300">-</span>
                                                    @endif
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-bold text-slate-900">
                                                    Rp{{ number_format($row['balance'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">
                                                    Tidak ada transaksi pada periode ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- EXPORT --}}
                    <div class="flex flex-wrap items-center gap-3 border-t border-slate-200/80 bg-slate-50/40 px-6 py-4">
                        <span class="mr-1 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Export laporan:
                        </span>

                        <a
                            href="{{ route('buku-kas.reports.pdf', request()->query()) }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200/90 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-rose-300 hover:bg-rose-50/50 hover:text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500/20"
                        >
                            <svg class="mr-2 h-4 w-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 18h10M7 14h10M9 10h6M5 4h10l4 4v12H5V4z" />
                            </svg>
                            Export PDF
                        </a>

                        <a
                            href="{{ route('buku-kas.reports.excel', request()->query()) }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200/90 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-emerald-300 hover:bg-emerald-50/50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        >
                            <svg class="mr-2 h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v16H4zM8 8l3 3m0 0l3-3m-3 3v6" />
                            </svg>
                            Export Excel
                        </a>
                    </div>
                </div>
            @endisset

        </div>
    </div>

</x-app-layout>
