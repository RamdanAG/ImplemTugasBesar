<?php

namespace App\Http\Controllers\Customer;

use App\Constants\OrderStatus;
use App\Constants\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\StatusHistory;
use App\Support\Cart;
use Illuminate\Support\Facades\DB;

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
        if (!$this->mejaAktif()) {
            return redirect()->route('cart.index')
                ->with('error', 'Meja tidak valid atau tidak aktif. Scan ulang QR Code di meja Anda.');
        }

        if (Cart::isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $items = Cart::items();

        try {
            $order = DB::transaction(function () use ($items) {
                $table = RestaurantTable::where('id', session('table_id'))
                    ->where('qr_token', session('qr_token'))
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (!$table) {
                    throw new \DomainException('Meja tidak valid atau tidak aktif. Scan ulang QR Code di meja Anda.');
                }

                $menus = MenuItem::whereIn('id', array_keys($items))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $baris = [];
                $total = 0;

                foreach ($items as $id => $qty) {
                    $menu = $menus->get($id);

                    if (!$menu || !$menu->is_available) {
                        throw new \DomainException('Ada menu yang sudah tidak tersedia. Periksa keranjang Anda.');
                    }

                    $harga = (float) $menu->price;
                    $subtotal = round($harga * $qty, 2);
                    $total += $subtotal;

                    $baris[] = [
                        'menu_item_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'price' => $harga,
                        'quantity' => (int) $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = Order::create([
                    'order_number' => $this->nomorUnik(),
                    'restaurant_table_id' => $table->id,
                    'status' => OrderStatus::PENDING,
                    'total_amount' => round($total, 2),
                ]);

                foreach ($baris as $b) {
                    OrderItem::create($b + ['order_id' => $order->id]);
                }

                StatusHistory::create([
                    'order_id' => $order->id,
                    'old_status' => null,
                    'new_status' => OrderStatus::PENDING,
                    'note' => 'Pesanan dibuat',
                ]);

                return $order;
            });
        } catch (\DomainException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        Cart::clear();
        session()->push('pesanan_saya', $order->order_number);

        return redirect(url('/payment/' . $order->order_number));
    }

    public function show(string $orderNumber)
    {
        if (!in_array($orderNumber, session('pesanan_saya', []), true)) {
            abort(404);
        }

        $order = Order::with(['items', 'table', 'statusHistories'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $sudahDibayar = $order->payments()->where('status', PaymentStatus::PAID)->exists();
        $terakhir = $order->payments()->latest('id')->first();
        $statusBayar = $sudahDibayar ? PaymentStatus::PAID : ($terakhir->status ?? 'none');

        $bisaDibayar = !$sudahDibayar && $order->status !== OrderStatus::CANCELLED;

        return view('order.show', compact('order', 'statusBayar', 'bisaDibayar'));
    }

    public function history()
    {
        $nomor = session('pesanan_saya', []);

        $orders = Order::with('table')
            ->whereIn('order_number', $nomor)
            ->orderByDesc('id')
            ->get();

        return view('order.history', compact('orders'));
    }

    private function nomorUnik(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $acak = '';
            for ($i = 0; $i < 6; $i++) {
                $acak .= $huruf[random_int(0, strlen($huruf) - 1)];
            }

            $nomor = 'MNR-' . now()->format('Ymd') . '-' . $acak;
        } while (Order::where('order_number', $nomor)->exists());

        return $nomor;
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
