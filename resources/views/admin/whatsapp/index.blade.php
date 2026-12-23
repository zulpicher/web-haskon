<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    WhatsApp Gateway
                </h2>
                <p class="mt-0.5 text-sm font-medium text-slate-500">
                    Centralized NodeJS Baileys bot scanner, notification switches, and delivery logs.
                </p>
            </div>

            <a
                href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-white border border-slate-200/90 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-700 shadow-2xs transition"
            >
                Manage Employee WA Numbers &rarr;
            </a>
        </div>
    </x-slot>

    <div
        x-data="{
            status: @js($gatewayStatus),
            polling: null,
            testPhone: @js(old('phone', '')),
            testMessage: @js(old('message', "*HASKON — Gateway Test*\n\nHello! Your WhatsApp Gateway (NodeJS Baileys) is connected and ready to deliver cross-module notifications.")),
            init() {
                this.polling = setInterval(() => this.refreshStatus(), 3500);
            },
            async refreshStatus() {
                try {
                    const res = await fetch('{{ route('admin.whatsapp.status') }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (res.ok) {
                        this.status = await res.json();
                    }
                } catch (e) {
                    // Keep last state on transient browser fetch error
                }
            },
            pickEmployeePhone(event) {
                const val = event.target.value;
                if (val) {
                    this.testPhone = val;
                }
            }
        }"
        class="py-4"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            @include('admin.partials.subnav')

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-2xs">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs">
                    <ul class="list-disc space-y-0.5 pl-5 text-xs font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Top Row: Bot Connection & QR Scanner + Preferences & Test Message --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- LEFT (7 cols): LIVE CONNECTION & QR SCANNER --}}
                <div class="lg:col-span-7 haskon-card overflow-hidden flex flex-col justify-between">
                    <div>

                        <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Bot Connection & QR Scanner</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Live status refreshes automatically every 3.5 seconds.</p>
                            </div>

                            {{-- Live Dynamic Badge --}}
                            <div>
                                <template x-if="status.state === 'connected'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Connected
                                    </span>
                                </template>

                                <template x-if="status.state === 'qr_ready'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span>
                                        Waiting for QR Scan
                                    </span>
                                </template>

                                <template x-if="status.state === 'starting' || status.state === 'connecting'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                        Connecting...
                                    </span>
                                </template>

                                <template x-if="status.state === 'disconnected' || status.state === 'unreachable'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                        Offline
                                    </span>
                                </template>
                            </div>
                        </div>

                        <div class="p-6">
                            {{-- STATE 1: CONNECTED --}}
                            <template x-if="status.state === 'connected'">
                                <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-6">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/20 shrink-0">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Active Office Bot Session</p>
                                            <p class="mt-1 text-xl font-black text-slate-900" x-text="status.user?.phone ? '+' + status.user.phone : 'Linked Device'"></p>
                                            <p class="mt-0.5 text-xs text-slate-600">
                                                Profile: <strong x-text="status.user?.name || 'HASKON Bot'"></strong>
                                                <template x-if="status.queue_size > 0">
                                                    <span class="ml-2 px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 font-semibold" x-text="status.queue_size + ' in anti-spam queue'"></span>
                                                </template>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-5 pt-4 border-t border-emerald-200/70 text-xs text-slate-600 leading-relaxed">
                                        Session credentials are saved in the <code class="px-1.5 py-0.5 rounded bg-white border border-emerald-200 text-slate-800 font-semibold">haskon_wa_auth</code> Docker volume and reconnect automatically on server restart. Use a dedicated office number with anti-spam throttling enabled.
                                    </div>
                                </div>
                            </template>

                            {{-- STATE 2: QR CODE READY --}}
                            <template x-if="status.state === 'qr_ready' && status.qr">
                                <div class="flex flex-col sm:flex-row items-center gap-6">
                                    <div class="p-3.5 rounded-2xl bg-white border-2 border-blue-200 shadow-md shadow-blue-900/5 shrink-0">
                                        <img :src="status.qr" alt="WhatsApp QR Code" class="w-56 h-56 object-contain rounded-lg">
                                    </div>

                                    <div class="space-y-3 text-left">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200/80">
                                            Pair Dedicated Bot Number
                                        </span>
                                        <h4 class="text-base font-bold text-slate-900">Scan QR Code with WhatsApp</h4>
                                        <ol class="list-decimal list-inside space-y-1.5 text-xs text-slate-600 leading-relaxed">
                                            <li>Open <strong>WhatsApp</strong> on the dedicated office bot phone.</li>
                                            <li>Tap <strong>Menu (&vellip;)</strong> or <strong>Settings</strong> &rarr; <strong>Linked Devices</strong>.</li>
                                            <li>Tap <strong>Link a Device</strong> and point the camera at this QR code.</li>
                                        </ol>
                                        <p class="text-[11px] text-slate-400">
                                            QR rotates automatically every ~20 seconds. Once scanned, this panel updates automatically.
                                        </p>
                                    </div>
                                </div>
                            </template>

                            {{-- STATE 3: STARTING / PAIRING --}}
                            <template x-if="(status.state === 'starting' || status.state === 'connecting') && !status.qr">
                                <div class="py-10 text-center space-y-3">
                                    <div class="mx-auto w-12 h-12 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center">
                                        <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-bold text-slate-900">Initializing WhatsApp Session...</p>
                                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                                        Connecting to WhatsApp Multi-Device server. A QR code or active session will appear automatically in a few seconds.
                                    </p>
                                </div>
                            </template>

                            {{-- STATE 4: UNREACHABLE / DISCONNECTED --}}
                            <template x-if="status.state === 'unreachable' || status.state === 'disconnected'">
                                <div class="rounded-2xl border border-rose-200 bg-rose-50/60 p-6 text-center space-y-2">
                                    <p class="text-sm font-bold text-rose-900">WhatsApp Service Offline</p>
                                    <p class="text-xs text-rose-700" x-text="status.last_error || 'Container haskon_wa is currently not reachable.'"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Footer Controls: Refresh / Reconnect / Disconnect --}}
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                        <div class="text-xs text-slate-500">
                            Ready directory: <strong class="text-slate-800">{{ $waStats['linked_users'] }}/{{ $waStats['active_users'] }}</strong> active employees with WA
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('admin.whatsapp.reconnect') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                                >
                                    Reconnect
                                </button>
                            </form>

                            <form
                                method="POST"
                                action="{{ route('admin.whatsapp.logout') }}"
                                onsubmit="return confirm('Disconnect current bot session and generate a brand-new QR code?');"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-600 hover:text-white transition cursor-pointer"
                                >
                                    Reset / Change Bot Number
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- RIGHT (5 cols): MASTER SWITCH & TEST MESSAGE --}}
                <div class="lg:col-span-5 space-y-6">

                    {{-- Card A: Cross-Module Notification Preferences --}}
                    <div class="haskon-card p-6 bg-white">
                        <h3 class="text-base font-bold text-slate-900">Notification Controls</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pause or configure automated WhatsApp alerts across modules.</p>

                        <form method="POST" action="{{ route('admin.whatsapp.settings.update') }}" class="mt-4 space-y-4">
                            @csrf

                            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-blue-200/80 haskon-gradient-soft cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="whatsapp_enabled"
                                    value="1"
                                    {{ $settings['whatsapp_enabled'] ? 'checked' : '' }}
                                    class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 h-4 w-4"
                                >
                                <div>
                                    <span class="block text-xs font-bold text-slate-900">Enable Outgoing WhatsApp Gateway</span>
                                    <span class="block text-[11px] text-slate-600 mt-0.5">Master switch for all modules (Task, Daily Report, future Inventory).</span>
                                </div>
                            </label>

                            <div class="space-y-2 pt-1">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Task Management Triggers</p>

                                <label class="flex items-center gap-2.5 text-xs font-medium text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="wa_notify_task_assigned" value="1" {{ $settings['wa_notify_task_assigned'] ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>New task assigned to employee</span>
                                </label>

                                <label class="flex items-center gap-2.5 text-xs font-medium text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="wa_notify_task_status" value="1" {{ $settings['wa_notify_task_status'] ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>Task status updated (In Progress / Completed / Cancelled)</span>
                                </label>

                                <label class="flex items-center gap-2.5 text-xs font-medium text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="wa_notify_task_comment" value="1" {{ $settings['wa_notify_task_comment'] ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span>New discussion comments & file uploads</span>
                                </label>
                            </div>

                            <div class="pt-2 flex justify-end">
                                <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-blue-700 shadow-xs shadow-blue-600/20 transition cursor-pointer">
                                    Save Preferences
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Card B: Send Test Message --}}
                    <div class="haskon-card p-6 bg-white">
                        <h3 class="text-base font-bold text-slate-900">Send Test Message</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Verify delivery directly to an employee or custom number.</p>

                        <form method="POST" action="{{ route('admin.whatsapp.test') }}" class="mt-4 space-y-3.5">
                            @csrf

                            @if ($linkedUsers->count() > 0)
                                <div>
                                    <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Quick Pick Employee</label>
                                    <select
                                        @change="pickEmployeePhone($event)"
                                        class="w-full rounded-xl border-slate-300 text-xs text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                    >
                                        <option value="">Choose employee to prefill number...</option>
                                        @foreach ($linkedUsers as $emp)
                                            <option value="{{ $emp->phone }}">{{ $emp->name }} (+{{ $emp->phone }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Target WhatsApp Number</label>
                                <input
                                    type="text"
                                    name="phone"
                                    x-model="testPhone"
                                    required
                                    placeholder="081234567890 or 6281234567890"
                                    class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Message</label>
                                <textarea
                                    name="message"
                                    rows="3"
                                    x-model="testMessage"
                                    required
                                    class="w-full rounded-xl border-slate-300 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                                ></textarea>
                            </div>

                            <div class="pt-1 flex justify-end">
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-emerald-700 shadow-xs transition cursor-pointer"
                                >
                                    Send Test WA
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            {{-- Missing WA Numbers Warning (If any active employees don't have a phone number yet) --}}
            @if ($waStats['missing_users']->count() > 0)
                <div class="rounded-xl border border-amber-200 bg-amber-50/70 px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-amber-900">
                            {{ $waStats['missing_users']->count() }} active {{ \Illuminate\Support\Str::plural('account', $waStats['missing_users']->count()) }} still have no WhatsApp number:
                        </p>
                        <p class="text-xs text-amber-800 mt-0.5">
                            {{ $waStats['missing_users']->pluck('name')->join(', ') }}
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.users.index', ['wa' => 'missing', 'status' => 'active']) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-white border border-amber-300 px-3.5 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100 transition shrink-0"
                    >
                        Fill Numbers &rarr;
                    </a>
                </div>
            @endif

            {{-- Recent Outgoing WhatsApp Delivery Logs --}}
            <div class="haskon-card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200/80 bg-white flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Recent Outgoing Delivery Logs</h3>
                        <p class="text-xs text-slate-500">Latest 20 background and test deliveries across all modules.</p>
                    </div>

                    @if ($logs->count() > 0)
                        <form
                            method="POST"
                            action="{{ route('admin.whatsapp.logs.clear') }}"
                            onsubmit="return confirm('Clear all delivery history logs?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition cursor-pointer">
                                Clear Logs
                            </button>
                        </form>
                    @endif
                </div>

                @if ($logs->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200/80">
                            <thead class="bg-slate-50/90">
                                <tr>
                                    <th class="px-6 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Time</th>
                                    <th class="px-6 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Recipient</th>
                                    <th class="px-6 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Module</th>
                                    <th class="px-6 py-3 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                                    <th class="px-6 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Message / Info</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white text-xs">
                                @foreach ($logs as $log)
                                    <tr class="hover:bg-blue-50/20">
                                        <td class="whitespace-nowrap px-6 py-3.5 text-slate-500">
                                            {{ $log->created_at->format('d M Y, H:i:s') }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5">
                                            <p class="font-bold text-slate-900">{{ $log->recipient_name ?: 'Custom Number' }}</p>
                                            <p class="text-slate-500">+{{ ltrim($log->phone, '+') }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5">
                                            <span class="px-2.5 py-0.5 rounded-md font-semibold bg-blue-50 text-blue-700 border border-blue-200/70">
                                                {{ $log->module }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                            @if ($log->status === 'sent')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                    Sent
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-rose-50 text-rose-700 border border-rose-200/80">
                                                    Failed
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3.5 max-w-md">
                                            <p class="truncate text-slate-700" title="{{ $log->message }}">
                                                {{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $log->message), 90) }}
                                            </p>
                                            @if ($log->error_message)
                                                <p class="mt-0.5 text-rose-600 font-medium">{{ $log->error_message }}</p>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center text-xs text-slate-500">
                        No outgoing WhatsApp messages recorded yet. Scan the QR code above and send a test message!
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
