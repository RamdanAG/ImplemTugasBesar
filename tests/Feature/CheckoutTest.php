<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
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
}
