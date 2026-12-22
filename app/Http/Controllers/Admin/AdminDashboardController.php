<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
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
        ];

        $recentUsers = User::with('groups:id,name')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.index', compact('stats', 'recentUsers'));
    }

    public function whatsappPlaceholder()
    {
        $waStats = [
            'active_users' => User::where('is_active', true)->count(),
            'linked_users' => User::where('is_active', true)
                ->whereNotNull('phone')
                ->where('phone', '!=', '')
                ->count(),
            'missing_users' => User::where('is_active', true)
                ->where(fn ($q) => $q->whereNull('phone')->orWhere('phone', ''))
                ->orderBy('name')
                ->get(['id', 'name', 'email']),
        ];

        return view('admin.whatsapp.index', compact('waStats'));
    }
}
