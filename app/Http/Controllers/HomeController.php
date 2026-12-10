<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Transaction;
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

        // 1. Ringkasan Buku Kas (Hanya dihitung jika user punya akses Finance / Admin)
        $bukuKasSummary = null;

        if ($user->canAccessBukuKas()) {
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();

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

        // 2. Ringkasan Task Management (Admin: seluruh perusahaan, User biasa: hanya Tugas Masuk miliknya)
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

        return view('home', compact('bukuKasSummary', 'taskSummary'));
    }
}