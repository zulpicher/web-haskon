<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionReportExport implements FromArray, WithHeadings, WithStyles
{
    public function __construct(
        private array $report
    ) {}

    public function headings(): array
    {
        return [
            'No',
            'Date',
            'Description',
            'Cash In',
            'Cash Out',
            'Balance',
        ];
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->report['rows'] as $i => $row) {
            $rows[] = [
                $i + 1,
                $row['date']->format('d/m/Y'),
                $row['description'],
                $row['income'] !== null ? $row['income'] : '',
                $row['expense'] !== null ? $row['expense'] : '',
                $row['balance'],
            ];
        }

        $rows[] = ['', '', '', '', '', ''];

        $rows[] = [
            '',
            '',
            'Opening Balance',
            '',
            '',
            $this->report['opening_balance'],
        ];

        $rows[] = [
            '',
            '',
            'Total Cash In',
            $this->report['total_income'],
            '',
            '',
        ];

        $rows[] = [
            '',
            '',
            'Total Cash Out',
            '',
            $this->report['total_expense'],
            '',
        ];

        $rows[] = [
            '',
            '',
            'Closing Balance',
            '',
            '',
            $this->report['closing_balance'],
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}
