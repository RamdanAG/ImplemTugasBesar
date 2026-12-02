<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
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

    private function tambahMenu(RestaurantTable $meja, MenuItem $menu, array $data = [])
    {
        return $this->withSession([
            'table_id' => $meja->id,
            'qr_token' => $meja->qr_token,
        ])->post('/cart/add', array_merge([
            'menu_item_id' => $menu->id,
            'quantity' => 1,
        ], $data));
    }

    public function test_tambah_menu_valid_ke_keranjang(): void
    {
        [$meja, $menu] = $this->siapkan();

        $respons = $this->tambahMenu($meja, $menu, ['quantity' => 2]);

        $respons->assertRedirect(route('cart.index'));
        $respons->assertSessionHas('cart', [$menu->id => 2]);
    }

    public function test_menambahkan_menu_yang_sama_menjumlahkan_jumlahnya(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->tambahMenu($meja, $menu, ['quantity' => 2]);
        $respons = $this->tambahMenu($meja, $menu, ['quantity' => 3]);

        $respons->assertSessionHas('cart', [$menu->id => 5]);
    }

    public function test_jumlah_menu_dibatasi_maksimal_99(): void
    {
        [$meja, $menu] = $this->siapkan();

        $this->tambahMenu($meja, $menu, ['quantity' => 60]);
        $respons = $this->tambahMenu($meja, $menu, ['quantity' => 50]);

        $respons->assertSessionHas('cart', [$menu->id => 99]);
    }

    public function test_jumlah_di_luar_rentang_ditolak_tanpa_mengubah_keranjang(): void
    {
        [$meja, $menu] = $this->siapkan();

        foreach ([0, 100, 'abc'] as $quantity) {
            $this->withSession([
                'table_id' => $meja->id,
                'qr_token' => $meja->qr_token,
                'cart' => [$menu->id => 2],
            ])->post('/cart/add', [
                'menu_item_id' => $menu->id,
                'quantity' => $quantity,
            ])->assertSessionHasErrors('quantity')
                ->assertSessionHas('cart', [$menu->id => 2]);
        }
    }

    public function test_menu_yang_tidak_ditemukan_ditolak(): void
    {
        [$meja] = $this->siapkan();

        $this->withSession([
            'table_id' => $meja->id,
            'qr_token' => $meja->qr_token,
            'cart' => [],
        ])->post('/cart/add', [
            'menu_item_id' => 999999,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Menu tidak ditemukan.')
            ->assertSessionHas('cart', []);
    }

    public function test_menu_tidak_tersedia_ditolak(): void
    {
        [$meja, $menu] = $this->siapkan();
        $menu->update(['is_available' => false]);

        $this->withSession([
            'table_id' => $meja->id,
            'qr_token' => $meja->qr_token,
            'cart' => [],
        ])->post('/cart/add', [
            'menu_item_id' => $menu->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Menu ini sedang tidak tersedia.')
            ->assertSessionHas('cart', []);
    }

    public function test_tanpa_session_meja_diminta_memindai_qr(): void
    {
        [, $menu] = $this->siapkan();

        $this->post('/cart/add', [
            'menu_item_id' => $menu->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Scan QR Code di meja Anda dulu sebelum memesan.');
    }

    public function test_harga_dan_nama_dari_form_diabaikan(): void
    {
        [$meja, $menu] = $this->siapkan();

        $respons = $this->tambahMenu($meja, $menu, [
            'quantity' => 2,
            'name' => 'Nama Palsu',
            'price' => 1,
        ]);

        $respons->assertSessionHas('cart', [$menu->id => 2]);

        $this->withSession([
            'table_id' => $meja->id,
            'qr_token' => $meja->qr_token,
            'cart' => [$menu->id => 2],
        ])->get('/cart')
            ->assertOk()
            ->assertSee('Nasi Goreng')
            ->assertDontSee('Nama Palsu')
            ->assertSee('18.000')
            ->assertSee('36.000');
    }

    public function test_halaman_keranjang_menghitung_subtotal_dan_total_dari_database(): void
    {
        [$meja, $menu] = $this->siapkan();
        $kategori = Category::first();
        $menuKedua = MenuItem::create([
            'category_id' => $menu->category_id,
            'name' => 'Es Teh',
            'price' => 5000,
            'is_available' => true,
        ]);

        $this->withSession([
            'table_id' => $meja->id,
            'qr_token' => $meja->qr_token,
            'cart' => [$menu->id => 2, $menuKedua->id => 1],
        ])->get('/cart')
            ->assertOk()
            ->assertSee('36.000')
            ->assertSee('5.000')
            ->assertSee('41.000');
    }
}
