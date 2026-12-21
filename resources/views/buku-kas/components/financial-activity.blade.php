{{-- ================================================= --}}
{{-- FINANCIAL ACTIVITY (LINE CHART) --}}
{{-- ================================================= --}}

@php
    $now = now();
    $transactions = \App\Models\Transaction::where('created_at', '>=', $now->copy()->subYears(10))->get();

    $chartData = [
        'monthly' => ['labels' => [], 'income' => [], 'expense' => []],
        'yearly' => ['labels' => [], 'income' => [], 'expense' => []],
        'five_years' => ['labels' => [], 'income' => [], 'expense' => []],
        'ten_years' => ['labels' => [], 'income' => [], 'expense' => []],
    ];

    // --- This Month (Day 1 to End of Month) ---
    for ($i = 1; $i <= $now->daysInMonth; $i++) {
        $chartData['monthly']['labels'][] = (string) $i;
        $chartData['monthly']['income'][$i] = 0;
        $chartData['monthly']['expense'][$i] = 0;
    }

    // --- This Year (Jan - Dec) ---
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    foreach ($months as $k => $m) {
        $chartData['yearly']['labels'][] = $m;
        $chartData['yearly']['income'][$k + 1] = 0;
        $chartData['yearly']['expense'][$k + 1] = 0;
    }

    // --- Last 5 Years ---
    for ($i = 4; $i >= 0; $i--) {
        $year = $now->year - $i;
        $chartData['five_years']['labels'][] = (string) $year;
        $chartData['five_years']['income'][$year] = 0;
        $chartData['five_years']['expense'][$year] = 0;
    }

    // --- Last 10 Years ---
    for ($i = 9; $i >= 0; $i--) {
        $year = $now->year - $i;
        $chartData['ten_years']['labels'][] = (string) $year;
        $chartData['ten_years']['income'][$year] = 0;
        $chartData['ten_years']['expense'][$year] = 0;
    }

    foreach ($transactions as $t) {
        $amount = (float) $t->amount;
        $isIncome = in_array(strtolower($t->type), ['income', 'pemasukan', 'in']);
        $d = $t->created_at;

        if ($d->month === $now->month && $d->year === $now->year) {
            if ($isIncome) $chartData['monthly']['income'][$d->day] += $amount;
            else $chartData['monthly']['expense'][$d->day] += $amount;
        }

        if ($d->year === $now->year) {
            if ($isIncome) $chartData['yearly']['income'][$d->month] += $amount;
            else $chartData['yearly']['expense'][$d->month] += $amount;
        }

        if ($d->year >= $now->year - 4) {
            if ($isIncome) $chartData['five_years']['income'][$d->year] += $amount;
            else $chartData['five_years']['expense'][$d->year] += $amount;
        }

        if ($d->year >= $now->year - 9) {
            if ($isIncome) $chartData['ten_years']['income'][$d->year] += $amount;
            else $chartData['ten_years']['expense'][$d->year] += $amount;
        }
    }

    foreach (['monthly', 'yearly', 'five_years', 'ten_years'] as $period) {
        $chartData[$period]['income'] = array_values($chartData[$period]['income']);
        $chartData[$period]['expense'] = array_values($chartData[$period]['expense']);
    }
@endphp

@once
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endonce

<div x-data="financialLineChart(@js($chartData))" class="haskon-card bg-white border border-slate-200/90 overflow-hidden">

    {{-- Header & Dropdown Filter --}}
    <div class="border-b border-slate-200/80 bg-white px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shadow-2xs flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                </svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900 tracking-tight">Cash Flow Trend</h3>
                <p class="text-xs text-slate-500">Cash in vs. cash out comparison</p>
            </div>
        </div>

        {{-- Period Selector --}}
        <select
            x-model="period"
            @change="updateChart()"
            class="rounded-xl border-slate-300 text-xs font-semibold text-slate-700 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 cursor-pointer shadow-2xs py-2"
        >
            <option value="monthly">This Month (Daily)</option>
            <option value="yearly">This Year (Monthly)</option>
            <option value="five_years">Last 5 Years</option>
            <option value="ten_years">Last 10 Years</option>
        </select>
    </div>

    {{-- Canvas Area --}}
    <div class="p-5">
        <div class="relative w-full h-[320px]">
            <canvas id="financialChartCanvas"></canvas>
        </div>
    </div>
</div>

{{-- Alpine & Chart.js Logic --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('financialLineChart', (chartData) => ({
            period: 'monthly',
            data: chartData,
            chartInstance: null,

            init() {
                const ctx = document.getElementById('financialChartCanvas').getContext('2d');
                this.chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: this.getChartConfig(),
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#475569',
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    padding: 20
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.92)',
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) { label += ': '; }
                                        if (context.parsed.y !== null) {
                                            label += new Intl.NumberFormat('id-ID', {
                                                style: 'currency',
                                                currency: 'IDR',
                                                minimumFractionDigits: 0
                                            }).format(context.parsed.y);
                                        }
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: '#64748b' }
                            },
                            y: {
                                beginAtZero: true,
                                border: { dash: [4, 4] },
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    color: '#64748b',
                                    callback: function(value) {
                                        return new Intl.NumberFormat('en-US', {
                                            notation: "compact",
                                            compactDisplay: "short"
                                        }).format(value);
                                    }
                                }
                            }
                        }
                    }
                });
            },

            updateChart() {
                this.chartInstance.data = this.getChartConfig();
                this.chartInstance.update();
            },

            getChartConfig() {
                const currentData = this.data[this.period];
                return {
                    labels: currentData.labels,
                    datasets: [
                        {
                            label: 'Cash In',
                            data: currentData.income,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'Cash Out',
                            data: currentData.expense,
                            borderColor: '#e11d48',
                            backgroundColor: 'rgba(225, 29, 72, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }
                    ]
                };
            }
        }));
    });
</script>
