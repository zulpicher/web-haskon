<div
    x-cloak
    x-show="modal === 'detail' && detail"
    x-transition.opacity
    @keydown.escape.window="closeModal()"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
>
    <div
        @click.outside="closeModal()"
        class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
    >
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-200/80 bg-slate-50/60 flex items-start justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Detail Daily Report</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    <span class="font-semibold text-blue-700" x-text="detail?.user_name"></span>
                    &bull;
                    <span x-text="detail?.date_formatted"></span>
                </p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-8 w-8 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="flex-1 overflow-y-auto p-6 space-y-5">
            {{-- Info Ringkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-xl bg-slate-50/80 border border-slate-200/80">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal</p>
                    <p class="mt-0.5 text-sm font-bold text-slate-900" x-text="detail?.date_formatted"></p>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Lokasi / Proyek</p>
                    <p class="mt-0.5 text-sm font-semibold text-slate-800" x-text="detail?.location || '-'"></p>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Pemeriksaan</p>
                    <template x-if="detail?.is_reviewed">
                        <p class="mt-0.5 text-xs font-bold text-emerald-700">
                            Diperiksa oleh <span x-text="detail?.reviewer_name || 'Admin'"></span>
                        </p>
                    </template>
                    <template x-if="!detail?.is_reviewed">
                        <p class="mt-0.5 text-xs font-semibold text-slate-500">Menunggu pemeriksaan</p>
                    </template>
                </div>
            </div>

            {{-- Kegiatan Hari Ini --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kegiatan / Pekerjaan Hari Ini</p>
                <div class="p-4 rounded-xl bg-white border border-slate-200/90 text-sm text-slate-800 whitespace-pre-line leading-relaxed" x-text="detail?.activities"></div>
            </div>

            {{-- Kendala --}}
            <template x-if="detail?.obstacles">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-rose-600 mb-1.5">Kendala / Hambatan</p>
                    <div class="p-3.5 rounded-xl bg-rose-50/60 border border-rose-200 text-sm text-rose-900 whitespace-pre-line" x-text="detail?.obstacles"></div>
                </div>
            </template>

            {{-- Rencana Besok --}}
            <template x-if="detail?.next_plan">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Rencana Kerja Berikutnya</p>
                    <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/80 text-sm text-slate-800 whitespace-pre-line" x-text="detail?.next_plan"></div>
                </div>
            </template>

            {{-- Galeri Foto Bukti --}}
            <template x-if="detail?.attachments && detail.attachments.length > 0">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                        Foto Bukti Kerja (<span x-text="detail.attachments.length"></span>)
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <template x-for="att in detail.attachments" :key="att.id">
                            <div class="rounded-xl border border-slate-200/90 overflow-hidden bg-slate-50 flex flex-col justify-between">
                                <a :href="att.url" target="_blank" class="block overflow-hidden bg-slate-100">
                                    <img :src="att.url" :alt="att.name" class="w-full h-36 object-cover hover:scale-105 transition duration-200">
                                </a>
                                <div class="px-3 py-2 flex items-center justify-between gap-2 bg-white border-t border-slate-100">
                                    <span class="text-[11px] font-medium text-slate-600 truncate" x-text="att.name"></span>
                                    <a
                                        :href="att.download_url"
                                        class="text-[11px] font-bold text-blue-600 hover:text-blue-800 flex-shrink-0"
                                    >
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- Footer --}}
        <div class="px-6 py-4 border-t border-slate-200/80 bg-slate-50/50 flex flex-wrap items-center justify-between gap-2">
            <div>
                @if (Auth::user()->isAdmin())
                    <form method="POST" :action="`/daily-reports/${detail?.id}/review`">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition shadow-2xs cursor-pointer"
                            :class="detail?.is_reviewed
                                ? 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100'
                                : 'bg-emerald-600 text-white hover:bg-emerald-700'"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span x-text="detail?.is_reviewed ? 'Batalkan Tanda Periksa' : 'Tandai Sudah Diperiksa'"></span>
                        </button>
                    </form>
                @endif
            </div>

            <button
                type="button"
                @click="closeModal()"
                class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer"
            >
                Tutup Panel
            </button>
        </div>
    </div>
</div>
