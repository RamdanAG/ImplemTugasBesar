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
