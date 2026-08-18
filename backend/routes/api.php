<?php

use App\Http\Controllers\Api\CategoryCoaController;
use App\Http\Controllers\Api\ChartOfAccountController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProfitLossReportController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryCoaController::class)->parameters([
    'categories' => 'categoryCoa',
]);
Route::apiResource('chart-of-accounts', ChartOfAccountController::class)->parameters([
    'chart-of-accounts' => 'chartOfAccount',
]);
Route::apiResource('transactions', TransactionController::class);
Route::get('profit-loss-reports', [ProfitLossReportController::class, 'index']);
Route::get('profit-loss-reports/export', [ProfitLossReportController::class, 'export']);
Route::get('dashboard', [DashboardController::class, 'index']);