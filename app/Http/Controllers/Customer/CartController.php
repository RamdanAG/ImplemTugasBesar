<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $keranjang = Cart::lines();

        return view('cart.index', compact('keranjang'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if (!session('table_id')) {
            return redirect()->route('cart.index')
                ->with('error', 'Scan QR Code di meja Anda dulu sebelum memesan.');
        }

        $menu = MenuItem::find($data['menu_item_id']);

        if (!$menu) {
            return redirect()->route('cart.index')->with('error', 'Menu tidak ditemukan.');
        }

        if (!$menu->is_available) {
            return redirect()->route('cart.index')->with('error', 'Menu ini sedang tidak tersedia.');
        }

        Cart::add($menu->id, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('success', $menu->name . ' masuk ke keranjang.');
    }

    public function update(Request $request, int $menuItemId)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        Cart::setQty($menuItemId, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('success', 'Jumlah diperbarui.');
    }

    public function remove(int $menuItemId)
    {
        Cart::remove($menuItemId);

        return redirect()->route('cart.index')->with('success', 'Menu dihapus dari keranjang.');
    }
}
