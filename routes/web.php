<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StatementController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| مسارات تسجيل الدخول / الخروج
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| مسارات محمية (تتطلب تسجيل دخول)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // الزبائن (Resource Controller كامل)
    Route::resource('customers', CustomerController::class);
    Route::get('customers-trashed/list', [CustomerController::class, 'trashed'])->name('customers.trashed');
    Route::post('customers/{id}/restore', [CustomerController::class, 'restore'])->name('customers.restore');

    // كشف الحساب
    Route::get('customers/{customer}/statement', [StatementController::class, 'show'])->name('customers.statement');
    Route::get('customers/{customer}/statement/pdf', [StatementController::class, 'pdf'])->name('customers.statement.pdf');
    Route::get('customers/{customer}/statement/excel', [StatementController::class, 'excel'])->name('customers.statement.excel');

    // الحركات اليومية (توريد الهواتف)
    Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::put('transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    // دفعات السداد
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::put('payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    // التقارير
    Route::get('reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('reports/customers', [ReportController::class, 'byCustomer'])->name('reports.customers');

    // سجل العمليات (Admin فقط)
    Route::get('audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index')
        ->middleware('role:admin');
});
