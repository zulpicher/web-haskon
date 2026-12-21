<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function store(TransactionRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $user->transactions()->create($request->validated());

        return redirect()
            ->route('buku-kas.dashboard')
            ->with('success', 'Transaction added successfully.');
    }

    public function update(TransactionRequest $request, Transaction $transaction)
    {
        $this->authorizeTransaction();

        $transaction->update($request->validated());

        return redirect()
            ->route('buku-kas.dashboard')
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorizeTransaction();

        $transaction->delete();

        return redirect()
            ->route('buku-kas.dashboard')
            ->with('success', 'Transaction deleted successfully.');
    }

    private function authorizeTransaction(): void
    {
        /** @var User $user */
        $user = Auth::user();

        abort_unless(
            $user && $user->canAccessBukuKas(),
            403
        );
    }
}
