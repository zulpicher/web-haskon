<div
    x-cloak
    x-show="modal === 'delete' && deleteTarget"
    x-transition.opacity
    @keydown.escape.window="closeModal()"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
>
    <div
        @click.outside="closeModal()"
        class="w-full max-w-md rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden"
    >
        <div class="p-6">
            <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>

            <h3 class="text-base font-bold text-slate-900">Delete Daily Report?</h3>
            <p class="mt-1.5 text-xs leading-relaxed text-slate-500">
                The report for <strong class="text-slate-800" x-text="deleteTarget?.date_formatted"></strong>
                by <strong class="text-slate-800" x-text="deleteTarget?.user_name"></strong> and all attached photos will be permanently deleted.
            </p>
        </div>

        <div class="px-6 py-4 bg-slate-50/60 border-t border-slate-100 flex items-center justify-end gap-2.5">
            <button
                type="button"
                @click="closeModal()"
                class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer"
            >
                Cancel
            </button>

            <form method="POST" :action="`${baseUrl}/${deleteTarget?.id}`">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition shadow-xs cursor-pointer"
                >
                    Yes, Delete
                </button>
            </form>
        </div>
    </div>
</div>
