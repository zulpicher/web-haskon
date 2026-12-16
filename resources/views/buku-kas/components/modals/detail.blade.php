{{-- ========================================================= --}}
{{-- MODAL DETAIL TRANSAKSI --}}
{{-- ========================================================= --}}

<div
    x-cloak
    x-show="modal === 'detail'"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
>
    {{-- Overlay --}}
    <div
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"
        @click="closeModal()"
    ></div>

    {{-- Modal --}}
    <div
        x-show="modal === 'detail'"
        x-transition
        class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Detail Transaksi
                </h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    Informasi lengkap transaksi kas.
                </p>
            </div>

            <button
                type="button"
                @click="closeModal()"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-200/60 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/25 cursor-pointer"
                aria-label="Tutup modal"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Content --}}
        <div class="p-6">
            <div class="space-y-5">
                <div class="flex items-center justify-between gap-4 rounded-xl bg-slate-50/80 border border-slate-200/80 p-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Tanggal Transaksi
                        </p>
                        <p class="mt-1 text-sm font-bold text-slate-900" x-text="detail.dateFormatted"></p>
                    </div>

                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold"
                        :class="detail.type === 'income'
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : 'bg-rose-50 text-rose-700 border-rose-200'"
                        x-text="detail.typeLabel"
                    ></span>
                </div>

                {{-- Jumlah --}}
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        Nominal Transaksi
                    </p>
                    <p
                        class="mt-1 text-2xl font-black"
                        :class="detail.type === 'income' ? 'text-emerald-600' : 'text-rose-600'"
                    >
                        <span x-text="detail.type === 'income' ? '+' : '-'"></span>
                        <span x-text="detail.amountFormatted"></span>
                    </p>
                </div>

                {{-- Keterangan --}}
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        Keterangan
                    </p>
                    <p
                        class="mt-1.5 whitespace-pre-line rounded-xl border border-slate-200/70 bg-white p-3.5 text-sm leading-relaxed text-slate-800"
                        x-text="detail.description"
                    ></p>
                </div>

                {{-- Timestamp --}}
                <div class="border-t border-slate-100 pt-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-[11px] font-medium text-slate-400">Dibuat pada</p>
                            <p class="mt-0.5 text-xs font-semibold text-slate-700" x-text="detail.created"></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-medium text-slate-400">Terakhir diperbarui</p>
                            <p class="mt-0.5 text-xs font-semibold text-slate-700" x-text="detail.updated"></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="mt-6 flex justify-end border-t border-slate-100 pt-5">
                <button
                    type="button"
                    @click="closeModal()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/25 cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
