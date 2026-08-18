<?php

namespace App\Http\Controllers\Api;

use App\Exports\ProfitLossExport;
use App\Http\Controllers\Controller;
use App\Models\CategoryCoa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfitLossReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $year = (int) $request->query('year', now()->year);
        $reportData = $this->generateReportData($year);

        return response()->json([
            'success' => true,
            'message' => 'Profit/Loss report generated successfully.',
            'data'    => array_merge(['year' => $year], $reportData),
        ]);
    }
    public function export(Request $request): BinaryFileResponse
    {
        $year = (int) $request->query('year', now()->year);
        $reportData = $this->generateReportData($year);

        $fileName = "profit-loss-report-{$year}.xlsx";

        return Excel::download(new ProfitLossExport($year, $reportData), $fileName);
    }
    public function generateReportData(int $year): array
    {
        $categories = CategoryCoa::with([
            'chartOfAccounts.transactions' => function ($query) use ($year) {
                $query->whereYear('date', $year);
            },
        ])->get();

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = sprintf('%s-%02d', $year, $m);
        }

        $report = [
            'income'  => [],
            'expense' => [],
        ];

        $totalIncomePerMonth  = array_fill_keys($months, 0);
        $totalExpensePerMonth = array_fill_keys($months, 0);

        foreach ($categories as $category) {
            $creditPerMonth = array_fill_keys($months, 0);
            $debitPerMonth  = array_fill_keys($months, 0);
            $totalCredit    = 0;
            $totalDebit     = 0;

            foreach ($category->chartOfAccounts as $account) {
                foreach ($account->transactions as $transaction) {
                    $monthKey = $transaction->date->format('Y-m');

                    if (!isset($creditPerMonth[$monthKey])) {
                        continue;
                    }

                    $creditPerMonth[$monthKey] += $transaction->credit;
                    $debitPerMonth[$monthKey]  += $transaction->debit;
                    $totalCredit += $transaction->credit;
                    $totalDebit  += $transaction->debit;
                }
            }

            if ($totalCredit === 0 && $totalDebit === 0) {
                continue;
            }

            $isIncome = $totalCredit >= $totalDebit;

            $amountPerMonth = [];
            foreach ($months as $month) {
                $amountPerMonth[$month] = $isIncome
                    ? $creditPerMonth[$month] - $debitPerMonth[$month]
                    : $debitPerMonth[$month] - $creditPerMonth[$month];
            }

            $categoryRow = [
                'category' => $category->name,
                'amounts'  => $amountPerMonth,
            ];

            if ($isIncome) {
                $report['income'][] = $categoryRow;
                foreach ($amountPerMonth as $month => $amount) {
                    $totalIncomePerMonth[$month] += $amount;
                }
            } else {
                $report['expense'][] = $categoryRow;
                foreach ($amountPerMonth as $month => $amount) {
                    $totalExpensePerMonth[$month] += $amount;
                }
            }
        }

        $netIncomePerMonth = [];
        foreach ($months as $month) {
            $netIncomePerMonth[$month] = $totalIncomePerMonth[$month] - $totalExpensePerMonth[$month];
        }

        return [
            'income'        => $report['income'],
            'expense'       => $report['expense'],
            'total_income'  => $totalIncomePerMonth,
            'total_expense' => $totalExpensePerMonth,
            'net_income'    => $netIncomePerMonth,
        ];
    }
}
