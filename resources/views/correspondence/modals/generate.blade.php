<div x-cloak x-show="modal === 'generate'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

    <div x-show="modal === 'generate'" x-transition class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Generate Reference Number</h3>
                <p class="mt-0.5 text-xs text-slate-500">Sequential numbering is locked atomically upon submission to prevent duplicates.</p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('correspondence.store') }}" class="p-6 space-y-4 overflow-y-auto max-h-[80vh]">
            @csrf
            <input type="hidden" name="_form_type" value="generate">
            <input type="hidden" name="return_group" value="{{ $activeGroup }}">

            {{-- Live Reference Format Preview Banner --}}
            <div class="rounded-xl border border-blue-200/80 haskon-gradient-soft px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-blue-700">Live Format Preview</span>
                    <span class="font-mono text-base font-black text-slate-900" x-text="livePreviewRef"></span>
                </div>
                <div class="text-xs text-slate-600">
                    Initials: <strong class="font-mono text-slate-900">{{ auth()->user()->initials ?: 'NOT SET' }}</strong>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Document Category</label>
                    <select
                        name="category"
                        x-model="genForm.category"
                        @change="onCategoryChange()"
                        required
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                        <optgroup label="Project Correspondence">
                            <option value="project_letter">Project Correspondence ({INI}/{PRJ}/{NO})</option>
                            <option value="project_general">Project General ({INI}/PRO/{NO})</option>
                            <option value="project_directive">Project Directive (PD/{PRJ}/{NO}/{INI})</option>
                            <option value="project_memo">Project Memo ({PRJ}/PM/{NO}/{INI})</option>
                        </optgroup>
                        <optgroup label="Tender">
                            <option value="tender">Tender Correspondence ({INI}/TEN/{NO})</option>
                        </optgroup>
                        <optgroup label="Project Legal (Admin Project)">
                            <option value="agreement">Agreement (AG-{NO}/{PRJ}/{ROM}/{YY})</option>
                            <option value="contract">Contract (C-{NO}/{PRJ}/{ROM}/{YY})</option>
                            <option value="practical_completion">Practical Completion (PC-{NO}/{PRJ}/{ROM}/{YY})</option>
                            <option value="maintenance_completion">Maintenance Completion (MC-{NO}/{PRJ}/{ROM}/{YY})</option>
                            <option value="final_completion">Final Completion (FC-{NO}/{PRJ}/{ROM}/{YY})</option>
                        </optgroup>
                        <optgroup label="Office Letter (Admin Letter)">
                            <option value="office_general">Office General ({INI}/GEN/{NO})</option>
                            <option value="office_finance">Finance Letter ({INI}/FIN/{NO})</option>
                            <option value="office_hrd">HRD Letter ({NO}/HRD/{ROM}/{YY})</option>
                            <option value="office_iso">ISO Audit Letter ({INI}/ISO/{NO})</option>
                        </optgroup>
                        <optgroup label="Technical Submittals">
                            <option value="submittal_ss">Material / Sample Submittal (SS / {PRJ} / {NO})</option>
                            <option value="submittal_sd">Shop Drawing Submittal (SD / {PRJ} / {NO})</option>
                            <option value="submittal_ms">Method Statement Submittal (MS / {PRJ} / {NO})</option>
                            <option value="submittal_adm">Admin / Test Submittal (ADM / {PRJ} / {NO})</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Document Date</label>
                    <input
                        type="date"
                        name="document_date"
                        x-model="genForm.document_date"
                        required
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
            </div>

            {{-- Searchable Project Picker --}}
            <div x-show="needsProject(genForm.category) || genForm.category === 'project_general'" class="relative">
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                    Project Code
                    <span x-show="needsProject(genForm.category)" class="text-rose-600">*</span>
                    <span x-show="!needsProject(genForm.category)" class="text-slate-400 font-normal">(Optional metadata)</span>
                </label>

                <input type="hidden" name="project_id" :value="genForm.project_id">

                <div class="relative">
                    <input
                        type="text"
                        x-model="projectSearch"
                        @focus="projectDropdownOpen = true"
                        @input="projectDropdownOpen = true; if (!projectSearch) genForm.project_id = ''"
                        placeholder="Type to search project code or client name (e.g. VEI-A4, NTB-Pontoon)..."
                        autocomplete="off"
                        class="w-full rounded-xl border-slate-300 pr-20 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                    <div class="absolute inset-y-0 right-2 flex items-center gap-1">
                        <template x-if="selectedProject">
                            <button type="button" @click="clearProject()" class="rounded-lg bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-600 cursor-pointer">
                                Clear
                            </button>
                        </template>
                    </div>
                </div>

                <template x-if="selectedProject">
                    <p class="mt-1 text-xs font-medium text-emerald-700">
                        Selected: <strong class="font-mono" x-text="selectedProject.code"></strong>
                        <span x-show="selectedProject.client_name" x-text="' — ' + selectedProject.client_name"></span>
                    </p>
                </template>

                <div
                    x-cloak
                    x-show="projectDropdownOpen"
                    @click.outside="projectDropdownOpen = false"
                    class="absolute z-30 mt-1 max-h-52 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-xl divide-y divide-slate-100"
                >
                    <template x-for="prj in filteredProjects" :key="prj.id">
                        <button
                            type="button"
                            @click="chooseProject(prj)"
                            class="w-full px-4 py-2.5 text-left hover:bg-blue-50/70 flex items-center justify-between gap-3 transition cursor-pointer"
                        >
                            <span class="font-mono text-xs font-bold text-slate-900" x-text="prj.code"></span>
                            <span class="text-xs text-slate-500 truncate" x-text="prj.client_name || ''"></span>
                        </button>
                    </template>
                    <div x-show="filteredProjects.length === 0" class="px-4 py-3 text-xs text-slate-500">
                        No active project matches your search.
                    </div>
                </div>
            </div>

            {{-- Delivery Method / Contractor / Track Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div x-show="hasDeliveryMethod(genForm.category)">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Send Via / Type</label>
                    <select
                        name="delivery_method"
                        x-model="genForm.delivery_method"
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                        <option value="Email">Email</option>
                        <option value="Letter">Letter</option>
                        <option value="Fax">Fax</option>
                        <option value="Minutes">Minutes of Meeting</option>
                    </select>
                </div>

                <div x-show="hasContractor(genForm.category)">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Contractor (Optional)</label>
                    <input
                        type="text"
                        name="contractor_name"
                        x-model="genForm.contractor_name"
                        list="project-contractors-datalist"
                        placeholder="Select or type contractor name..."
                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                    <datalist id="project-contractors-datalist">
                        <template x-for="cName in availableContractors" :key="cName">
                            <option :value="cName"></option>
                        </template>
                    </datalist>
                </div>

                <div x-show="genForm.category === 'project_directive'">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Directive Status</label>
                    <select name="track_status" x-model="genForm.track_status" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        <option value="OUTSTANDING">OUTSTANDING</option>
                        <option value="COMPLETED">COMPLETED</option>
                    </select>
                </div>

                <div x-show="isSubmittal(genForm.category)">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Approval Status</label>
                    <select name="track_status" x-model="genForm.track_status" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        <option value="A">A — Approved</option>
                        <option value="B">B — Approved with Note</option>
                        <option value="C">C — Not Approved / Re-submit</option>
                    </select>
                </div>
            </div>

            {{-- Submittal Extra Fields --}}
            <div x-show="isSubmittal(genForm.category)" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Contractor Ref No</label>
                    <input type="text" name="external_ref" x-model="genForm.external_ref" placeholder="e.g. MA #037 - MEP" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Incoming Date</label>
                    <input type="date" name="incoming_date" x-model="genForm.incoming_date" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Attention / Recipient</label>
                <input
                    type="text"
                    name="attention"
                    x-model="genForm.attention"
                    placeholder="e.g. Mr. Jeong Man Ju and Mr. Eastwind Nasution"
                    class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                >
                <p class="mt-1 text-[11px] text-slate-400">Used automatically in email greeting ("Dear ...") without duplicating "Dear".</p>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Subject <span class="text-rose-600">*</span></label>
                <textarea
                    name="subject"
                    rows="2"
                    x-model="genForm.subject"
                    required
                    placeholder="e.g. NTB-Pontoon - Weekly Meeting No. 41 - 27th August 2026"
                    class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                ></textarea>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Internal Notes (Optional)</label>
                <input
                    type="text"
                    name="notes"
                    x-model="genForm.notes"
                    placeholder="Optional remark for internal tracking..."
                    class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Cancel
                </button>
                <button
                    type="submit"
                    @if (! auth()->user()->initials) disabled @endif
                    class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed cursor-pointer"
                >
                    Generate Reference No
                </button>
            </div>
        </form>
    </div>
</div>
