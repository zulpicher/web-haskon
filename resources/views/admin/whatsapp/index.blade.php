<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    WhatsApp Gateway
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Centralized NodeJS Baileys bot scanner and cross-module WhatsApp notification settings.
                </p>
            </div>

            <a
                href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-white border border-slate-200/90 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-700 transition"
            >
                Manage Employee WA Numbers &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            @include('admin.partials.subnav')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 haskon-card overflow-hidden">
                    <div class="h-1 w-full bg-gradient-to-r from-blue-600 via-indigo-500 to-sky-500"></div>
                    <div class="p-6 sm:p-8">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/80">
                            Phase 2 Ready &bull; NodeJS Baileys Service
                        </span>
                        <h3 class="mt-4 text-xl font-bold text-slate-900">
                            WhatsApp Bot Container Not Yet Attached
                        </h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            Employee WhatsApp number storage (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-800">users.phone</code>) and Admin Panel routing are now active. Next, we will attach the <code class="px-1.5 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-800">wa-service</code> Baileys Docker container so QR Code scanning, live connection status, and test messaging appear directly on this panel.
                        </p>
                    </div>
                </div>

                <div class="haskon-card p-6 bg-white">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Directory Readiness</p>
                    <p class="mt-2 text-3xl font-black text-emerald-600">
                        {{ $waStats['linked_users'] }}
                        <span class="text-base font-semibold text-slate-400">/ {{ $waStats['active_users'] }} active</span>
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Employees ready to receive WhatsApp alerts.</p>

                    @if ($waStats['missing_users']->count() > 0)
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <p class="text-xs font-bold text-amber-700 mb-2">
                                Missing WA Number ({{ $waStats['missing_users']->count() }}):
                            </p>
                            <ul class="space-y-1.5 max-h-40 overflow-y-auto text-xs text-slate-600">
                                @foreach ($waStats['missing_users'] as $missing)
                                    <li class="flex items-center justify-between gap-2">
                                        <span class="font-medium text-slate-800 truncate">{{ $missing->name }}</span>
                                        <span class="text-[11px] text-slate-400 truncate">{{ $missing->email }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
