<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WhatsappLog;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WhatsAppGatewayController extends Controller
{
    public function __construct(
        private WhatsAppService $whatsApp
    ) {}

    public function index()
    {
        $gatewayStatus = $this->whatsApp->getStatus(4);

        $settings = [
            'whatsapp_enabled' => SystemSetting::getBool('whatsapp_enabled', true),
            'wa_notify_task_assigned' => SystemSetting::getBool('wa_notify_task_assigned', true),
            'wa_notify_task_status' => SystemSetting::getBool('wa_notify_task_status', true),
            'wa_notify_task_comment' => SystemSetting::getBool('wa_notify_task_comment', false),
        ];

        $linkedUsers = User::where('is_active', true)
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone']);

        $waStats = [
            'active_users' => User::where('is_active', true)->count(),
            'linked_users' => $linkedUsers->count(),
            'missing_users' => User::where('is_active', true)
                ->where(fn ($q) => $q->whereNull('phone')->orWhere('phone', ''))
                ->orderBy('name')
                ->get(['id', 'name', 'email']),
        ];

        $logs = WhatsappLog::query()
            ->latest()
            ->take(20)
            ->get();

        return view('admin.whatsapp.index', compact(
            'gatewayStatus',
            'settings',
            'linkedUsers',
            'waStats',
            'logs'
        ));
    }

    public function status(): JsonResponse
    {
        return response()->json($this->whatsApp->getStatus(4));
    }

    public function updateSettings(Request $request)
    {
        SystemSetting::setValue('whatsapp_enabled', $request->boolean('whatsapp_enabled'));
        SystemSetting::setValue('wa_notify_task_assigned', $request->boolean('wa_notify_task_assigned'));
        SystemSetting::setValue('wa_notify_task_status', $request->boolean('wa_notify_task_status'));
        SystemSetting::setValue('wa_notify_task_comment', $request->boolean('wa_notify_task_comment'));

        return redirect()
            ->route('admin.whatsapp.index')
            ->with('success', 'WhatsApp notification preferences saved.');
    }

    public function sendTest(Request $request)
    {
        $request->merge([
            'phone' => User::normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'string', 'regex:/^62[0-9]{8,15}$/'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'phone.required' => 'Please enter or select a target WhatsApp number.',
            'phone.regex' => 'Invalid WhatsApp number format. Use 08xxxxxxxxxx or 628xxxxxxxxxx.',
        ]);

        $matchedUser = User::where('phone', $validated['phone'])->first();

        $result = $this->whatsApp->sendMessage(
            phone: $validated['phone'],
            message: $validated['message']
        );

        WhatsappLog::record(
            phone: $validated['phone'],
            message: $validated['message'],
            status: ($result['ok'] ?? false) ? 'sent' : 'failed',
            module: 'Gateway Test',
            recipientName: $matchedUser?->name,
            errorMessage: $result['error'] ?? null,
        );

        if (! ($result['ok'] ?? false)) {
            return redirect()
                ->route('admin.whatsapp.index')
                ->withInput()
                ->withErrors([
                    'whatsapp' => $result['error'] ?? 'Failed to send test message.',
                ]);
        }

        return redirect()
            ->route('admin.whatsapp.index')
            ->with('success', 'Test message delivered to +' . $validated['phone'] . '.');
    }

    public function reconnect()
    {
        $result = $this->whatsApp->reconnect();

        if (! ($result['ok'] ?? false)) {
            return redirect()
                ->route('admin.whatsapp.index')
                ->withErrors(['whatsapp' => $result['error'] ?? 'Could not reconnect gateway.']);
        }

        return redirect()
            ->route('admin.whatsapp.index')
            ->with('success', 'Reconnecting WhatsApp service...');
    }

    public function logout()
    {
        $result = $this->whatsApp->logout();

        if (! ($result['ok'] ?? false)) {
            return redirect()
                ->route('admin.whatsapp.index')
                ->withErrors(['whatsapp' => $result['error'] ?? 'Could not disconnect session.']);
        }

        return redirect()
            ->route('admin.whatsapp.index')
            ->with('success', 'Bot session disconnected. Scan the new QR code below to link a number.');
    }

    public function clearLogs()
    {
        WhatsappLog::query()->delete();

        return redirect()
            ->route('admin.whatsapp.index')
            ->with('success', 'WhatsApp delivery logs cleared.');
    }
}
