<div
    x-cloak
    x-show="modal === 'form'"
    x-transition.opacity
    @keydown.escape.window="closeModal()"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
>
    <div
        @click.outside="closeModal()"
        class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
    >
        {{-- Modal Header (Soft Blue-Indigo Surface) --}}
        <div class="px-6 py-4 haskon-gradient-soft border-b border-slate-200/80 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900" x-text="isEdit ? 'Edit Daily Report' : 'New Daily Report'"></h3>
                <p class="text-xs text-slate-500">Submit one concise work report per working day.</p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-8 w-8 items-center justify-center rounded-xl text-slate-500 hover:bg-white/80 hover:text-slate-800 transition cursor-pointer">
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
                {{-- Date --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Report Date <span class="text-rose-500">*</span>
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
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                    @if (! Auth::user()->isAdmin())
                        <p class="mt-1 text-[11px] text-slate-500">Can be submitted for today or yesterday.</p>
                    @endif
                </div>

                {{-- Site / Location --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Site / Location <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <input
                        type="text"
                        name="location"
                        x-model="form.location"
                        maxlength="150"
                        placeholder="e.g. Head Office / Batam Center Site"
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
            </div>

            {{-- Today's Activities + Import Tasks Button --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Today's Activities <span class="text-rose-500">*</span>
                    </label>

                    <template x-if="todayTasks.length > 0">
                        <button
                            type="button"
                            @click="pullTodayTasks()"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 text-xs font-semibold transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Import Today's Tasks (<span x-text="todayTasks.length"></span>)
                        </button>
                    </template>
                </div>

                <textarea
                    name="activities"
                    x-model="form.activities"
                    rows="4"
                    required
                    placeholder="- Completed equipment installation...&#10;- Coordinated materials with logistics..."
                    class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                ></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Issues / Obstacles --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Issues / Obstacles <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <textarea
                        name="obstacles"
                        x-model="form.obstacles"
                        rows="2"
                        placeholder="Weather, material delay, system issue, etc."
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    ></textarea>
                </div>

                {{-- Tomorrow's Plan --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Tomorrow's Plan <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <textarea
                        name="next_plan"
                        x-model="form.next_plan"
                        rows="2"
                        placeholder="Next working day targets..."
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    ></textarea>
                </div>
            </div>

            {{-- Existing Photos in Edit Mode --}}
            <template x-if="isEdit && form.existing_attachments.length > 0">
                <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/90 space-y-2">
                    <p class="text-xs font-bold text-slate-700">Current Photos (click to mark for removal):</p>
                    <div class="grid grid-cols-3 gap-2.5">
                        <template x-for="att in form.existing_attachments" :key="att.id">
                            <div
                                @click="toggleRemoveAttachment(att.id)"
                                class="relative group cursor-pointer rounded-xl overflow-hidden border-2 transition"
                                :class="isMarkedForRemoval(att.id) ? 'border-rose-500 opacity-50' : 'border-slate-200 hover:border-blue-500'"
                            >
                                <img :src="att.url" :alt="att.name" class="w-full h-20 object-cover">
                                <div
                                    class="px-2 py-1 text-[10px] font-bold text-center"
                                    :class="isMarkedForRemoval(att.id) ? 'bg-rose-600 text-white' : 'bg-white text-slate-700'"
                                    x-text="isMarkedForRemoval(att.id) ? 'Will Remove' : 'Keep'"
                                ></div>
                                <template x-if="isMarkedForRemoval(att.id)">
                                    <input type="hidden" name="remove_attachments[]" :value="att.id">
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Upload New Photos --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Work Photos <span class="text-slate-400 font-normal">(Max 3 Photos — JPG, PNG, WEBP)</span>
                </label>
                <input
                    type="file"
                    name="attachments[]"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-blue-200/80 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-200 rounded-xl p-1.5"
                >
                <p class="mt-1 text-[11px] text-slate-500">Max 5 MB per photo. On mobile, you can take a photo directly with your camera.</p>
            </div>

            {{-- Footer --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    @click="closeModal()"
                    class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 cursor-pointer"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold uppercase tracking-wider shadow-xs shadow-blue-600/20 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition cursor-pointer"
                    x-text="isEdit ? 'Save Changes' : 'Submit Report'"
                ></button>
            </div>
        </form>
    </div>
</div>
