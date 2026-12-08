<?php

use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;

// manajemen menu, kategori, meja, dan QR Code (Orang 4)
// middleware admin dipasang di Tahap 6, setelah kode Orang 1 tersedia
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
});
