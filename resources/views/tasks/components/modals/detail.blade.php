{{-- resources/views/tasks/components/modals/detail.blade.php --}}
<div x-cloak x-show="modal === 'detail'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-zinc-900/50" @click="closeModal()"></div>

    <div x-show="modal === 'detail'" x-transition class="relative w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">
        {{-- Header Modal --}}
        <div class="flex items-center justify-between border-b border-zinc-200 px-6 py-4">
            <div>
                <h3 class="text-lg font-bold text-zinc-900">Detail Task</h3>
                <p class="mt-0.5 text-xs font-medium text-zinc-500">Informasi lengkap penugasan dan ruang diskusi.</p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-6 space-y-5 overflow-y-auto max-h-[75vh]">
            {{-- Judul + Badge Status & Prioritas --}}
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    {{-- Badge Status --}}
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold border"
                        :class="{
                            'bg-zinc-100 text-zinc-700 border-zinc-200': task?.status === 'todo',
                            'bg-amber-50 text-amber-700 border-amber-200': task?.status === 'in_progress',
                            'bg-emerald-50 text-emerald-700 border-emerald-200': task?.status === 'completed',
                            'bg-red-50 text-red-700 border-red-200': task?.status === 'cancelled'
                        }"
                        x-text="({ todo: 'To Do', in_progress: 'In Progress', completed: 'Completed', cancelled: 'Cancelled' })[task?.status] || '-'"
                    ></span>

                    {{-- Badge Prioritas --}}
                    <span
                        class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider border"
                        :class="{
                            'text-rose-700 bg-rose-100 border-rose-200': task?.priority === 'urgent',
                            'text-orange-700 bg-orange-100 border-orange-200': task?.priority === 'high',
                            'text-amber-700 bg-amber-100 border-amber-200': task?.priority === 'medium',
                            'text-emerald-700 bg-emerald-100 border-emerald-200': task?.priority === 'low'
                        }"
                        x-text="task?.priority || '-'"
                    ></span>
                </div>

                <h4 class="text-xl font-bold text-zinc-900" x-text="task?.title"></h4>
            </div>

            {{-- Deskripsi --}}
            <div class="rounded-xl bg-zinc-50 border border-zinc-200/80 p-4">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Deskripsi Pekerjaan</span>
                <p class="text-sm text-zinc-700 mt-1.5 whitespace-pre-line leading-relaxed" x-text="task?.description || 'Tidak ada deskripsi tambahan.'"></p>
            </div>

            {{-- Grid Metadata Lengkap --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                {{-- Pengirim / Pembuat Task --}}
                <div class="rounded-xl border border-zinc-200 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Dibuat Oleh (Pengirim)</span>
                    <div class="mt-1.5 flex items-center gap-2">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-zinc-900 text-amber-400 text-xs font-bold" x-text="task?.creator?.name ? task.creator.name.charAt(0).toUpperCase() : '?'"></span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-zinc-900 truncate" x-text="task?.creator?.name || '-'"></p>
                            <p class="text-[11px] text-zinc-500" x-text="task?.created_at ? 'Dibuat ' + new Date(task.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : ''"></p>
                        </div>
                    </div>
                </div>

                {{-- Group / Divisi Tujuan --}}
                <div class="rounded-xl border border-zinc-200 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Group / Divisi</span>
                    <p class="text-sm font-semibold text-zinc-900 mt-2 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-zinc-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span x-text="task?.group?.name || '-'"></span>
                    </p>
                </div>

                {{-- Deadline --}}
                <div class="rounded-xl border border-zinc-200 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Deadline</span>
                    <template x-if="task?.due_date">
                        <div class="mt-1.5 flex flex-wrap items-center gap-2">
                            <span
                                class="text-sm font-semibold"
                                :class="(new Date(task.due_date).setHours(0,0,0,0) < new Date().setHours(0,0,0,0) && !['completed', 'cancelled'].includes(task?.status)) ? 'text-red-600' : 'text-zinc-900'"
                                x-text="new Date(task.due_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })"
                            ></span>
                            <template x-if="new Date(task.due_date).setHours(0,0,0,0) < new Date().setHours(0,0,0,0) && !['completed', 'cancelled'].includes(task?.status)">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-red-100 text-[11px] font-semibold text-red-600">
                                    Overdue
                                </span>
                            </template>
                        </div>
                    </template>
                    <template x-if="!task?.due_date">
                        <p class="text-sm text-zinc-400 mt-1.5">Tidak ada deadline</p>
                    </template>
                </div>

                {{-- Waktu Selesai --}}
                <div class="rounded-xl border border-zinc-200 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Waktu Selesai</span>
                    <template x-if="task?.status === 'completed' && task?.completed_at">
                        <p class="text-sm font-semibold text-emerald-700 mt-1.5" x-text="new Date(task.completed_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></p>
                    </template>
                    <template x-if="task?.status !== 'completed' || !task?.completed_at">
                        <p class="text-sm text-zinc-400 mt-1.5">Belum selesai</p>
                    </template>
                </div>
            </div>

            {{-- Anggota Ditugaskan --}}
            <div class="pt-3 border-t border-zinc-100">
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Anggota Ditugaskan (Penerima)</span>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    <template x-if="task?.assignees && task.assignees.length > 0">
                        <template x-for="assignee in task.assignees" :key="assignee.id">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-zinc-100 border border-zinc-200 px-3 py-1 text-xs font-semibold text-zinc-800">
                                <span class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-zinc-900 text-[10px] font-bold text-amber-400" x-text="assignee.name.charAt(0).toUpperCase()"></span>
                                <span x-text="assignee.name"></span>
                            </span>
                        </template>
                    </template>
                    <template x-if="!task?.assignees || task.assignees.length === 0">
                        <p class="text-sm text-zinc-500">Belum ada penugasan.</p>
                    </template>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- BAGIAN DISKUSI & KOMENTAR --}}
            {{-- ========================================== --}}
            <div class="pt-5 border-t border-zinc-200">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-sm font-bold text-zinc-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Diskusi & Komentar
                    </h4>
                    <span class="text-xs font-medium text-zinc-500" x-text="(task?.comments?.length || 0) + ' komentar'"></span>
                </div>

                {{-- Daftar Komentar --}}
                <div class="space-y-3 mb-5 max-h-56 overflow-y-auto pr-1">
                    <template x-if="task?.comments && task.comments.length > 0">
                        <template x-for="comment in task.comments" :key="comment.id">
                            <div class="bg-zinc-50 rounded-xl p-3.5 border border-zinc-200/70 relative group">
                                <div class="flex justify-between items-start mb-1.5">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-zinc-900" x-text="comment.user?.name || 'Pengguna'"></span>
                                        <span class="text-[10px] font-medium text-zinc-400" x-text="new Date(comment.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></span>
                                    </div>

                                    {{-- Tombol Hapus (selalu tampak di layar sentuh HP, hover di desktop) --}}
                                    <template x-if="comment.user_id === {{ auth()->id() }} || {{ auth()->user()->isAdmin() ? 'true' : 'false' }}">
                                        <form method="POST" :action="`/tasks/comments/${comment.id}`" onsubmit="return confirm('Yakin ingin menghapus komentar ini? Data yang dihapus tidak dapat dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-zinc-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors sm:opacity-0 sm:group-hover:opacity-100" title="Hapus Komentar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </template>
                                </div>

                                <p class="text-sm text-zinc-700 whitespace-pre-line" x-text="comment.comment"></p>

                                {{-- Lampiran Terproteksi --}}
                                <template x-if="comment.attachment_path">
                                    <div class="mt-3 flex flex-col gap-2">
                                        {{-- Preview Gambar lewat Route Terotorisasi --}}
                                        <template x-if="comment.attachment_mime && comment.attachment_mime.startsWith('image/')">
                                            <div class="rounded-lg border border-zinc-200 overflow-hidden bg-zinc-100 max-w-xs shadow-xs">
                                                <img
                                                    :src="`/tasks/comments/${comment.id}/attachment?inline=1`"
                                                    :alt="comment.attachment_name || 'Lampiran Gambar'"
                                                    class="w-full h-auto object-cover max-h-48 hover:opacity-90 transition-opacity cursor-pointer"
                                                    onclick="window.open(this.src, '_blank')"
                                                >
                                            </div>
                                        </template>

                                        {{-- Tombol Unduh File --}}
                                        <a :href="`/tasks/comments/${comment.id}/attachment`" class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700 hover:text-amber-800 bg-amber-50 px-2.5 py-1.5 rounded-md border border-amber-200 w-fit transition-colors">
                                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            <span class="truncate max-w-[16rem]" x-text="comment.attachment_name"></span>
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </template>

                    <template x-if="!task?.comments || task.comments.length === 0">
                        <div class="text-center py-5 bg-zinc-50/50 rounded-xl border border-dashed border-zinc-200">
                            <p class="text-xs text-zinc-500 font-medium">Belum ada diskusi pada task ini.</p>
                        </div>
                    </template>
                </div>

                {{-- Form Tambah Komentar --}}
                <form method="POST" :action="`/tasks/${task?.id}/comments`" enctype="multipart/form-data">
                    @csrf
                    <textarea name="comment" rows="2" required class="w-full rounded-xl border-zinc-300 focus:border-amber-400 focus:ring-amber-400 text-sm shadow-xs" placeholder="Tulis balasan atau progres pekerjaan..."></textarea>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <input type="file" name="attachment" class="text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-700 hover:file:bg-zinc-200 cursor-pointer">

                        <button type="submit" class="bg-zinc-900 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-zinc-800 focus:ring-2 focus:ring-amber-400 transition shadow-xs">
                            Kirim Komentar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="border-t border-zinc-200 px-6 py-4 bg-zinc-50 text-right">
            <button type="button" @click="closeModal()" class="rounded-lg border border-zinc-300 bg-white px-5 py-2 font-semibold text-sm text-zinc-700 hover:bg-zinc-100 shadow-xs">
                Tutup Panel
            </button>
        </div>
    </div>
</div>