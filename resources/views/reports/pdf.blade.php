<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        .company {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #555;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 4px;
        }

        .period {
            text-align: center;
            margin-bottom: 16px;
            color: #444;
        }

        .opening {
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }

        .text-right {
            text-align: right;
        }

        .totals {
            margin-top: 16px;
        }

        .totals div {
            margin-bottom: 4px;
        }

        .warning {
            background: #fee2e2;
            color: #991b1b;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #fca5a5;
        }
    </style>
</head>

<body>

    <div class="company">PT HASKON CITRA PERDANA</div>
    <h2>CASH BOOK REPORT</h2>

    <div class="period">
        Period:
        {{ $report['start_date']->format('d/m/Y') }}
        &ndash;
        {{ $report['end_date']->format('d/m/Y') }}
    </div>

    {{-- Negative balance warning --}}
    @if ($report['is_negative'])
        <div class="warning">
            NOTICE: Closing balance for this period is below zero.
        </div>
    @endif

    {{-- Opening balance --}}
    <div class="opening">
        Opening Balance (as of {{ $report['start_date']->copy()->subDay()->format('d/m/Y') }}):
        <strong>
            Rp{{ number_format($report['opening_balance'], 0, ',', '.') }}
        </strong>
    </div>

    {{-- Transaction table --}}
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th class="text-right">Cash In</th>
                <th class="text-right">Cash Out</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($report['rows'] as $row)
                <tr>
                    <td>
                        {{ $row['date']->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $row['description'] }}
                    </td>

                    <td class="text-right">
                        @if ($row['income'] !== null)
                            Rp{{ number_format($row['income'], 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="text-right">
                        @if ($row['expense'] !== null)
                            Rp{{ number_format($row['expense'], 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="text-right">
                        Rp{{ number_format($row['balance'], 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">
                        No transactions recorded in this period.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="totals">
        <div>
            Total Cash In:
            <strong>
                Rp{{ number_format($report['total_income'], 0, ',', '.') }}
            </strong>
        </div>

        <div>
            Total Cash Out:
            <strong>
                Rp{{ number_format($report['total_expense'], 0, ',', '.') }}
            </strong>
        </div>

        <div>
            <strong>
                Closing Balance (as of {{ $report['end_date']->format('d/m/Y') }}):
                Rp{{ number_format($report['closing_balance'], 0, ',', '.') }}
            </strong>
        </div>
    </div>

</body>
</html>
