<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryCoa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $now = now();
        $year = $now->year;
        $month = $now->month;

        $categories = CategoryCoa::with([
            'chartOfAccounts.transactions' => function ($query) use ($year) {
                $query->whereYear('date', $year);
            },
        ])->get();

        $monthlyIncome = array_fill(1, 12, 0);
        $monthlyExpense = array_fill(1, 12, 0);

        $thisMonthIncome = 0;
        $thisMonthExpense = 0;

        foreach ($categories as $category) {
            $totalCreditAllYear = 0;
            $totalDebitAllYear = 0;
            $perMonth = [];

            foreach ($category->chartOfAccounts as $account) {
                foreach ($account->transactions as $transaction) {
                    $m = (int) $transaction->date->format('n');

                    $perMonth[$m]['credit'] = ($perMonth[$m]['credit'] ?? 0) + $transaction->credit;
                    $perMonth[$m]['debit'] = ($perMonth[$m]['debit'] ?? 0) + $transaction->debit;

                    $totalCreditAllYear += $transaction->credit;
                    $totalDebitAllYear += $transaction->debit;
                }
            }

            if ($totalCreditAllYear === 0 && $totalDebitAllYear === 0) {
                continue;
            }

            $isIncome = $totalCreditAllYear >= $totalDebitAllYear;

            foreach ($perMonth as $m => $val) {
                $net = $isIncome
                    ? ($val['credit'] ?? 0) - ($val['debit'] ?? 0)
                    : ($val['debit'] ?? 0) - ($val['credit'] ?? 0);

                if ($isIncome) {
                    $monthlyIncome[$m] += $net;
                    if ($m === $month) {
                        $thisMonthIncome += $net;
                    }
                } else {
                    $monthlyExpense[$m] += $net;
                    if ($m === $month) {
                        $thisMonthExpense += $net;
                    }
                }
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'Dashboard summary retrieved successfully.',
            'data' => [
                'this_month' => [
                    'month' => $now->format('F Y'),
                    'income' => $thisMonthIncome,
                    'expense' => $thisMonthExpense,
                    'net' => $thisMonthIncome - $thisMonthExpense,
                ],
                'this_year' => [
                    'year' => $year,
                    'labels' => array_map(fn($m) => date('M', mktime(0, 0, 0, $m, 1)), range(1, 12)),
                    'income' => array_values($monthlyIncome),
                    'expense' => array_values($monthlyExpense),
                ],
            ],
        ]);
    }
}
