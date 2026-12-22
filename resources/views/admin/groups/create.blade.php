<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Create Group
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Add a new department or team to organize members and tasks.
                </p>
            </div>

            <a
                href="{{ route('admin.groups.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-50 hover:border-blue-300 hover:text-blue-700 shadow-2xs transition"
            >
                &larr; Back to Groups
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            @include('admin.partials.subnav')

            <div class="mx-auto max-w-3xl">
                <div class="haskon-card overflow-hidden">
                    <div class="h-1 w-full bg-gradient-to-r from-blue-600 via-indigo-500 to-sky-500"></div>

                    <div class="p-6 sm:p-8">
                        <div class="mb-6">
                            <h1 class="text-lg font-bold text-slate-900">
                                Group Details
                            </h1>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Enter a clear name and short description for this team.
                            </p>
                        </div>

                        <form
                            action="{{ route('admin.groups.store') }}"
                            method="POST"
                            class="space-y-5"
                        >
                            @csrf

                            <div>
                                <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                    Group Name
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    placeholder="e.g. IT & Systems"
                                    class="block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >
                                @error('name')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                    Description
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    placeholder="Briefly describe this group's responsibilities..."
                                    class="block w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                                <a
                                    href="{{ route('admin.groups.index') }}"
                                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-slate-700 transition hover:bg-slate-50"
                                >
                                    Cancel
                                </a>

                                <button
                                    type="submit"
                                    class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-xs shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
                                >
                                    Create Group
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
