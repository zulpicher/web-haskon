<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                    Cash Book
                </h2>
                <p class="text-sm font-medium text-slate-500 mt-0.5">
                    Track cash flow, daily transactions, and current balance.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                {{-- Add Transaction --}}
                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-add-modal'))"
                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-blue-600 rounded-xl font-semibold text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition shadow-xs shadow-blue-600/20 gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Transaction
                </button>

                {{-- Reports --}}
                <a
                    href="{{ route('buku-kas.reports.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2 bg-white border border-slate-200/90 rounded-xl font-semibold text-sm text-slate-700 hover:bg-slate-50 hover:border-blue-300 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition shadow-2xs gap-2"
                >
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m3 6V7m3 10v-4m4 4H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2z"/>
                    </svg>
                    Reports
                </a>

                {{-- History --}}
                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-history-modal'))"
                    class="inline-flex items-center justify-center px-4 py-2 bg-white border border-slate-200/90 rounded-xl font-semibold text-sm text-slate-700 hover:bg-slate-50 hover:border-blue-300 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition shadow-2xs gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    History
                </button>
            </div>
        </div>
    </x-slot>

    {{-- ========================================================= --}}
    {{-- ALPINE APP --}}
    {{-- ========================================================= --}}
    <div
        x-data="bukuKas()"
        data-transaction-url="{{ url('/buku-kas/transactions') }}"
        @open-add-modal.window="openAdd()"
        @open-history-modal.window="openHistory()"
        @keydown.escape.window="closeModal()"
    >
        <div class="py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- FLASH SUCCESS --}}
                @if (session('success'))
                    <div class="mb-6 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- NEGATIVE BALANCE WARNING --}}
                @if ($isNegative)
                    <div class="mb-6 flex items-start gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl shadow-2xs">
                        <div class="p-1.5 rounded-lg bg-rose-100 text-rose-700 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 3h15.58a2 2 0 001.74-3l-7.82-14a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-rose-900">Negative Balance Alert</p>
                            <p class="text-xs text-rose-700 mt-0.5">Current cash balance is below zero.</p>
                        </div>
                    </div>
                @endif

                {{-- MAIN COMPONENTS --}}
                @include('buku-kas.components.summary')

                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2">
                        @include('buku-kas.components.recent-transactions')
                    </div>
                    <div>
                        @include('buku-kas.components.financial-activity')
                    </div>
                </div>

            </div>
        </div>

        {{-- MODALS --}}
        @include('buku-kas.components.modals.add')
        @include('buku-kas.components.modals.edit')
        @include('buku-kas.components.modals.detail')
        @include('buku-kas.components.modals.history')
        @include('buku-kas.components.modals.delete')

    </div>

</x-app-layout>
