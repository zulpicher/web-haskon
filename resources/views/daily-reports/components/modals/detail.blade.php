<div
    x-cloak
    x-show="modal === 'detail' && detail"
    x-transition.opacity
    @keydown.escape.window="closeModal()"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60 backdrop-blur-2xs"
>
    <div
        @click.outside="closeModal()"
        class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-zinc-200 overflow-hidden max-h-[90vh] flex flex-col"
    >
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-zinc-200 flex items-start justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-zinc-900">Detail Daily Report</h3>
                <p class="text-xs text-zinc-500">
                    <span class="font-semibold text-zinc-800" x-text="detail?.user_name"></span>
                    &bull;
                    <span x-text="detail?.date_formatted"></span>
                </p>
            </div>
            <button type="button" @click="closeModal()" class="text-zinc-400 hover:text-zinc-700 p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="flex-1 overflow-y-auto p-6 space-y-5">
            {{-- Info Ringkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-xl bg-zinc-50 border border-zinc-200">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Tanggal</p>
                    <p class="mt-0.5 text-sm font-bold text-zinc-900" x-text="detail?.date_formatted"></p>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Lokasi / Proyek</p>
                    <p class="mt-0.5 text-sm font-semibold text-zinc-800" x-text="detail?.location || '-'"></p>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Status Pemeriksaan</p>
                    <template x-if="detail?.is_reviewed">
                        <p class="mt-0.5 text-xs font-bold text-emerald-700">
                            Diperiksa oleh <span x-text="detail?.reviewer_name || 'Admin'"></span>
                        </p>
                    </template>
                    <template x-if="!detail?.is_reviewed">
                        <p class="mt-0.5 text-xs font-semibold text-zinc-500">Menunggu pemeriksaan</p>
                    </template>
                </div>
            </div>

            {{-- Kegiatan Hari Ini --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Kegiatan / Pekerjaan Hari Ini</p>
                <div class="p-4 rounded-xl bg-white border border-zinc-200 text-sm text-zinc-800 whitespace-pre-line leading-relaxed" x-text="detail?.activities"></div>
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
                    <p class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Rencana Kerja Berikutnya</p>
                    <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200 text-sm text-zinc-800 whitespace-pre-line" x-text="detail?.next_plan"></div>
                </div>
            </template>

            {{-- Galeri Foto Bukti --}}
            <template x-if="detail?.attachments && detail.attachments.length > 0">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-2">
                        Foto Bukti Kerja (<span x-text="detail.attachments.length"></span>)
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <template x-for="att in detail.attachments" :key="att.id">
                            <div class="rounded-xl border border-zinc-200 overflow-hidden bg-zinc-50 flex flex-col justify-between">
                                <a :href="att.url" target="_blank" class="block overflow-hidden bg-zinc-900">
                                    <img :src="att.url" :alt="att.name" class="w-full h-36 object-cover hover:scale-105 transition duration-200">
                                </a>
                                <div class="px-3 py-2 flex items-center justify-between gap-2 bg-white border-t border-zinc-100">
                                    <span class="text-[11px] font-medium text-zinc-600 truncate" x-text="att.name"></span>
                                    <a
                                        :href="att.download_url"
                                        class="text-[11px] font-bold text-amber-700 hover:text-amber-900 flex-shrink-0"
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
        <div class="px-6 py-4 border-t border-zinc-200 bg-zinc-50 flex flex-wrap items-center justify-between gap-2">
            <div>
                @if (Auth::user()->isAdmin())
                    <form method="POST" :action="`/daily-reports/${detail?.id}/review`">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition shadow-2xs"
                            :class="detail?.is_reviewed
                                ? 'bg-white border border-zinc-300 text-zinc-700 hover:bg-zinc-100'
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
                class="px-4 py-2 rounded-xl border border-zinc-300 bg-white text-xs font-bold text-zinc-700 hover:bg-zinc-100"
            >
                Tutup Panel
            </button>
        </div>
    </div>
</div>