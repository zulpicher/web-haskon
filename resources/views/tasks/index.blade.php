{{-- resources/views/tasks/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 tracking-tight">Task Management</h2>
                <p class="text-sm font-medium text-slate-500 mt-0.5">Manage, track, and update tasks across teams.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                @if (auth()->user()->isAdmin())
                    <a
                        href="{{ route('admin.groups.index') }}"
                        class="inline-flex items-center justify-center px-3.5 py-2 bg-white border border-slate-200/90 rounded-xl font-semibold text-sm text-slate-700 hover:bg-slate-50 hover:border-blue-300 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/25 transition shadow-2xs gap-2"
                    >
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Manage Groups
                    </a>
                @endif

                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-add-modal'))"
                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-blue-600 rounded-xl font-semibold text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition shadow-xs shadow-blue-600/20 gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                    New Task
                </button>
            </div>
        </div>
    </x-slot>

    @php
        $statusMap = [
            'todo' => ['label' => 'To Do', 'badge' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500', 'chip' => 'bg-slate-100 text-slate-600', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
            'in_progress' => ['label' => 'In Progress', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500', 'chip' => 'bg-amber-100 text-amber-600', 'icon' => 'M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            'completed' => ['label' => 'Completed', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500', 'chip' => 'bg-emerald-100 text-emerald-600', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            'cancelled' => ['label' => 'Cancelled', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-500', 'chip' => 'bg-rose-100 text-rose-600', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
        $fallbackStatus = ['label' => null, 'badge' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500', 'chip' => 'bg-slate-100 text-slate-600', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'];

        $tasksById = $tasks->getCollection()->keyBy('id');
    @endphp

    <div x-data="taskManager(@js($groups), @js($tasksById))" @open-add-modal.window="openAdd()" @keydown.escape.window="closeModal()">
        <div class="py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                @if ($overdueTasks > 0)
                    <div class="mb-6 flex items-start gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl shadow-2xs">
                        <div class="p-1.5 rounded-lg bg-rose-100 text-rose-700 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 3h15.58a2 2 0 001.74-3l-7.82-14a2 2 0 00-3.42 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-rose-900">Overdue Tasks Alert</p>
                            <p class="text-xs text-rose-700 mt-0.5">You have {{ $overdueTasks }} {{ \Illuminate\Support\Str::plural('task', $overdueTasks) }} past the due date.</p>
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs">
                        <p class="font-bold text-rose-900 mb-1">Please check your input:</p>
                        <ul class="list-disc pl-5 space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @include('tasks.components.summary')
                @include('tasks.components.task-table')

            </div>
        </div>

        @include('tasks.components.modals.add')
        @include('tasks.components.modals.edit')
        @include('tasks.components.modals.detail')
        @include('tasks.components.modals.comments')
        @include('tasks.components.modals.status-note')
        @include('tasks.components.modals.delete')

    </div>
</x-app-layout>
