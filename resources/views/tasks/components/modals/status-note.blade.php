{{-- resources/views/tasks/components/modals/status-note.blade.php --}}
<div x-cloak x-show="modal === 'status_note'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-zinc-900/50" @click="closeModal()"></div>

    <div x-show="modal === 'status_note'" x-transition class="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-zinc-200 px-6 py-4">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-xl flex-shrink-0"
                    :class="pendingStatus === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                >
                    <template x-if="pendingStatus === 'completed'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </template>
                    <template x-if="pendingStatus === 'cancelled'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </template>
                </div>
                <div>
                    <h3 class="text-base font-bold text-zinc-900" x-text="pendingStatus === 'completed' ? 'Selesaikan Task Ini?' : 'Batalkan Task Ini?'"></h3>
                    <p class="text-xs text-zinc-500 truncate max-w-[18rem]" x-text="task?.title"></p>
                </div>
            </div>

            <button type="button" @click="closeModal()" class="text-zinc-400 hover:text-zinc-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" :action="statusAction" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <input type="hidden" name="status" :value="pendingStatus">

            {{-- Input Catatan --}}
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1.5">
                    <span x-text="pendingStatus === 'completed' ? 'Catatan Penyelesaian (Opsional)' : 'Alasan Pembatalan'"></span>
                </label>
                <textarea
                    name="completion_note"
                    x-model="statusNote"
                    rows="3"
                    :required="pendingStatus === 'cancelled'"
                    :placeholder="pendingStatus === 'completed'
                        ? 'Contoh: Pengecekan lapangan selesai, instalasi jaringan sudah berjalan normal...'
                        : 'Tuliskan alasan pembatalan task ini...'"
                    class="w-full rounded-xl border-zinc-300 focus:border-amber-400 focus:ring-amber-400 text-sm"
                ></textarea>
            </div>

            {{-- Input Upload Bukti / Dokumentasi (Muncul saat pilih Completed) --}}
            <div x-show="pendingStatus === 'completed'" class="rounded-xl bg-zinc-50 border border-zinc-200/90 p-3.5">
                <label for="status-note-attachment" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">
                    Lampiran Bukti / Dokumentasi (Opsional)
                </label>

                <input
                    id="status-note-attachment"
                    type="file"
                    name="attachment"
                    accept="image/jpeg,image/png,image/webp,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip"
                    :disabled="pendingStatus !== 'completed'"
                    class="w-full text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-amber-400 hover:file:bg-zinc-800 cursor-pointer"
                >
                <p class="mt-1.5 text-[11px] text-zinc-500">
                    Maks. 10 MB (JPG, PNG, WEBP, PDF, DOC, XLS, ZIP). File otomatis tersimpan ke ruang <strong>Diskusi & Dokumentasi</strong>.
                </p>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-zinc-100">
                <button
                    type="button"
                    @click="closeModal()"
                    class="rounded-lg border border-zinc-300 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="rounded-lg px-4 py-2 text-sm font-semibold text-white transition shadow-xs"
                    :class="pendingStatus === 'completed'
                        ? 'bg-emerald-600 hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500'
                        : 'bg-rose-600 hover:bg-rose-700 focus:ring-2 focus:ring-rose-500'"
                    x-text="pendingStatus === 'completed' ? 'Simpan & Selesaikan' : 'Batalkan Task'"
                ></button>
            </div>
        </form>
    </div>
</div>