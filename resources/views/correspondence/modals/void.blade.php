<div x-cloak x-show="modal === 'void' && activeItem" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

    <div x-show="modal === 'void' && activeItem" x-transition class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
        <div class="flex items-start gap-3.5">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 border border-rose-100 text-rose-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900">Void Reference Number?</h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                    Number <strong class="font-mono text-slate-800" x-text="activeItem?.reference_no"></strong> will remain in the audit log as <strong class="text-rose-600">VOID</strong> so sequence numbering never has missing gaps.
                </p>
            </div>
        </div>

        <form method="POST" :action="voidAction" class="mt-5 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Reason for Voiding <span class="text-rose-600">*</span></label>
                <textarea
                    name="void_reason"
                    x-model="voidReason"
                    rows="2"
                    required
                    minlength="3"
                    placeholder="e.g. Selected wrong project code, re-issued under VEI-A4"
                    class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"
                ></textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-rose-700 shadow-xs cursor-pointer">
                    Confirm Void
                </button>
            </div>
        </form>
    </div>
</div>
