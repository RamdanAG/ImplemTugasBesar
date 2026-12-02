<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use App\Support\Cart;

class OrderController extends Controller
{
    public function checkout()
    {
        $table = $this->mejaAktif();

        if (!$table) {
            return redirect()->route('cart.index')
                ->with('error', 'Meja tidak valid atau tidak aktif. Scan ulang QR Code di meja Anda.');
        }

        if (Cart::isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $keranjang = Cart::lines();

        return view('checkout.show', compact('table', 'keranjang'));
    }

    public function store()
    {
        return redirect()->route('cart.index')
            ->with('error', 'Pembuatan pesanan belum tersedia.');
    }

    private function mejaAktif(): ?RestaurantTable
    {
        $id = session('table_id');
        $token = session('qr_token');

        if (!$id || !$token) {
            return null;
        }

        return RestaurantTable::where('id', $id)
            ->where('qr_token', $token)
            ->where('is_active', true)
            ->first();
    }
}
