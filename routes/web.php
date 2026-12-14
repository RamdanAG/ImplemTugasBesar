<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route Orang 2
require __DIR__ . '/customer.php';

// Route Orang 5
require __DIR__ . '/payments.php';

// Rute keranjang dan pesanan pelanggan (Orang 3)
require __DIR__ . '/orders.php';

// Rute manajemen menu, kategori, meja, dan QR (Orang 4)
require __DIR__ . '/manage.php';

// Rute autentikasi dan dashboard admin (Orang 1)
require __DIR__ . '/admin.php';
