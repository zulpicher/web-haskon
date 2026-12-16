<div
    x-cloak
    x-show="modal === 'form'"
    x-transition.opacity
    @keydown.escape.window="closeModal()"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60 backdrop-blur-2xs"
>
    <div
        @click.outside="closeModal()"
        class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-zinc-200 overflow-hidden max-h-[90vh] flex flex-col"
    >
        {{-- Modal Header --}}
        <div class="px-6 py-4 bg-zinc-900 text-white flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold" x-text="isEdit ? 'Edit Daily Report' : 'Tulis Daily Report'"></h3>
                <p class="text-xs text-zinc-400">1 karyawan mengisi 1 laporan ringkas setiap hari kerja.</p>
            </div>
            <button type="button" @click="closeModal()" class="text-zinc-400 hover:text-white p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Modal Form --}}
        <form
            method="POST"
            :action="formAction"
            enctype="multipart/form-data"
            class="flex-1 overflow-y-auto p-6 space-y-4"
        >
            @csrf
            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Tanggal --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-1.5">
                        Tanggal Laporan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="report_date"
                        x-model="form.report_date"
                        max="{{ today()->toDateString() }}"
                        @if (! Auth::user()->isAdmin())
                            min="{{ today()->subDay()->toDateString() }}"
                        @endif
                        required
                        class="w-full rounded-xl border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                    >
                    @if (! Auth::user()->isAdmin())
                        <p class="mt-1 text-[11px] text-zinc-500">Dapat diisi untuk hari ini atau kemarin (H-1).</p>
                    @endif
                </div>

                {{-- Lokasi / Proyek --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-1.5">
                        Lokasi / Proyek <span class="text-zinc-400 font-normal">(Opsional)</span>
                    </label>
                    <input
                        type="text"
                        name="location"
                        x-model="form.location"
                        maxlength="150"
                        placeholder="Misal: Kantor Pusat / Site Batam Center"
                        class="w-full rounded-xl border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                    >
                </div>
            </div>

            {{-- Pekerjaan Hari Ini + Tombol Tarik Task --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600">
                        Kegiatan / Pekerjaan Hari Ini <span class="text-rose-500">*</span>
                    </label>

                    <template x-if="todayTasks.length > 0">
                        <button
                            type="button"
                            @click="pullTodayTasks()"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-300 hover:bg-amber-100 text-xs font-semibold transition"
                        >
                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Tarik Task Hari Ini (<span x-text="todayTasks.length"></span>)
                        </button>
                    </template>
                </div>

                <textarea
                    name="activities"
                    x-model="form.activities"
                    rows="4"
                    required
                    placeholder="- Menyelesaikan pemasangan instalasi...&#10;- Koordinasi material dengan logistik..."
                    class="w-full rounded-xl border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                ></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Kendala --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-1.5">
                        Kendala / Hambatan <span class="text-zinc-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea
                        name="obstacles"
                        x-model="form.obstacles"
                        rows="2"
                        placeholder="Cuaca, keterlambatan material, kendala sistem, dll."
                        class="w-full rounded-xl border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                    ></textarea>
                </div>

                {{-- Rencana Besok --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-1.5">
                        Rencana Kerja Besok <span class="text-zinc-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea
                        name="next_plan"
                        x-model="form.next_plan"
                        rows="2"
                        placeholder="Target pekerjaan hari berikutnya..."
                        class="w-full rounded-xl border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900"
                    ></textarea>
                </div>
            </div>

            {{-- Foto Lama Saat Mode Edit --}}
            <template x-if="isEdit && form.existing_attachments.length > 0">
                <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200 space-y-2">
                    <p class="text-xs font-bold text-zinc-700">Foto Saat Ini (klik untuk menandai hapus):</p>
                    <div class="grid grid-cols-3 gap-2.5">
                        <template x-for="att in form.existing_attachments" :key="att.id">
                            <div
                                @click="toggleRemoveAttachment(att.id)"
                                class="relative group cursor-pointer rounded-xl overflow-hidden border-2 transition"
                                :class="isMarkedForRemoval(att.id) ? 'border-rose-500 opacity-50' : 'border-zinc-200 hover:border-zinc-900'"
                            >
                                <img :src="att.url" :alt="att.name" class="w-full h-20 object-cover">
                                <div
                                    class="px-2 py-1 text-[10px] font-bold text-center"
                                    :class="isMarkedForRemoval(att.id) ? 'bg-rose-600 text-white' : 'bg-white text-zinc-700'"
                                    x-text="isMarkedForRemoval(att.id) ? 'Akan Dihapus' : 'Pertahankan'"
                                ></div>
                                <template x-if="isMarkedForRemoval(att.id)">
                                    <input type="hidden" name="remove_attachments[]" :value="att.id">
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Upload Foto Bukti Baru --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-1.5">
                    Foto Bukti Kerja <span class="text-zinc-400 font-normal">(Maks. 3 Foto — JPG, PNG, WEBP)</span>
                </label>
                <input
                    type="file"
                    name="attachments[]"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full text-xs text-zinc-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-amber-400 hover:file:bg-zinc-800 cursor-pointer border border-zinc-200 rounded-xl p-1.5"
                >
                <p class="mt-1 text-[11px] text-zinc-500">Maksimal 5 MB per foto. Di HP Anda dapat langsung mengambil foto kamera.</p>
            </div>

            {{-- Footer --}}
            <div class="pt-4 border-t border-zinc-200 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    @click="closeModal()"
                    class="px-4 py-2 rounded-xl border border-zinc-300 text-sm font-semibold text-zinc-700 hover:bg-zinc-50"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 rounded-xl bg-zinc-900 text-white text-sm font-semibold hover:bg-zinc-800 focus:ring-2 focus:ring-amber-400 transition"
                    x-text="isEdit ? 'Simpan Perubahan' : 'Kirim Laporan'"
                ></button>
            </div>
        </form>
    </div>
</div>