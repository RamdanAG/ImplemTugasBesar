<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Customer\PaymentController;
use Illuminate\Support\Facades\Route;

// rute admin: middleware auth dari Orang 1 ditambah nanti kalau sudah merge
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
});

Route::get('payment/{orderNumber}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('payment/{orderNumber}', [PaymentController::class, 'store'])->name('payment.store');
Route::get('payment/{orderNumber}/status', [PaymentController::class, 'status'])->name('payment.status');