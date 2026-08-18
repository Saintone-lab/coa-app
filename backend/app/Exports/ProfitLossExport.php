<?php

namespace App\Exports;

use App\Models\CategoryCoa;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProfitLossExport implements FromArray, WithStyles, WithColumnWidths
{
    protected int $year;
    protected array $months;
    protected array $reportData;

    public function __construct(int $year, array $reportData)
    {
        $this->year = $year;
        $this->reportData = $reportData;

        $this->months = [];
        for ($m = 1; $m <= 12; $m++) {
            $this->months[] = sprintf('%s-%02d', $year, $m);
        }
    }

    public function array(): array
    {
        $rows = [];

        // Header Title
        $rows[] = ["Profit/Loss Report - {$this->year}"];
        $rows[] = [];

        // Header Months
        $rows[] = array_merge(['Category'], $this->months);

        // ===== INCOME =====
        $rows[] = ['INCOME'];
        foreach ($this->reportData['income'] as $item) {
            $rows[] = array_merge([$item['category']], array_values($item['amounts']));
        }
        $rows[] = array_merge(['Total Income'], array_values($this->reportData['total_income']));

        $rows[] = []; 

        // ===== EXPENSE =====
        $rows[] = ['EXPENSE'];
        foreach ($this->reportData['expense'] as $item) {
            $rows[] = array_merge([$item['category']], array_values($item['amounts']));
        }
        $rows[] = array_merge(['Total Expense'], array_values($this->reportData['total_expense']));

        $rows[] = [];

        // ===== NET INCOME =====
        $rows[] = array_merge(['Net Income'], array_values($this->reportData['net_income']));

        return $rows;
    }

    // Styling
    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:M1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $sheet->getStyle('A3:M3')->getFont()->setBold(true);
        $sheet->getStyle('A3:M3')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('FFFF00');

        $lastRow = $sheet->getHighestRow();
        for ($row = 1; $row <= $lastRow; $row++) {
            $cellValue = $sheet->getCell("A{$row}")->getValue();
            if (in_array($cellValue, ['INCOME', 'EXPENSE', 'Total Income', 'Total Expense', 'Net Income'])) {
                $sheet->getStyle("A{$row}:M{$row}")->getFont()->setBold(true);
            }
        }

        return [];
    }

    /**
     * Atur lebar kolom biar tidak kepotong
     */
    public function columnWidths(): array
    {
        return [
            'A' => 22,
        ];
    }
}