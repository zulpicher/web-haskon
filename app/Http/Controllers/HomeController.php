<?php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use App\Models\Group;
use App\Models\Task;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CashBalanceService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct(
        private CashBalanceService $balanceService
    ) {}

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // 1. Cash Book Summary (Only computed for Accountant & Admin)
        $bukuKasSummary = null;

        if ($user->canAccessBukuKas()) {
            $bukuKasSummary = [
                'balance' => $this->balanceService->getCurrentBalance(),
                'income' => Transaction::where('type', 'income')
                    ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
                    ->sum('amount'),
                'expense' => Transaction::where('type', 'expense')
                    ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
                    ->sum('amount'),
            ];
        }

        // 2. Task Management Summary
        $taskBaseQuery = Task::query();

        if (! $user->isAdmin()) {
            $taskBaseQuery->whereHas('assignees', fn (Builder $q) => $q->where('users.id', $user->id));
        }

        $taskSummary = [
            'is_admin' => $user->isAdmin(),
            'active' => (clone $taskBaseQuery)->whereIn('status', ['todo', 'in_progress'])->count(),
            'in_progress' => (clone $taskBaseQuery)->where('status', 'in_progress')->count(),
            'completed' => (clone $taskBaseQuery)->where('status', 'completed')->count(),
            'overdue' => (clone $taskBaseQuery)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', today())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count(),
        ];

        // 3. Daily Report Summary
        if ($user->isAdmin()) {
            $employeeCount = User::where('is_active', true)->where('role', '!=', 'admin')->count();
            if ($employeeCount === 0) {
                $employeeCount = User::where('is_active', true)->count();
            }

            $dailyReportSummary = [
                'is_admin' => true,
                'today_submitted' => DailyReport::whereDate('report_date', today())->count(),
                'total_employees' => $employeeCount,
                'unreviewed' => DailyReport::whereNull('reviewed_at')->count(),
                'monthly_total' => DailyReport::whereBetween('report_date', [$startOfMonth, $endOfMonth])->count(),
            ];
        } else {
            $dailyReportSummary = [
                'is_admin' => false,
                'has_reported_today' => DailyReport::where('user_id', $user->id)
                    ->whereDate('report_date', today())
                    ->exists(),
                'monthly_total' => DailyReport::where('user_id', $user->id)
                    ->whereBetween('report_date', [$startOfMonth, $endOfMonth])
                    ->count(),
                'reviewed_total' => DailyReport::where('user_id', $user->id)
                    ->whereBetween('report_date', [$startOfMonth, $endOfMonth])
                    ->whereNotNull('reviewed_at')
                    ->count(),
            ];
        }

        // 4. Admin Panel Summary (Only computed for Admin)
        $adminSummary = null;

        if ($user->isAdmin()) {
            $adminSummary = [
                'active_users' => User::where('is_active', true)->count(),
                'total_users' => User::count(),
                'wa_linked' => User::where('is_active', true)
                    ->whereNotNull('phone')
                    ->where('phone', '!=', '')
                    ->count(),
                'total_groups' => Group::count(),
            ];
        }

        return view('home', compact('bukuKasSummary', 'taskSummary', 'dailyReportSummary', 'adminSummary'));
    }
}
