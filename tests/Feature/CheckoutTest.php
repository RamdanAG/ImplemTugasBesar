<?php

namespace Tests\Feature;

use App\Constants\OrderStatus;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RestaurantTable;
use App\Models\StatusHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function siapkan(): array
    {
        $kategori = Category::create(['name' => 'Makanan']);
        $meja = RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => 'tokenuji1',
        ]);
        $menu = MenuItem::create([
            'category_id' => $kategori->id,
            'name' => 'Nasi Goreng',
            'price' => 18000,
            'is_available' => true,
        ]);

        return [$meja, $menu];
    }

    private function sessionCheckout(RestaurantTable $meja, array $cart = []): array
    {
        return [
            'table_id' => $meja->id,
            'qr_token' => $meja->qr_token,
            'cart' => $cart,
        ];
    }

    public function test_tanpa_session_meja_checkout_ditolak(): void
    {
        $this->get('/checkout')
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Meja tidak valid atau tidak aktif. Scan ulang QR Code di meja Anda.');
    }

    public function test_token_meja_yang_tidak_cocok_checkout_ditolak(): void
    {
        [$meja, $menu] = $this->siapkan();
        $session = $this->sessionCheckout($meja, [$menu->id => 1]);
        $session['qr_token'] = 'token-salah';

        $this->withSession($session)->get('/checkout')
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Meja tidak valid atau tidak aktif. Scan ulang QR Code di meja Anda.');
    }

    public function test_meja_nonaktif_checkout_ditolak(): void
    {
        [$meja, $menu] = $this->siapkan();
        $meja->update(['is_active' => false]);

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))->get('/checkout')
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Meja tidak valid atau tidak aktif. Scan ulang QR Code di meja Anda.');
    }

    public function test_keranjang_kosong_checkout_ditolak(): void
    {
        [$meja] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja))->get('/checkout')
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Keranjang masih kosong.');
    }

    public function test_checkout_valid_menampilkan_ringkasan_dan_total_database(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 2]))->get('/checkout')
            ->assertOk()
            ->assertSee('Meja 1')
            ->assertSee('Nasi Goreng')
            ->assertSee('x2')
            ->assertSee('36.000')
            ->assertSee('Buat pesanan');
    }

    public function test_checkout_memblokir_pembuatan_pesanan_jika_menu_tidak_tersedia(): void
    {
        [$meja, $menu] = $this->siapkan();
        $menu->update(['is_available' => false]);

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 2]))->get('/checkout')
            ->assertOk()
            ->assertSee('Tidak tersedia')
            ->assertSee('Ada menu yang tidak tersedia.')
            ->assertSee('Kembali ke keranjang')
            ->assertDontSee('Buat pesanan');
    }

    public function test_checkout_menyimpan_pesanan_dan_redirect_ke_pembayaran(): void
    {
        [$meja, $menu] = $this->siapkan();

        $response = $this->withSession($this->sessionCheckout($meja, [$menu->id => 2]))
            ->post('/checkout');

        $order = Order::firstOrFail();

        $response->assertRedirect(url('/payment/' . $order->order_number));
        $this->assertSame(OrderStatus::PENDING, $order->status);
        $this->assertSame(36000.0, (float) $order->total_amount);
    }

    public function test_checkout_menyimpan_snapshot_order_items(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 2]))->post('/checkout');

        $order = Order::firstOrFail();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'menu_item_id' => $menu->id,
            'menu_name' => 'Nasi Goreng',
            'price' => 18000,
            'quantity' => 2,
            'subtotal' => 36000,
        ]);
    }

    public function test_checkout_mencatat_status_awal_pesanan(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))->post('/checkout');

        $order = Order::firstOrFail();
        $this->assertDatabaseHas('status_histories', [
            'order_id' => $order->id,
            'old_status' => null,
            'new_status' => OrderStatus::PENDING,
            'note' => 'Pesanan dibuat',
        ]);
        $this->assertSame(1, StatusHistory::where('order_id', $order->id)->count());
    }

    public function test_checkout_mengosongkan_keranjang_dan_mencatat_nomor_di_session(): void
    {
        [$meja, $menu] = $this->siapkan();

        $response = $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))
            ->post('/checkout');

        $order = Order::firstOrFail();
        $response->assertSessionHas('cart', []);
        $response->assertSessionHas('pesanan_saya', [$order->order_number]);
    }

    public function test_nomor_pesanan_mengikuti_format_yang_disepakati(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))->post('/checkout');

        $this->assertSame(1, preg_match('/^MNR-\d{8}-[A-HJ-NP-Z2-9]{6}$/', Order::firstOrFail()->order_number));
    }

    public function test_checkout_mengabaikan_total_dan_harga_palsu_dari_form(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 2]))
            ->post('/checkout', ['total' => 1, 'price' => 1]);

        $this->assertSame(36000.0, (float) Order::firstOrFail()->total_amount);
    }

    public function test_perubahan_harga_menu_tidak_mengubah_pesanan_yang_sudah_dibuat(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 2]))->post('/checkout');
        $order = Order::firstOrFail();

        $menu->update(['price' => 25000]);

        $this->assertSame(36000.0, (float) $order->fresh()->total_amount);
        $this->assertSame(18000.0, (float) OrderItem::where('order_id', $order->id)->firstOrFail()->price);
    }

    public function test_menu_tidak_tersedia_membatalkan_checkout_tanpa_menyimpan_data(): void
    {
        [$meja, $menu] = $this->siapkan();
        $menu->update(['is_available' => false]);

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))
            ->post('/checkout')
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Ada menu yang sudah tidak tersedia. Periksa keranjang Anda.');

        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
        $this->assertSame(0, StatusHistory::count());
    }

    public function test_menu_yang_dihapus_membatalkan_checkout_tanpa_menyimpan_data(): void
    {
        [$meja, $menu] = $this->siapkan();
        $menuId = $menu->id;
        $menu->delete();

        $this->withSession($this->sessionCheckout($meja, [$menuId => 1]))
            ->post('/checkout')
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Ada menu yang sudah tidak tersedia. Periksa keranjang Anda.');

        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
        $this->assertSame(0, StatusHistory::count());
    }

    public function test_meja_dinonaktifkan_membatalkan_checkout_tanpa_menyimpan_data(): void
    {
        [$meja, $menu] = $this->siapkan();
        $meja->update(['is_active' => false]);

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))
            ->post('/checkout')
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Meja tidak valid atau tidak aktif. Scan ulang QR Code di meja Anda.');

        $this->assertSame(0, Order::count());
        $this->assertSame(0, OrderItem::count());
        $this->assertSame(0, StatusHistory::count());
    }

    public function test_checkout_tidak_membuat_baris_pembayaran(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))->post('/checkout');

        $order = Order::firstOrFail();
        $this->assertSame(0, Payment::where('order_id', $order->id)->count());
    }

    public function test_dua_checkout_mendapat_nomor_pesanan_berbeda(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))->post('/checkout');
        $nomorPertama = Order::firstOrFail()->order_number;

        $this->withSession($this->sessionCheckout($meja, [$menu->id => 1]))->post('/checkout');
        $nomorKedua = Order::orderByDesc('id')->firstOrFail()->order_number;

        $this->assertNotSame($nomorPertama, $nomorKedua);
        $this->assertSame(2, Order::whereIn('order_number', [$nomorPertama, $nomorKedua])->count());
    }
}
