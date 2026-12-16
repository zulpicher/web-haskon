{{-- resources/views/tasks/components/modals/detail.blade.php --}}
<div x-cloak x-show="modal === 'detail'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

    <div x-show="modal === 'detail'" x-transition class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        {{-- Header Modal --}}
        <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Rincian Pekerjaan</h3>
                <p class="mt-0.5 text-xs font-medium text-slate-500">Spesifikasi lengkap, tenggat waktu, dan penugasan task.</p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 transition cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-6 space-y-5 overflow-y-auto max-h-[75vh]">
            {{-- Judul + Badge Status & Prioritas --}}
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border"
                        :class="{
                            'bg-slate-100 text-slate-700 border-slate-200': task?.status === 'todo',
                            'bg-amber-50 text-amber-700 border-amber-200': task?.status === 'in_progress',
                            'bg-emerald-50 text-emerald-700 border-emerald-200': task?.status === 'completed',
                            'bg-rose-50 text-rose-700 border-rose-200': task?.status === 'cancelled'
                        }"
                        x-text="({ todo: 'To Do', in_progress: 'In Progress', completed: 'Completed', cancelled: 'Cancelled' })[task?.status] || '-'"
                    ></span>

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

                <h4 class="text-xl font-bold text-slate-900" x-text="task?.title"></h4>
            </div>

            {{-- Deskripsi Pekerjaan --}}
            <div class="rounded-xl bg-slate-50/80 border border-slate-200/80 p-4">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Deskripsi Pekerjaan</span>
                <p class="text-sm text-slate-700 mt-1.5 whitespace-pre-line leading-relaxed" x-text="task?.description || 'Tidak ada deskripsi tambahan.'"></p>
            </div>

            {{-- Catatan Penyelesaian / Pembatalan --}}
            <template x-if="task?.completion_note">
                <div
                    class="rounded-xl border p-4"
                    :class="task?.status === 'cancelled' ? 'bg-rose-50/70 border-rose-200' : 'bg-emerald-50/70 border-emerald-200'"
                >
                    <span
                        class="text-[11px] font-bold uppercase tracking-wider"
                        :class="task?.status === 'cancelled' ? 'text-rose-700' : 'text-emerald-700'"
                        x-text="task?.status === 'cancelled' ? 'Catatan Pembatalan' : 'Catatan Penyelesaian'"
                    ></span>
                    <p
                        class="text-sm mt-1.5 whitespace-pre-line leading-relaxed font-medium"
                        :class="task?.status === 'cancelled' ? 'text-rose-900' : 'text-emerald-900'"
                        x-text="task?.completion_note"
                    ></p>
                </div>
            </template>

            {{-- Grid Metadata Lengkap --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="rounded-xl border border-slate-200/90 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Dibuat Oleh (Pengirim)</span>
                    <div class="mt-1.5 flex items-center gap-2.5">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full haskon-avatar-blue text-xs font-bold flex-shrink-0" x-text="task?.creator?.name ? task.creator.name.charAt(0).toUpperCase() : '?'"></span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate" x-text="task?.creator?.name || '-'"></p>
                            <p class="text-[11px] text-slate-500" x-text="task?.created_at ? new Date(task.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : ''"></p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200/90 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Group / Divisi Tujuan</span>
                    <p class="text-sm font-semibold text-slate-900 mt-2 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span x-text="task?.group?.name || '-'"></span>
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200/90 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Deadline</span>
                    <template x-if="task?.due_date">
                        <div class="mt-1.5 flex flex-wrap items-center gap-2">
                            <span
                                class="text-sm font-semibold"
                                :class="(new Date(task.due_date).setHours(0,0,0,0) < new Date().setHours(0,0,0,0) && !['completed', 'cancelled'].includes(task?.status)) ? 'text-rose-600' : 'text-slate-900'"
                                x-text="new Date(task.due_date).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })"
                            ></span>
                            <template x-if="new Date(task.due_date).setHours(0,0,0,0) < new Date().setHours(0,0,0,0) && !['completed', 'cancelled'].includes(task?.status)">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-rose-100 text-[11px] font-semibold text-rose-600">
                                    Overdue
                                </span>
                            </template>
                        </div>
                    </template>
                    <template x-if="!task?.due_date">
                        <p class="text-sm text-slate-400 mt-1.5">Tidak ada deadline</p>
                    </template>
                </div>

                <div class="rounded-xl border border-slate-200/90 p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Waktu Selesai</span>
                    <template x-if="task?.status === 'completed' && task?.completed_at">
                        <p class="text-sm font-semibold text-emerald-700 mt-1.5" x-text="new Date(task.completed_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></p>
                    </template>
                    <template x-if="task?.status !== 'completed' || !task?.completed_at">
                        <p class="text-sm text-slate-400 mt-1.5">Belum selesai</p>
                    </template>
                </div>
            </div>

            {{-- Anggota Ditugaskan --}}
            <div class="pt-2 border-t border-slate-100">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Anggota Ditugaskan (Penerima)</span>
                <div class="mt-2.5 flex flex-wrap gap-1.5">
                    <template x-if="task?.assignees && task.assignees.length > 0">
                        <template x-for="assignee in task.assignees" :key="assignee.id">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50/70 border border-blue-200/70 pl-1.5 pr-3 py-1 text-xs font-semibold text-slate-800">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full haskon-avatar-blue text-[10px] font-bold" x-text="assignee.name.charAt(0).toUpperCase()"></span>
                                <span x-text="assignee.name"></span>
                            </span>
                        </template>
                    </template>
                    <template x-if="!task?.assignees || task.assignees.length === 0">
                        <p class="text-sm text-slate-500">Belum ada penugasan.</p>
                    </template>
                </div>
            </div>
        </div>

        {{-- Footer Modal --}}
        <div class="border-t border-slate-200/80 px-6 py-4 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
            <button
                type="button"
                @click="switchToComments()"
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs sm:text-sm font-semibold text-white shadow-xs shadow-blue-600/20 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition cursor-pointer"
            >
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span>Diskusi & Dokumentasi</span>
                <span class="px-1.5 py-0.5 rounded-full bg-white text-blue-700 text-[11px] font-bold" x-text="task?.comments?.length || 0"></span>
            </button>

            <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-5 py-2 font-semibold text-sm text-slate-700 hover:bg-slate-50 shadow-2xs cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
