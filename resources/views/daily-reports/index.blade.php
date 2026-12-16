<x-app-layout>
    @php
        $myTodayPayload = null;
        if ($myTodayReport) {
            $myTodayPayload = [
                'id' => $myTodayReport->id,
                'user_name' => Auth::user()->name,
                'groups' => Auth::user()->groups->pluck('name')->values()->all(),
                'report_date' => $myTodayReport->report_date->format('Y-m-d'),
                'date_formatted' => $myTodayReport->report_date->translatedFormat('d M Y'),
                'location' => $myTodayReport->location,
                'activities' => $myTodayReport->activities,
                'obstacles' => $myTodayReport->obstacles,
                'next_plan' => $myTodayReport->next_plan,
                'is_reviewed' => $myTodayReport->isReviewed(),
                'reviewer_name' => $myTodayReport->reviewer?->name,
                'reviewed_at_formatted' => $myTodayReport->reviewed_at?->format('d M Y, H:i'),
                'can_modify' => $myTodayReport->canBeModifiedBy(Auth::user()),
                'attachments' => $myTodayReport->attachments->map(fn ($att) => [
                    'id' => $att->id,
                    'name' => $att->file_name,
                    'url' => route('daily-reports.attachments.show', $att),
                    'download_url' => route('daily-reports.attachments.show', ['attachment' => $att->id, 'download' => 1]),
                ])->values()->all(),
            ];
        }
    @endphp

    <div
        x-data="dailyReport()"
        data-store-url="{{ route('daily-reports.store') }}"
        data-base-url="{{ url('/daily-reports') }}"
        data-today="{{ today()->toDateString() }}"
        data-today-tasks='@json($todayTasks)'
        data-has-errors="{{ $errors->any() && !old('_method') ? '1' : '0' }}"
        data-old-date="{{ old('report_date', today()->toDateString()) }}"
        data-old-location="{{ old('location') }}"
        data-old-activities="{{ old('activities') }}"
        data-old-obstacles="{{ old('obstacles') }}"
        data-old-next-plan="{{ old('next_plan') }}"
        @open-create-report.window="openCreate($event.detail?.date || null)"
        @open-edit-today.window='@if($myTodayPayload) openEdit(@json($myTodayPayload)) @endif'
    >
        <div class="-mt-6 bg-white border-b border-slate-200/80 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                            Daily Report
                        </h1>
                        <p class="mt-0.5 text-sm font-medium text-slate-500">
                            {{ Auth::user()->isAdmin() ? 'Pantau laporan kerja harian, kendala lapangan, dan dokumentasi seluruh tim.' : 'Catat progres pekerjaan harian, kendala, dan rencana kerja Anda.' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        @if ($myTodayPayload && $myTodayPayload['can_modify'])
                            <button
                                type="button"
                                @click='openEdit(@json($myTodayPayload))'
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-blue-50 text-blue-700 border border-blue-200/90 hover:bg-blue-100 transition shadow-2xs cursor-pointer"
                            >
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit Laporan Hari Ini
                            </button>
                        @endif

                        <button
                            type="button"
                            @click="openCreate('{{ $myTodayReport ? today()->subDay()->toDateString() : today()->toDateString() }}')"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-blue-600 border border-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition shadow-xs shadow-blue-600/20 cursor-pointer"
                        >
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                            {{ $myTodayReport ? 'Input Laporan H-1' : 'Tulis Laporan Hari Ini' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-6 pb-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Flash Success --}}
                @if (session('success'))
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800 shadow-2xs">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <p class="font-bold text-rose-900">Gagal menyimpan laporan:</p>
                                <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Summary Cards --}}
                @include('daily-reports.components.summary')

                {{-- Daftar Laporan + Filter --}}
                @include('daily-reports.components.report-table')

            </div>
        </div>

        {{-- Modals --}}
        @include('daily-reports.components.modals.form')
        @include('daily-reports.components.modals.detail')
        @include('daily-reports.components.modals.delete')
    </div>
</x-app-layout>
