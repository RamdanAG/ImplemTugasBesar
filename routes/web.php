
<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Customer\PaymentController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('transactions/export', [TransactionController::class, 'export'])
        ->name('transactions.export');

    Route::get('reports/export', [ReportController::class, 'export'])
        ->name('reports.export');
});

// Route Menu Pelanggan (Orang 2)
require __DIR__ . '/customer.php';

// Route Pembayaran Pelanggan (Orang 5)
Route::get('payment/{orderNumber}', [PaymentController::class, 'show'])
    ->name('payment.show');

Route::post('payment/{orderNumber}', [PaymentController::class, 'store'])
    ->name('payment.store');
