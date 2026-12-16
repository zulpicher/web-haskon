<div x-cloak x-show="modal === 'add'" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs" @click="closeModal()"></div>

    <div x-show="modal === 'add'" x-transition class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/60 px-6 py-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Tambah Task Baru</h3>
                <p class="mt-0.5 text-xs text-slate-500">Buat task baru dan tentukan anggota penerima tugas.</p>
            </div>
            <button type="button" @click="closeModal()" class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-200/60 hover:text-slate-700 transition cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('tasks.store') }}" class="p-6 overflow-y-auto max-h-[75vh]">
            @csrf

            <div class="space-y-4">
                {{-- Judul --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Judul Task</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Maintenance Server" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Deskripsi</label>
                    <textarea name="description" rows="3" placeholder="Detail pekerjaan..." class="w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Group --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Group</label>
                        <select name="group_id" x-model="addGroup" @change="changeAddGroup()" required class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Pilih Group</option>
                            <template x-for="group in groups" :key="group.id">
                                <option :value="group.id" x-text="group.name"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Multi Assignee Checkbox --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Ditugaskan Kepada</label>
                        <div class="max-h-32 overflow-y-auto rounded-xl border border-slate-300 bg-slate-50/40 p-2.5 space-y-1">
                            <template x-if="!addGroup">
                                <span class="text-xs text-slate-400">Pilih group terlebih dahulu.</span>
                            </template>
                            <template x-if="addGroup && addMembers.length === 0">
                                <span class="text-xs text-rose-600">Group tidak memiliki anggota.</span>
                            </template>
                            <template x-for="user in addMembers" :key="user.id">
                                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer p-1 hover:bg-blue-50/60 rounded-lg transition">
                                    <input type="checkbox" name="assigned_to[]" :value="user.id" x-model="addUsers" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span x-text="user.name"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Priority & Deadline --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Prioritas</label>
                        <select name="priority" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">Deadline</label>
                        <input type="date" name="due_date" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20">
                        <p class="mt-1.5 text-xs text-slate-400">
                            Kosongkan jika task tidak memiliki deadline.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2.5 border-t border-slate-100 pt-5">
                <button type="button" @click="closeModal()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition cursor-pointer">
                    Simpan Task
                </button>
            </div>
        </form>
    </div>
</div>
