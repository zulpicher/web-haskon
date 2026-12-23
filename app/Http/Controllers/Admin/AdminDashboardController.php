<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\WhatsAppService;

class AdminDashboardController extends Controller
{
    public function index(WhatsAppService $whatsApp)
    {
        $waStatus = $whatsApp->getStatus(2);

        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'wa_linked_users' => User::where('is_active', true)
                ->whereNotNull('phone')
                ->where('phone', '!=', '')
                ->count(),
            'wa_missing_users' => User::where('is_active', true)
                ->where(fn ($q) => $q->whereNull('phone')->orWhere('phone', ''))
                ->count(),
            'total_groups' => Group::count(),
            'accountant_members' => User::where('is_active', true)
                ->whereHas('groups', fn ($q) => $q->where('name', Group::ACCOUNTANT))
                ->count(),
            'wa_connected' => (bool) ($waStatus['connected'] ?? false),
            'wa_bot_phone' => $waStatus['user']['phone'] ?? null,
            'wa_enabled' => SystemSetting::getBool('whatsapp_enabled', true),
        ];

        $recentUsers = User::with('groups:id,name')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.index', compact('stats', 'recentUsers'));
    }
}
