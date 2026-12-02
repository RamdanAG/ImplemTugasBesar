<?php

use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::post('cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('cart/items/{menuItemId}', [CartController::class, 'update'])
    ->whereNumber('menuItemId')->name('cart.update');
Route::delete('cart/items/{menuItemId}', [CartController::class, 'remove'])
    ->whereNumber('menuItemId')->name('cart.remove');
Route::get('checkout', [OrderController::class, 'checkout'])->name('checkout.show');
Route::post('checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::get('orders', [OrderController::class, 'history'])->name('order.history');
Route::get('order/{orderNumber}', [OrderController::class, 'show'])->name('order.show');
