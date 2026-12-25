<div x-cloak x-show="modal === 'edit'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

    <div x-show="modal === 'edit'" x-transition class="relative z-10 w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Edit Correspondence Details</h3>
                <p class="mt-0.5 text-xs text-slate-500">Reference identity is locked to preserve sequence integrity.</p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" :action="editAction" class="p-6 space-y-4 overflow-y-auto max-h-[78vh]">
            @csrf
            @method('PUT')

            {{-- Locked Number Summary --}}
            <div class="rounded-xl border border-slate-200 bg-slate-100/80 p-3.5 flex items-center justify-between gap-4">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Locked Reference No</span>
                    <span class="font-mono text-base font-black text-slate-800" x-text="editForm.reference_no"></span>
                </div>
                <div class="text-right text-xs text-slate-500">
                    <span class="block font-semibold text-slate-700" x-text="editForm.category_label"></span>
                    <span x-text="editForm.date_formatted"></span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Send Via / Type</label>
                    <select name="delivery_method" x-model="editForm.delivery_method" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">- None -</option>
                        <option value="Email">Email</option>
                        <option value="Letter">Letter</option>
                        <option value="Fax">Fax</option>
                        <option value="Minutes">Minutes of Meeting</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Contractor</label>
                    <input type="text" name="contractor_name" x-model="editForm.contractor_name" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>

            <div x-show="editForm.category === 'project_directive'">
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Directive Status</label>
                <select name="track_status" x-model="editForm.track_status" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                    <option value="OUTSTANDING">OUTSTANDING</option>
                    <option value="COMPLETED">COMPLETED</option>
                </select>
            </div>

            <div x-show="(editForm.category || '').startsWith('submittal_')">
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Approval Status</label>
                <select name="track_status" x-model="editForm.track_status" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                    <option value="A">A — Approved</option>
                    <option value="B">B — Approved with Note</option>
                    <option value="C">C — Not Approved / Re-submit</option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Attention / Recipient</label>
                <input type="text" name="attention" x-model="editForm.attention" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Subject <span class="text-rose-600">*</span></label>
                <textarea name="subject" rows="3" x-model="editForm.subject" required class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"></textarea>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Internal Notes</label>
                <input type="text" name="notes" x-model="editForm.notes" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 hover:bg-blue-700 cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
