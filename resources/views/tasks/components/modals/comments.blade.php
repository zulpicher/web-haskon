{{-- resources/views/tasks/components/modals/comments.blade.php --}}
<div x-cloak x-show="modal === 'comments'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

    <div x-show="modal === 'comments'" x-transition class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl flex flex-col max-h-[85vh]">
        {{-- Header Modal Diskusi & Dokumentasi (Soft Blue-Indigo Surface) --}}
        <div class="flex items-start justify-between gap-3 border-b border-slate-200/80 px-5 sm:px-6 py-4 haskon-gradient-soft">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-blue-600 text-white shadow-2xs flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </span>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 truncate">Diskusi & Dokumentasi</h3>
                </div>
                <p class="mt-1 text-xs text-slate-600 truncate">
                    Task: <span class="font-semibold text-blue-700" x-text="task?.title"></span>
                </p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-8 w-8 items-center justify-center rounded-xl text-slate-500 hover:bg-white/80 hover:text-slate-800 transition flex-shrink-0 cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Area Timeline Diskusi & Log Aktivitas --}}
        <div id="task-comments-scroll" class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-3.5 bg-slate-50/60">
            <template x-if="task?.comments && task.comments.length > 0">
                <template x-for="comment in task.comments" :key="comment.id">
                    <div>
                        {{-- TIPE 1: LOG AKTIVITAS OTOMATIS (TaskObserver / is_system = true) --}}
                        <template x-if="comment.is_system">
                            <div class="flex items-start gap-2.5 rounded-xl bg-slate-100/90 border border-slate-200/80 px-3.5 py-2.5 text-xs text-slate-600">
                                <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 text-blue-600 flex-shrink-0">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-slate-700 leading-relaxed whitespace-pre-line" x-text="comment.comment"></p>
                                    <span class="block mt-0.5 text-[10px] text-slate-400" x-text="new Date(comment.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></span>
                                </div>
                            </div>
                        </template>

                        {{-- TIPE 2: KOMENTAR & DOKUMENTASI PENGGUNA --}}
                        <template x-if="!comment.is_system">
                            <div
                                class="rounded-xl p-3.5 border shadow-2xs relative group bg-white"
                                :class="comment.user_id === {{ auth()->id() }} ? 'border-blue-200 ring-1 ring-blue-500/15' : 'border-slate-200/90'"
                            >
                                <div class="flex justify-between items-start gap-2 mb-1.5">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full haskon-avatar-blue text-[11px] font-bold flex-shrink-0" x-text="(comment.user?.name || 'U').charAt(0).toUpperCase()"></span>
                                        <div class="min-w-0">
                                            <span class="text-xs font-bold text-slate-900 truncate block" x-text="comment.user?.name || 'Pengguna'"></span>
                                            <span class="text-[10px] font-medium text-slate-400" x-text="new Date(comment.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></span>
                                        </div>
                                    </div>

                                    {{-- Tombol Hapus Komentar --}}
                                    <template x-if="comment.user_id === {{ auth()->id() }} || {{ auth()->user()->isAdmin() ? 'true' : 'false' }}">
                                        <form method="POST" :action="`/tasks/comments/${comment.id}`" onsubmit="return confirm('Yakin ingin menghapus catatan/dokumentasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors sm:opacity-0 sm:group-hover:opacity-100 cursor-pointer" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </template>
                                </div>

                                <p class="text-sm text-slate-800 whitespace-pre-line leading-relaxed" x-text="comment.comment"></p>

                                {{-- Lampiran Dokumentasi / Dokumen Kerja --}}
                                <template x-if="comment.attachment_path">
                                    <div class="mt-3 flex flex-col gap-2">
                                        <template x-if="comment.attachment_mime && comment.attachment_mime.startsWith('image/')">
                                            <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-100 max-w-xs shadow-2xs">
                                                <img
                                                    :src="`/tasks/comments/${comment.id}/attachment?inline=1`"
                                                    :alt="comment.attachment_name || 'Dokumentasi Gambar'"
                                                    class="w-full h-auto object-cover max-h-52 hover:opacity-90 transition-opacity cursor-pointer"
                                                    onclick="window.open(this.src, '_blank')"
                                                >
                                            </div>
                                        </template>

                                        <a :href="`/tasks/comments/${comment.id}/attachment`" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:text-blue-800 bg-blue-50 hover:bg-blue-100/80 px-3 py-1.5 rounded-lg border border-blue-200/90 w-fit transition-colors">
                                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            <span class="truncate max-w-[16rem]" x-text="comment.attachment_name"></span>
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </template>

            <template x-if="!task?.comments || task.comments.length === 0">
                <div class="text-center py-10 bg-white rounded-xl border border-dashed border-slate-300">
                    <svg class="w-8 h-8 mx-auto text-blue-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <p class="text-sm font-semibold text-slate-700">Belum ada diskusi atau dokumentasi</p>
                    <p class="text-xs text-slate-500 mt-0.5">Kirim catatan koordinasi atau lampirkan foto/dokumen pekerjaan di bawah ini.</p>
                </div>
            </template>
        </div>

        {{-- Form Kirim Diskusi & Dokumentasi --}}
        <div class="border-t border-slate-200/80 bg-white p-4 sm:px-6">
            <form method="POST" :action="`/tasks/${task?.id}/comments`" enctype="multipart/form-data">
                @csrf
                <textarea
                    name="comment"
                    rows="2"
                    required
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 text-sm text-slate-900 placeholder:text-slate-400 shadow-2xs"
                    placeholder="Tulis catatan koordinasi, progres lapangan, atau keterangan dokumentasi..."
                ></textarea>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                    <input
                        type="file"
                        name="attachment"
                        accept="image/jpeg,image/png,image/webp,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip"
                        class="text-xs text-slate-500 max-w-[14rem] sm:max-w-xs file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-blue-200/80 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                    >

                    <div class="flex items-center gap-2 ml-auto">
                        <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                            Tutup
                        </button>
                        <button type="submit" class="inline-flex items-center gap-1.5 bg-blue-600 text-white text-xs font-semibold px-4 py-2 rounded-xl hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition shadow-xs shadow-blue-600/20 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Kirim
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
