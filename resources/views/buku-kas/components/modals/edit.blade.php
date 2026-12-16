{{-- ========================================================= --}}
{{-- MODAL EDIT TRANSAKSI --}}
{{-- ========================================================= --}}

<div
    x-cloak
    x-show="modal === 'edit'"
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
        x-show="modal === 'edit'"
        x-transition
        class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Edit Transaksi
                </h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    Perbarui informasi transaksi pada buku kas.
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

        {{-- Form --}}
        <form
            method="POST"
            :action="editAction"
            class="p-6"
        >
            @csrf
            @method('PUT')

            <div class="space-y-4">
                {{-- Tanggal --}}
                <div>
                    <label for="edit_transaction_date" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Tanggal
                    </label>
                    <input
                        type="date"
                        name="transaction_date"
                        id="edit_transaction_date"
                        x-model="editDate"
                        required
                        class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                {{-- Jenis --}}
                <div>
                    <label for="edit_type" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Jenis Transaksi
                    </label>
                    <select
                        name="type"
                        id="edit_type"
                        x-model="editType"
                        required
                        class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                </div>

                {{-- Keterangan --}}
                <div>
                    <label for="edit_description" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Keterangan
                    </label>
                    <textarea
                        name="description"
                        id="edit_description"
                        rows="3"
                        x-model="editDescription"
                        required
                        class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    ></textarea>
                </div>

                {{-- Jumlah --}}
                <div>
                    <label for="edit_amount" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Jumlah
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-semibold text-slate-400">
                            Rp
                        </span>
                        <input
                            type="number"
                            name="amount"
                            id="edit_amount"
                            min="1"
                            step="0.01"
                            x-model="editAmount"
                            required
                            class="w-full rounded-xl border-slate-300 bg-white pl-10 text-sm text-slate-900 shadow-2xs placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                        >
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="mt-6 flex justify-end gap-2.5 border-t border-slate-100 pt-5">
                <button
                    type="button"
                    @click="closeModal()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/25 cursor-pointer"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
