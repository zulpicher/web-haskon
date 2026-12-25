<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Master Projects & Contractors
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Manage active project codes and contractor lists for Correspondence numbering (Admin Only).
                </p>
            </div>

            <button
                type="button"
                onclick="window.dispatchEvent(new CustomEvent('open-prj-add'))"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                New Project
            </button>
        </div>
    </x-slot>

    <div
        x-data="{
            modal: null,
            projects: @js($projectsPayload),
            editAction: '',
            editForm: {
                id: null,
                code: '',
                client_name: '',
                description: '',
                is_active: '1',
                contractors_text: '',
                correspondences_count: 0
            },
            openEdit(id) {
                const p = this.projects[id];
                if (!p) return;
                this.editAction = '/correspondence/projects/' + p.id;
                this.editForm = { ...p };
                this.modal = 'edit';
            }
        }"
        @open-prj-add.window="modal = 'add'"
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

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="haskon-card-hero p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">Active Projects</p>
                    <p class="mt-2 text-3xl font-black text-white">{{ number_format($stats['active']) }}</p>
                    <p class="mt-1 text-xs text-blue-100/90">Shown in numbering dropdown</p>
                </div>
                <div class="haskon-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Archived Projects</p>
                    <p class="mt-2 text-3xl font-black text-slate-800">{{ number_format($stats['archived']) }}</p>
                    <p class="mt-1 text-xs text-slate-400">Hidden from form, searchable in log</p>
                </div>
                <div class="haskon-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Linked Contractors</p>
                    <p class="mt-2 text-3xl font-black text-blue-600">{{ number_format($stats['contractors']) }}</p>
                    <p class="mt-1 text-xs text-slate-400">Auto-suggested per project</p>
                </div>
            </div>

            <div class="haskon-card overflow-hidden">
                <div class="border-b border-slate-200/80 bg-white p-4 sm:px-6">
                    <form method="GET" action="{{ route('correspondence.projects.index') }}" class="flex flex-col sm:flex-row gap-3">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search project code, client name, or contractor..."
                            class="flex-1 rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600"
                        >
                        <select name="status" class="rounded-xl border-slate-300 text-sm text-slate-800 focus:border-blue-600">
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active Projects</option>
                            <option value="archived" {{ $status === 'archived' ? 'selected' : '' }}>Archived Projects</option>
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Projects</option>
                        </select>
                        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 cursor-pointer">Filter</button>
                    </form>
                </div>

                @if ($projects->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200/80">
                            <thead class="bg-slate-50/90">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Project Code</th>
                                    <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Client & Description</th>
                                    <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Contractors</th>
                                    <th class="px-4 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">Records</th>
                                    <th class="px-4 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                                    <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white text-xs">
                                @foreach ($projects as $p)
                                    <tr class="hover:bg-blue-50/30 {{ ! $p->is_active ? 'bg-slate-50/70 opacity-80' : '' }}">
                                        <td class="whitespace-nowrap px-6 py-4 font-mono text-sm font-extrabold text-slate-900">
                                            {{ $p->code }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="font-bold text-slate-800">{{ $p->client_name ?: '-' }}</p>
                                            @if ($p->description)
                                                <p class="text-slate-500 mt-0.5">{{ $p->description }}</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 max-w-xs">
                                            @if ($p->contractors->count())
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach ($p->contractors as $c)
                                                        <span class="rounded-md bg-blue-50 border border-blue-200/60 px-2 py-0.5 text-[11px] font-medium text-blue-800">{{ $c->name }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-slate-400 italic">None</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-center font-bold text-slate-700">
                                            {{ number_format($p->correspondences_count) }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-center">
                                            @if ($p->is_active)
                                                <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 font-semibold text-emerald-700">Active</span>
                                            @else
                                                <span class="rounded-full bg-slate-200/80 border border-slate-300 px-2.5 py-0.5 font-semibold text-slate-600">Archived</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button type="button" @click="openEdit({{ $p->id }})" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-700 cursor-pointer">
                                                    Edit
                                                </button>
                                                <form method="POST" action="{{ route('correspondence.projects.toggle-status', $p) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="rounded-xl border px-3 py-1.5 font-semibold cursor-pointer {{ $p->is_active ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white' }}">
                                                        {{ $p->is_active ? 'Archive' : 'Activate' }}
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($projects->hasPages())
                        <div class="border-t border-slate-200/80 bg-slate-50/40 px-6 py-4">
                            {{ $projects->links() }}
                        </div>
                    @endif
                @else
                    <div class="px-6 py-14 text-center">
                        <p class="text-base font-bold text-slate-900">No projects match your filter</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ADD PROJECT MODAL --}}
        <div x-cloak x-show="modal === 'add'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="modal = null"></div>
            <div x-show="modal === 'add'" x-transition class="relative z-10 w-full max-w-lg rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
                <div class="border-b border-slate-200/80 bg-slate-50/60 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-900">New Master Project</h3>
                    <button type="button" @click="modal = null" class="text-slate-400 hover:text-slate-700 cursor-pointer">&times;</button>
                </div>
                <form method="POST" action="{{ route('correspondence.projects.store') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Project Code (SUB_PRJ) <span class="text-rose-600">*</span></label>
                        <input type="text" name="code" required placeholder="e.g. VEI-A4, NTB-Pontoon" class="w-full rounded-xl border-slate-300 font-mono text-sm text-slate-900 focus:border-blue-600">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Client Name</label>
                        <input type="text" name="client_name" placeholder="e.g. PT Vector Engineering Indonesia" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Project Description (Optional)</label>
                        <input type="text" name="description" placeholder="Optional project title or scope" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Contractors (One per line, optional)</label>
                        <textarea name="contractors_text" rows="3" placeholder="PT. Sucitra Intercon Batam&#10;PT. Kharisma Mandiri" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600"></textarea>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="modal = null" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold uppercase text-slate-700 cursor-pointer">Cancel</button>
                        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold uppercase text-white hover:bg-blue-700 cursor-pointer">Create Project</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- EDIT PROJECT MODAL --}}
        <div x-cloak x-show="modal === 'edit'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="modal = null"></div>
            <div x-show="modal === 'edit'" x-transition class="relative z-10 w-full max-w-lg rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
                <div class="border-b border-slate-200/80 bg-slate-50/60 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-900">Edit Master Project</h3>
                    <button type="button" @click="modal = null" class="text-slate-400 hover:text-slate-700 cursor-pointer">&times;</button>
                </div>
                <form method="POST" :action="editAction" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Project Code</label>
                        <input type="text" name="code" x-model="editForm.code" :readonly="editForm.correspondences_count > 0" :class="editForm.correspondences_count > 0 ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : ''" class="w-full rounded-xl border-slate-300 font-mono text-sm">
                        <p x-show="editForm.correspondences_count > 0" class="mt-1 text-[11px] text-slate-400">Code is locked because this project already has correspondence history.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Client Name</label>
                            <input type="text" name="client_name" x-model="editForm.client_name" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Status</label>
                            <select name="is_active" x-model="editForm.is_active" class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="1">Active</option>
                                <option value="0">Archived</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Description</label>
                        <input type="text" name="description" x-model="editForm.description" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Contractors (One per line)</label>
                        <textarea name="contractors_text" rows="3" x-model="editForm.contractors_text" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex justify-end gap-2.5">
                        <button type="button" @click="modal = null" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold uppercase text-slate-700 cursor-pointer">Cancel</button>
                        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold uppercase text-white hover:bg-blue-700 cursor-pointer">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
