{{-- ========================================================= --}}
{{-- TRANSACTION HISTORY MODAL --}}
{{-- ========================================================= --}}

<div
    x-cloak
    x-show="modal === 'history'"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6"
>
    {{-- Overlay --}}
    <div
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"
        @click="closeModal()"
    ></div>

    {{-- Modal --}}
    <div
        x-show="modal === 'history'"
        x-transition
        class="relative z-10 flex max-h-[92vh] w-full max-w-6xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
    >
        {{-- HEADER --}}
        <div class="flex-shrink-0 border-b border-slate-200/80 bg-slate-50/50 px-5 py-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">
                        Transaction History
                    </h3>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Complete list of all cash in and cash out entries.
                    </p>
                </div>

                <button
                    type="button"
                    @click="closeModal()"
                    class="inline-flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-200/60 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/25 cursor-pointer"
                    aria-label="Close modal"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- FILTER --}}
            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <label class="sr-only">Search transactions</label>
                    <input
                        type="search"
                        x-model="historySearch"
                        placeholder="Search description..."
                        class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                <div>
                    <label class="sr-only">Transaction type</label>
                    <select
                        x-model="historyType"
                        class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                        <option value="">All Types</option>
                        <option value="income">Cash In</option>
                        <option value="expense">Cash Out</option>
                    </select>
                </div>

                <div>
                    <label class="sr-only">Start date</label>
                    <input
                        type="date"
                        x-model="historyStartDate"
                        class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                <div>
                    <label class="sr-only">End date</label>
                    <input
                        type="date"
                        x-model="historyEndDate"
                        class="w-full rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-2xs focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="flex-1 overflow-auto">
            @if ($allTransactions->count() > 0)
                <table class="min-w-full divide-y divide-slate-200/80">
                    <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-xs border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                Date
                            </th>
                            <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                Description
                            </th>
                            <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                Type
                            </th>
                            <th class="px-5 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                Amount
                            </th>
                            <th class="px-5 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($allTransactions as $transaction)
                            @php
                                $historyData = [
                                    'id' => $transaction->id,
                                    'date' => $transaction->transaction_date->format('Y-m-d'),
                                    'dateFormatted' => $transaction->transaction_date->format('d/m/Y'),
                                    'type' => $transaction->type,
                                    'typeLabel' => $transaction->type === 'income'
                                        ? 'Cash In'
                                        : 'Cash Out',
                                    'description' => $transaction->description,
                                    'amount' => (string) $transaction->amount,
                                    'amountFormatted' => 'Rp' . number_format($transaction->amount, 0, ',', '.'),
                                    'created' => $transaction->created_at->format('d/m/Y H:i'),
                                    'updated' => $transaction->updated_at->format('d/m/Y H:i'),
                                ];
                            @endphp

                            <tr
                                x-data="{
                                    transactionDate: '{{ $transaction->transaction_date->format('Y-m-d') }}',
                                    transactionType: '{{ $transaction->type }}',
                                    transactionDescription: @js(strtolower($transaction->description))
                                }"
                                x-show="
                                    (historySearch === '' || transactionDescription.includes(historySearch.toLowerCase())) &&
                                    (historyType === '' || transactionType === historyType) &&
                                    (historyStartDate === '' || transactionDate >= historyStartDate) &&
                                    (historyEndDate === '' || transactionDate <= historyEndDate)
                                "
                                class="transition hover:bg-blue-50/30"
                            >
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-slate-500">
                                    {{ $transaction->transaction_date->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-3.5 text-sm font-medium text-slate-900">
                                    {{ $transaction->description }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-3.5">
                                    @if ($transaction->type === 'income')
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Cash In
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200/80 bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Cash Out
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-3.5 text-right text-sm font-bold {{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}
                                    Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="openDetail(@js($historyData))"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200/90 bg-white text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/25 cursor-pointer"
                                            title="Details"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="openEdit(@js($historyData))"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200/90 bg-white text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500/25 cursor-pointer"
                                            title="Edit"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="openDelete(@js($historyData))"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200/90 bg-rose-50 text-rose-600 transition hover:bg-rose-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-rose-500 cursor-pointer"
                                            title="Delete"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h8" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="py-12 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600 border border-blue-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <p class="mt-3 text-sm font-medium text-slate-500">
                        No transactions recorded yet.
                    </p>
                </div>
            @endif
        </div>

        {{-- FOOTER --}}
        <div class="flex flex-shrink-0 items-center justify-between gap-4 border-t border-slate-200/80 bg-slate-50/40 px-5 py-3">
            <p class="text-xs font-medium text-slate-500">
                Total <strong class="text-slate-800">{{ $allTransactions->count() }}</strong> {{ \Illuminate\Support\Str::plural('transaction', $allTransactions->count()) }}
            </p>

            <button
                type="button"
                @click="resetHistory()"
                class="rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/25 cursor-pointer"
            >
                Reset Filters
            </button>
        </div>
    </div>
</div>
