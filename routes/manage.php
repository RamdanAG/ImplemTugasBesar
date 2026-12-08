<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\TableController;
use Illuminate\Support\Facades\Route;

// manajemen menu, kategori, meja, dan QR Code (Orang 4)
// middleware admin dipasang di Tahap 6, setelah kode Orang 1 tersedia
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::patch('menus/{menuItem}/availability', [MenuController::class, 'toggleAvailability'])
        ->whereNumber('menuItem')->name('menus.availability');

    Route::resource('menus', MenuController::class)
        ->parameters(['menus' => 'menuItem'])
        ->except(['show']);

    Route::patch('tables/{table}/active', [TableController::class, 'toggleActive'])
        ->whereNumber('table')->name('tables.active');

    Route::get('tables/{table}/qr', [TableController::class, 'qr'])
        ->whereNumber('table')->name('tables.qr');
    Route::get('tables/{table}/qr/download', [TableController::class, 'qrDownload'])
        ->whereNumber('table')->name('tables.qr.download');
    Route::post('tables/{table}/token', [TableController::class, 'regenerateToken'])
        ->whereNumber('table')->name('tables.token');

    Route::resource('tables', TableController::class)->except(['show', 'destroy']);
});
