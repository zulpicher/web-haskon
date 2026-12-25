<div x-cloak x-show="modal === 'detail' && activeItem" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

    <div x-show="modal === 'detail' && activeItem" x-transition class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
            <div class="flex items-center gap-2.5">
                <template x-if="isNewlyGenerated">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </template>
                <div>
                    <h3 class="text-lg font-bold text-slate-900" x-text="isNewlyGenerated ? 'Reference Number Ready!' : 'Correspondence & Email Launcher'"></h3>
                    <p class="mt-0.5 text-xs text-slate-500" x-text="activeItem?.category_label"></p>
                </div>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-6 space-y-5 overflow-y-auto max-h-[80vh]">
            {{-- Reference Number Hero Box --}}
            <div class="rounded-2xl border p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4"
                 :class="activeItem?.is_void ? 'border-rose-200 bg-rose-50/70' : 'border-blue-200 haskon-gradient-soft'">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider"
                          :class="activeItem?.is_void ? 'text-rose-700' : 'text-blue-700'"
                          x-text="activeItem?.is_void ? 'VOIDED REFERENCE NUMBER' : 'OFFICIAL REFERENCE NUMBER'"></span>
                    <p class="mt-1 font-mono text-2xl font-black tracking-tight"
                       :class="activeItem?.is_void ? 'line-through text-rose-800' : 'text-slate-900'"
                       x-text="activeItem?.reference_no"></p>
                </div>

                <button
                    type="button"
                    x-show="!activeItem?.is_void"
                    @click="copyText(activeItem?.reference_no, 'modal_ref')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-white border border-blue-200 px-4 py-2 text-xs font-bold text-blue-700 shadow-2xs hover:bg-blue-600 hover:text-white transition cursor-pointer shrink-0"
                >
                    <span x-text="copiedKey === 'modal_ref' ? 'Copied!' : 'Copy Ref No'"></span>
                </button>
            </div>

            {{-- Void Warning --}}
            <template x-if="activeItem?.is_void">
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
                    <p class="font-bold uppercase tracking-wider text-rose-900">This Reference Number is VOID</p>
                    <p class="mt-1">Reason: <strong x-text="activeItem?.void_reason || '-'"></strong></p>
                    <p class="mt-0.5 text-rose-600" x-show="activeItem?.voided_at_formatted">Voided on <span x-text="activeItem?.voided_at_formatted"></span></p>
                </div>
            </template>

            {{-- Quick Email Launchers (Hidden if VOID) --}}
            <template x-if="!activeItem?.is_void">
                <div class="space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">1-Click Email & Reply Integration</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <a
                            :href="activeItem?.mailto_url"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-xs shadow-blue-600/20 hover:bg-blue-700 transition"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Open Email App
                        </a>

                        <a
                            :href="activeItem?.outlook_web_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50/80 px-4 py-2.5 text-xs font-bold text-blue-700 hover:bg-blue-100 transition"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            Open Outlook Web
                        </a>

                        <button
                            type="button"
                            @click="copyText(activeItem?.reply_snippet, 'modal_reply')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition cursor-pointer"
                        >
                            <span x-text="copiedKey === 'modal_reply' ? 'Copied Reply Header!' : 'Copy for Reply (Re:)'"></span>
                        </button>
                    </div>

                    {{-- Suggested PDF Archive Filename --}}
                    <div class="rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Suggested PDF Archive Filename</span>
                            <span class="font-mono text-xs font-bold text-slate-800 break-all" x-text="activeItem?.archive_filename"></span>
                        </div>
                        <button
                            type="button"
                            @click="copyText(activeItem?.archive_filename, 'modal_archive')"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700 hover:bg-slate-100 transition cursor-pointer shrink-0"
                        >
                            <span x-text="copiedKey === 'modal_archive' ? 'Copied!' : 'Copy Filename'"></span>
                        </button>
                    </div>

                    {{-- Pre-filled Word (.docx) Draft Generator --}}
                    <template x-if="docxTemplates.length > 0">
                        <div class="rounded-xl border border-indigo-200/80 bg-indigo-50/40 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-indigo-950">Download Auto-Filled Word Draft (.docx)</p>
                                <p class="text-[11px] text-indigo-700">Automatically fills Ref No, Date, Project, Attention, and Subject.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <select x-model="selectedTemplateId" class="rounded-xl border-indigo-200 bg-white text-xs text-slate-800 focus:border-blue-600">
                                    <template x-for="tpl in docxTemplates" :key="tpl.id">
                                        <option :value="tpl.id" x-text="tpl.name"></option>
                                    </template>
                                </select>
                                <a
                                    :href="`/correspondence/${activeItem?.id}/templates/${selectedTemplateId}/download`"
                                    class="inline-flex items-center rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-indigo-700 transition shrink-0"
                                >
                                    Download .docx
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- Metadata Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-4 text-xs">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Date</span>
                    <span class="mt-0.5 block font-bold text-slate-900" x-text="activeItem?.date_formatted"></span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Project</span>
                    <span class="mt-0.5 block font-mono font-bold text-slate-900" x-text="activeItem?.project_code || '-'"></span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Send Via</span>
                    <span class="mt-0.5 block font-semibold text-slate-800" x-text="activeItem?.delivery_method || '-'"></span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Issued By</span>
                    <span class="mt-0.5 block font-semibold text-slate-800">
                        <span class="font-mono font-bold" x-text="activeItem?.creator_initials"></span>
                        <span class="text-slate-500" x-show="activeItem?.creator_name" x-text="' (' + activeItem?.creator_name + ')'"></span>
                    </span>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                <template x-if="activeItem?.attention || activeItem?.contractor_name">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div x-show="activeItem?.attention">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Attention</span>
                            <p class="mt-0.5 font-semibold text-slate-900" x-text="activeItem?.attention"></p>
                        </div>
                        <div x-show="activeItem?.contractor_name">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Contractor</span>
                            <p class="mt-0.5 font-semibold text-slate-900" x-text="activeItem?.contractor_name"></p>
                        </div>
                    </div>
                </template>

                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Subject</span>
                    <p class="mt-1 whitespace-pre-line rounded-xl border border-slate-200/80 bg-white p-3.5 text-sm text-slate-800 leading-relaxed" x-text="activeItem?.subject"></p>
                </div>

                <template x-if="activeItem?.notes">
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Internal Notes</span>
                        <p class="mt-0.5 text-slate-600" x-text="activeItem?.notes"></p>
                    </div>
                </template>
            </div>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-4 flex items-center justify-between gap-3">
            <div>
                <template x-if="activeItem?.can_manage && !activeItem?.is_void">
                    <button
                        type="button"
                        @click="openEdit(activeItem.id)"
                        class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                    >
                        Edit Details
                    </button>
                </template>
            </div>
            <button type="button" @click="closeModal()" class="rounded-xl bg-slate-900 px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-slate-800 cursor-pointer">
                Done
            </button>
        </div>
    </div>
</div>
