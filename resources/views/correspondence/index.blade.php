<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                        Correspondence
                    </h2>
                    @if (auth()->user()->initials)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200/80 px-3 py-0.5 text-xs font-bold text-blue-700">
                            Initials: <span class="font-mono">{{ auth()->user()->initials }}</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-3 py-0.5 text-xs font-semibold text-amber-800">
                            No Staff Initials Set
                        </span>
                    @endif
                </div>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Generate sequential reference numbers, launch pre-filled Outlook drafts, and search historical logs.
                </p>
            </div>

            <button
                type="button"
                onclick="window.dispatchEvent(new CustomEvent('open-corr-generate'))"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                </svg>
                Generate Number
            </button>
        </div>
    </x-slot>

    @php
        $defaultCategory = old('category', $groups[$activeGroup]['default_category'] ?? 'project_letter');
        $reopenGenerate = $errors->any() && old('_form_type') === 'generate';
    @endphp

    <div
        x-data="{
            modal: @js($reopenGenerate ? 'generate' : ($generatedPayload ? 'detail' : null)),
            showAdvancedFilter: @js(request()->anyFilled(['category', 'project_code', 'initials', 'state', 'start_date', 'end_date'])),
            items: @js($itemsPayload),
            projects: @js($activeProjects),
            docxTemplates: @js($docxTemplates),
            userInitials: @js(auth()->user()->initials ?? ''),
            activeItem: @js($generatedPayload),
            isNewlyGenerated: @js((bool) $generatedPayload),
            copiedKey: '',
            selectedTemplateId: @js($docxTemplates[0]['id'] ?? ''),

            projectSearch: '',
            projectDropdownOpen: false,

            genForm: {
                category: @js($defaultCategory),
                project_id: @js((string) old('project_id', '')),
                document_date: @js(old('document_date', now()->toDateString())),
                delivery_method: @js(old('delivery_method', 'Email')),
                contractor_name: @js(old('contractor_name', '')),
                attention: @js(old('attention', '')),
                subject: @js(old('subject', '')),
                track_status: @js(old('track_status', 'OUTSTANDING')),
                external_ref: @js(old('external_ref', '')),
                incoming_date: @js(old('incoming_date', '')),
                notes: @js(old('notes', ''))
            },

            editAction: '',
            editForm: {
                reference_no: '',
                category: '',
                category_label: '',
                project_code: '',
                date_formatted: '',
                delivery_method: '',
                contractor_name: '',
                attention: '',
                subject: '',
                track_status: '',
                external_ref: '',
                notes: ''
            },

            voidAction: '',
            voidReason: '',

            projectRequiredCategories: [
                'project_letter', 'project_directive', 'project_memo',
                'agreement', 'contract', 'practical_completion', 'maintenance_completion', 'final_completion',
                'submittal_ss', 'submittal_sd', 'submittal_ms', 'submittal_adm'
            ],

            get selectedProject() {
                if (!this.genForm.project_id) return null;
                return this.projects.find(p => String(p.id) === String(this.genForm.project_id)) || null;
            },

            get filteredProjects() {
                const q = (this.projectSearch || '').trim().toLowerCase();
                if (!q) return this.projects.slice(0, 80);
                return this.projects.filter(p =>
                    p.code.toLowerCase().includes(q) ||
                    (p.client_name && p.client_name.toLowerCase().includes(q))
                ).slice(0, 80);
            },

            get availableContractors() {
                return this.selectedProject ? (this.selectedProject.contractors || []) : [];
            },

            needsProject(cat) {
                return this.projectRequiredCategories.includes(cat);
            },

            hasDeliveryMethod(cat) {
                return ['project_letter', 'project_general', 'tender', 'office_general', 'office_finance', 'office_iso'].includes(cat);
            },

            hasContractor(cat) {
                return ['project_letter', 'project_directive', 'project_memo', 'contract', 'practical_completion', 'maintenance_completion', 'final_completion', 'submittal_ss', 'submittal_sd', 'submittal_ms', 'submittal_adm'].includes(cat);
            },

            isSubmittal(cat) {
                return (cat || '').startsWith('submittal_');
            },

            romanMonth(dateStr) {
                const months = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
                const d = dateStr ? new Date(dateStr + 'T00:00:00') : new Date();
                const idx = isNaN(d.getMonth()) ? 0 : d.getMonth();
                return months[idx] || 'I';
            },

            shortYear(dateStr) {
                const d = dateStr ? new Date(dateStr + 'T00:00:00') : new Date();
                const y = isNaN(d.getFullYear()) ? new Date().getFullYear() : d.getFullYear();
                return String(y).slice(-2);
            },

            get livePreviewRef() {
                const ini = this.userInitials || 'INI';
                const prj = this.selectedProject ? this.selectedProject.code : '{PROJECT}';
                const rom = this.romanMonth(this.genForm.document_date);
                const yy = this.shortYear(this.genForm.document_date);
                const cat = this.genForm.category;

                const map = {
                    project_letter: `${ini}/${prj}/{AUTO}`,
                    project_general: `${ini}/PRO/{AUTO}`,
                    project_directive: `PD/${prj}/{AUTO}/${ini}`,
                    project_memo: `${prj}/PM/{AUTO}/${ini}`,
                    tender: `${ini}/TEN/{AUTO}`,
                    agreement: `AG-{AUTO}/${prj}/${rom}/${yy}`,
                    contract: `C-{AUTO}/${prj}/${rom}/${yy}`,
                    practical_completion: `PC-{AUTO}/${prj}/${rom}/${yy}`,
                    maintenance_completion: `MC-{AUTO}/${prj}/${rom}/${yy}`,
                    final_completion: `FC-{AUTO}/${prj}/${rom}/${yy}`,
                    office_general: `${ini}/GEN/{AUTO}`,
                    office_finance: `${ini}/FIN/{AUTO}`,
                    office_hrd: `{AUTO}/HRD/${rom}/${yy}`,
                    office_iso: `${ini}/ISO/{AUTO}`,
                    submittal_ss: `SS / ${prj} / {AUTO}`,
                    submittal_sd: `SD / ${prj} / {AUTO}`,
                    submittal_ms: `MS / ${prj} / {AUTO}`,
                    submittal_adm: `ADM / ${prj} / {AUTO}`,
                };

                return map[cat] || `${ini}/DOC/{AUTO}`;
            },

            onCategoryChange() {
                if (this.genForm.category === 'project_directive') {
                    this.genForm.track_status = 'OUTSTANDING';
                } else if (this.isSubmittal(this.genForm.category)) {
                    this.genForm.track_status = 'A';
                }
            },

            chooseProject(p) {
                this.genForm.project_id = String(p.id);
                this.projectSearch = p.code;
                this.projectDropdownOpen = false;
                if (p.contractors && p.contractors.length === 1 && !this.genForm.contractor_name) {
                    this.genForm.contractor_name = p.contractors[0];
                }
            },

            clearProject() {
                this.genForm.project_id = '';
                this.projectSearch = '';
            },

            openGenerate() {
                this.isNewlyGenerated = false;
                if (this.selectedProject) {
                    this.projectSearch = this.selectedProject.code;
                }
                this.modal = 'generate';
            },

            openDetail(id) {
                const found = this.items[id];
                if (!found) return;
                this.activeItem = found;
                this.isNewlyGenerated = false;
                this.modal = 'detail';
            },

            openEdit(id) {
                const found = this.items[id];
                if (!found || !found.can_manage || found.is_void) return;
                this.activeItem = found;
                this.editAction = '/correspondence/' + found.id;
                this.editForm = {
                    reference_no: found.reference_no,
                    category: found.category,
                    category_label: found.category_label,
                    project_code: found.project_code,
                    date_formatted: found.date_formatted,
                    delivery_method: found.delivery_method || '',
                    contractor_name: found.contractor_name || '',
                    attention: found.attention || '',
                    subject: found.subject || '',
                    track_status: found.track_status || '',
                    external_ref: found.external_ref || '',
                    notes: found.notes || ''
                };
                this.modal = 'edit';
            },

            openVoid(id) {
                const found = this.items[id];
                if (!found || !found.can_manage || found.is_void) return;
                this.activeItem = found;
                this.voidAction = '/correspondence/' + found.id + '/void';
                this.voidReason = '';
                this.modal = 'void';
            },

            closeModal() {
                this.modal = null;
                this.projectDropdownOpen = false;
            },

            async copyText(text, key) {
                if (!text) return;
                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(text);
                    } else {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        ta.style.position = 'fixed';
                        ta.style.left = '-9999px';
                        document.body.appendChild(ta);
                        ta.focus();
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                    }
                    this.copiedKey = key;
                    setTimeout(() => {
                        if (this.copiedKey === key) this.copiedKey = '';
                    }, 2200);
                } catch (e) {
                    console.error('Copy failed', e);
                }
            }
        }"
        @open-corr-generate.window="openGenerate()"
        @keydown.escape.window="closeModal()"
    >
        <div class="py-4">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

                @include('correspondence.partials.subnav')

                {{-- Warning if logged-in user has no initials yet --}}
                @if (! auth()->user()->initials)
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50/90 px-4 py-3.5 text-sm text-amber-900 shadow-2xs">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-amber-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div>
                                <p class="font-bold text-xs uppercase tracking-wider">Staff Initials Required to Generate Numbers</p>
                                <p class="text-xs text-amber-800 mt-0.5">
                                    You can browse and search all historical records, but generating new reference numbers requires Staff Initials (e.g. <span class="font-mono font-bold">KD</span>, <span class="font-mono font-bold">AR</span>) on your account.
                                </p>
                            </div>
                        </div>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-xl bg-white border border-amber-300 px-3.5 py-1.5 text-xs font-semibold text-amber-900 hover:bg-amber-100 transition shrink-0">
                                Set Initials Now &rarr;
                            </a>
                        @endif
                    </div>
                @endif

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        @if ($generatedPayload)
                            <button
                                type="button"
                                @click="activeItem = @js($generatedPayload); isNewlyGenerated = true; modal = 'detail'"
                                class="rounded-lg bg-emerald-600 px-3 py-1 text-xs font-semibold text-white hover:bg-emerald-700 transition cursor-pointer shrink-0"
                            >
                                Open Email Actions
                            </button>
                        @endif
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs">
                        <p class="font-bold text-rose-900 mb-1 text-xs uppercase tracking-wider">Please check your input:</p>
                        <ul class="list-disc space-y-0.5 pl-5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Summary Cards --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="haskon-card-hero p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">Issued Today</p>
                        <p class="mt-2 text-3xl font-black text-white">{{ number_format($summary['today_total']) }}</p>
                        <p class="mt-1 text-xs text-blue-100/90">Company-wide active numbers</p>
                    </div>

                    <div class="haskon-card p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">My Numbers (Month)</p>
                        <p class="mt-2 text-3xl font-black text-blue-600">{{ number_format($summary['my_this_month']) }}</p>
                        <p class="mt-1 text-xs text-slate-400">Generated by you in {{ now()->format('M Y') }}</p>
                    </div>

                    <div class="haskon-card p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Open Directives (PD)</p>
                        <p class="mt-2 text-3xl font-black text-amber-600">{{ number_format($summary['open_directives']) }}</p>
                        <p class="mt-1 text-xs text-slate-400">Status: OUTSTANDING</p>
                    </div>

                    <div class="haskon-card p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Projects</p>
                        <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($summary['active_projects']) }}</p>
                        <p class="mt-1 text-xs text-slate-400">Available for numbering</p>
                    </div>
                </div>

                {{-- Search, Filter & Correspondence Register Table --}}
                <div class="haskon-card overflow-hidden">
                    <div class="border-b border-slate-200/80 bg-white p-4 sm:px-6">
                        <form method="GET" action="{{ route('correspondence.index') }}" class="space-y-3">
                            <input type="hidden" name="group" value="{{ $activeGroup }}">

                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <div class="relative flex-1">
                                    <input
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Search Ref No (e.g. KD/NTB-Pontoon/311), Subject, Attention, Contractor, or Initials..."
                                        class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                    >
                                </div>

                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="showAdvancedFilter = !showAdvancedFilter"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer"
                                    >
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                                        Filters
                                    </button>

                                    <button
                                        type="submit"
                                        class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition cursor-pointer"
                                    >
                                        Search
                                    </button>

                                    @if (request()->anyFilled(['search', 'category', 'project_code', 'initials', 'state', 'start_date', 'end_date']))
                                        <a
                                            href="{{ route('correspondence.index', ['group' => $activeGroup]) }}"
                                            class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition"
                                        >
                                            Reset
                                        </a>
                                    @endif
                                </div>
                            </div>

                            {{-- Collapsible Advanced Filters --}}
                            <div x-cloak x-show="showAdvancedFilter" x-transition class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-2 border-t border-slate-100">
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sub-Category</label>
                                    <select name="category" class="w-full rounded-xl border-slate-300 text-xs text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                        <option value="">All in {{ $groups[$activeGroup]['label'] }}</option>
                                        @foreach ($groups[$activeGroup]['categories'] as $catKey)
                                            <option value="{{ $catKey }}" {{ request('category') === $catKey ? 'selected' : '' }}>
                                                {{ $categoryLabels[$catKey] ?? $catKey }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Project Code</label>
                                    <input
                                        type="text"
                                        name="project_code"
                                        value="{{ request('project_code') }}"
                                        placeholder="e.g. VEI-A4"
                                        class="w-full rounded-xl border-slate-300 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                    >
                                </div>

                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Initials</label>
                                    <input
                                        type="text"
                                        name="initials"
                                        value="{{ request('initials') }}"
                                        placeholder="e.g. KD, RY"
                                        class="w-full rounded-xl border-slate-300 font-mono uppercase text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                    >
                                </div>

                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</label>
                                    <select name="state" class="w-full rounded-xl border-slate-300 text-xs text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('state') === 'active' ? 'selected' : '' }}>Active Only</option>
                                        <option value="void" {{ request('state') === 'void' ? 'selected' : '' }}>Voided Only</option>
                                        <option value="outstanding" {{ request('state') === 'outstanding' ? 'selected' : '' }}>PD: Outstanding</option>
                                        <option value="completed" {{ request('state') === 'completed' ? 'selected' : '' }}>PD: Completed</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">From Date</label>
                                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-xl border-slate-300 text-xs text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                </div>

                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">To Date</label>
                                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-xl border-slate-300 text-xs text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                                </div>
                            </div>
                        </form>
                    </div>

                    @if ($correspondences->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200/80">
                                <thead class="bg-slate-50/90">
                                    <tr>
                                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Reference No</th>
                                        <th class="px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Date</th>
                                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Recipient & Subject</th>
                                        <th class="px-4 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">By</th>
                                        <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @foreach ($correspondences as $item)
                                        @php
                                            $canManage = $item->canBeManagedBy(auth()->user());
                                        @endphp
                                        <tr class="transition hover:bg-blue-50/30 {{ $item->is_void ? 'bg-rose-50/30 opacity-75' : '' }}">
                                            <td class="whitespace-nowrap px-5 py-4 align-top">
                                                <div class="flex items-center gap-2">
                                                    <button
                                                        type="button"
                                                        @click="openDetail({{ $item->id }})"
                                                        class="font-mono text-sm font-extrabold text-left cursor-pointer {{ $item->is_void ? 'line-through text-rose-700' : 'text-blue-700 hover:text-blue-900 hover:underline' }}"
                                                    >
                                                        {{ $item->reference_no }}
                                                    </button>

                                                    @if (! $item->is_void)
                                                        <button
                                                            type="button"
                                                            title="Copy Reference No"
                                                            @click="copyText(@js($item->reference_no), 'row_{{ $item->id }}')"
                                                            class="inline-flex items-center rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-blue-600 transition cursor-pointer"
                                                        >
                                                            <template x-if="copiedKey !== 'row_{{ $item->id }}'">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                            </template>
                                                            <template x-if="copiedKey === 'row_{{ $item->id }}'">
                                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                            </template>
                                                        </button>
                                                    @endif
                                                </div>

                                                <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 border border-slate-200/80">
                                                        {{ $item->categoryLabel() }}
                                                    </span>

                                                    @if ($item->project_code)
                                                        <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 border border-blue-200/70">
                                                            {{ $item->project_code }}
                                                        </span>
                                                    @endif

                                                    @if ($item->delivery_method)
                                                        <span class="rounded-md bg-indigo-50/70 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700">
                                                            {{ $item->delivery_method }}
                                                        </span>
                                                    @endif

                                                    @if ($item->is_void)
                                                        <span class="rounded-md bg-rose-100 px-2 py-0.5 text-[10px] font-bold uppercase text-rose-800 border border-rose-200">
                                                            VOID
                                                        </span>
                                                    @elseif ($item->track_status)
                                                        <span class="rounded-md px-2 py-0.5 text-[10px] font-bold uppercase border {{ in_array($item->track_status, ['COMPLETED', 'A'], true) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                                            {{ $item->track_status }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 align-top text-xs font-medium text-slate-600">
                                                {{ $item->document_date?->format('d M Y') ?? '-' }}
                                            </td>

                                            <td class="px-5 py-4 align-top max-w-md">
                                                @if ($item->attention || $item->contractor_name)
                                                    <p class="text-xs font-bold text-slate-800 truncate">
                                                        {{ $item->attention ?: $item->contractor_name }}
                                                        @if ($item->attention && $item->contractor_name)
                                                            <span class="font-normal text-slate-500">({{ $item->contractor_name }})</span>
                                                        @endif
                                                    </p>
                                                @endif

                                                <p class="mt-0.5 text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                                    {{ $item->subject }}
                                                </p>

                                                @if ($item->is_void && $item->void_reason)
                                                    <p class="mt-1 text-[11px] font-medium text-rose-700">
                                                        Void reason: {{ $item->void_reason }}
                                                    </p>
                                                @endif
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 align-top text-center">
                                                <span
                                                    title="{{ $item->user?->name ?? ($item->is_legacy ? 'Legacy VB.NET Record' : '') }}"
                                                    class="inline-flex items-center justify-center rounded-lg bg-slate-100 border border-slate-200/90 px-2.5 py-1 font-mono text-xs font-bold text-slate-700"
                                                >
                                                    {{ $item->creator_initials ?: '-' }}
                                                </span>
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 align-top text-right">
                                                <div class="inline-flex items-center justify-end gap-1.5">
                                                    <button
                                                        type="button"
                                                        @click="openDetail({{ $item->id }})"
                                                        class="inline-flex items-center gap-1 rounded-xl border border-blue-200 bg-blue-50/70 px-3 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-600 hover:text-white cursor-pointer"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                                        {{ $item->is_void ? 'Details' : 'Email / Draft' }}
                                                    </button>

                                                    @if ($canManage && ! $item->is_void)
                                                        <button
                                                            type="button"
                                                            @click="openEdit({{ $item->id }})"
                                                            class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 cursor-pointer"
                                                        >
                                                            Edit
                                                        </button>

                                                        <button
                                                            type="button"
                                                            @click="openVoid({{ $item->id }})"
                                                            class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-600 hover:text-white cursor-pointer"
                                                        >
                                                            Void
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($correspondences->hasPages())
                            <div class="border-t border-slate-200/80 bg-slate-50/40 px-6 py-4">
                                {{ $correspondences->links() }}
                            </div>
                        @endif
                    @else
                        <div class="px-6 py-14 text-center">
                            <p class="text-base font-bold text-slate-900">No correspondence records found</p>
                            <p class="mt-1 text-xs text-slate-500">Try adjusting your search keywords or generate a new reference number.</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        @include('correspondence.modals.generate')
        @include('correspondence.modals.detail-email')
        @include('correspondence.modals.edit')
        @include('correspondence.modals.void')
    </div>
</x-app-layout>
