<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Sample Letter Templates
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Official PT. Haskon Citra Perdana document templates for Letters, Minutes of Meeting, Directives, and Variation Orders.
                </p>
            </div>

            @if (auth()->user()->isAdmin())
                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-tpl-upload'))"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                    Upload Template
                </button>
            @endif
        </div>
    </x-slot>

    <div
        x-data="{ modal: @js($errors->any() ? 'upload' : null) }"
        @open-tpl-upload.window="modal = 'upload'"
        @keydown.escape.window="modal = null"
        class="py-4"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            @include('correspondence.partials.subnav')

            @if (session('success'))
                <div class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs">
                    <ul class="list-disc space-y-0.5 pl-5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (auth()->user()->isAdmin())
                <div class="rounded-2xl border border-blue-200/80 haskon-gradient-soft p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-800">Tip: Smart Auto-Fill Word (.docx) Placeholders</p>
                    <p class="mt-1 text-xs text-slate-700 leading-relaxed">
                        If you upload a <strong class="font-mono">.docx</strong> template containing any of these tags, staff can download a pre-filled Word draft directly after generating a reference number:
                    </p>
                    <div class="mt-2.5 flex flex-wrap gap-1.5 font-mono text-[11px]">
                        @foreach (['${REF_NO}', '${DATE}', '${PROJECT_CODE}', '${CLIENT_NAME}', '${CONTRACTOR}', '${ATTENTION}', '${SUBJECT}', '${INITIALS}', '${SENDER_NAME}'] as $tag)
                            <span class="rounded-lg bg-white border border-blue-200 px-2.5 py-1 font-bold text-blue-800">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($templates->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($templates as $tpl)
                        @php
                            $isDocx = str_ends_with(strtolower($tpl->file_name), '.docx');
                        @endphp
                        <div class="haskon-card p-5 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 border border-blue-100 text-blue-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        @if ($tpl->category_hint)
                                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-600">{{ $tpl->category_hint }}</span>
                                        @endif
                                        @if ($isDocx)
                                            <span class="rounded-md bg-indigo-50 border border-indigo-200/80 px-2 py-0.5 text-[10px] font-bold text-indigo-700">Auto-Fill .docx</span>
                                        @endif
                                    </div>
                                </div>

                                <h3 class="mt-3 text-base font-bold text-slate-900">{{ $tpl->name }}</h3>
                                @if ($tpl->description)
                                    <p class="mt-1 text-xs text-slate-500 leading-relaxed">{{ $tpl->description }}</p>
                                @endif
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-400 truncate" title="{{ $tpl->file_name }}">
                                    {{ $tpl->file_name }} ({{ $tpl->formattedSize() }})
                                </span>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a
                                        href="{{ route('correspondence.templates.download', $tpl) }}"
                                        class="inline-flex items-center gap-1 rounded-xl bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700 transition"
                                    >
                                        Download
                                    </a>

                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('correspondence.templates.destroy', $tpl) }}" onsubmit="return confirm('Delete this template?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-600 hover:text-white transition cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="haskon-card px-6 py-14 text-center">
                    <p class="text-base font-bold text-slate-900">No letter templates uploaded yet</p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ auth()->user()->isAdmin() ? 'Click "Upload Template" above to add Standard Letters, Fax, Minutes of Meeting, or Project Directive templates.' : 'Please ask an Administrator to upload company letter templates.' }}
                    </p>
                </div>
            @endif
        </div>

        @if (auth()->user()->isAdmin())
            <div x-cloak x-show="modal === 'upload'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="modal = null"></div>

                <div x-show="modal === 'upload'" x-transition class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
                    <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
                        <h3 class="text-lg font-bold text-slate-900">Upload Sample Template</h3>
                        <button type="button" @click="modal = null" class="inline-flex h-8 w-8 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 cursor-pointer">&times;</button>
                    </div>

                    <form method="POST" action="{{ route('correspondence.templates.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Template Title <span class="text-rose-600">*</span></label>
                            <input type="text" name="name" required placeholder="e.g. Standard Letter (English)" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600">
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Category Label (Optional)</label>
                            <input type="text" name="category_hint" placeholder="e.g. Letter, MOM, Project Directive, VO" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600">
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Description (Optional)</label>
                            <textarea name="description" rows="2" placeholder="Short note on when staff should use this template..." class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600"></textarea>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">File (.docx recommended, .doc, .xlsx, .pdf — max 10MB)</label>
                            <input type="file" name="file" required accept=".docx,.doc,.xlsx,.xls,.pdf" class="w-full text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-700 cursor-pointer">
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                            <button type="button" @click="modal = null" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold uppercase text-slate-700 cursor-pointer">Cancel</button>
                            <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold uppercase text-white hover:bg-blue-700 cursor-pointer">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
