<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
        ]), 'admin');
    }

    private function siapkanKategoriDanMenu(array $menu = []): array
    {
        $kategori = Category::create(['name' => 'Makanan']);
        $menu = MenuItem::create(array_merge([
            'category_id' => $kategori->id,
            'name' => 'Nasi Goreng',
            'description' => 'Nasi goreng spesial',
            'price' => 18000,
            'is_available' => true,
        ], $menu));

        return [$kategori, $menu];
    }

    public function test_daftar_menu(): void
    {
        [, $menu] = $this->siapkanKategoriDanMenu();

        $this->get(route('admin.menus.index'))
            ->assertOk()
            ->assertSee($menu->name)
            ->assertSee('Makanan')
            ->assertSee('18.000')
            ->assertSee('Tersedia');
    }

    public function test_tambah_menu_valid_tanpa_gambar(): void
    {
        $kategori = Category::create(['name' => 'Minuman']);

        $this->post(route('admin.menus.store'), [
            'category_id' => $kategori->id,
            'name' => '  Es Teh  ',
            'description' => 'Es teh manis',
            'price' => 5000,
            'is_available' => '1',
        ])->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseHas('menu_items', [
            'name' => 'Es Teh',
            'category_id' => $kategori->id,
            'image' => null,
        ]);
    }

    public function test_tambah_dengan_gambar_valid(): void
    {
        Storage::fake('public');
        $kategori = Category::create(['name' => 'Makanan']);

        $this->post(route('admin.menus.store'), [
            'category_id' => $kategori->id,
            'name' => 'Ayam Geprek',
            'price' => 22000,
            'is_available' => '1',
            'image' => UploadedFile::fake()->image('ayam.jpg'),
        ])->assertRedirect(route('admin.menus.index'));

        $menu = MenuItem::where('name', 'Ayam Geprek')->firstOrFail();
        $this->assertStringStartsWith('menu/', $menu->image);
        Storage::disk('public')->assertExists($menu->image);
    }

    public function test_harga_tidak_valid_ditolak(): void
    {
        $kategori = Category::create(['name' => 'Makanan']);

        foreach ([0, -1, 'abc', 100000000] as $harga) {
            $this->post(route('admin.menus.store'), [
                'category_id' => $kategori->id,
                'name' => 'Menu Uji',
                'price' => $harga,
            ])->assertSessionHasErrors('price');
        }
    }

    public function test_category_id_tidak_ditemukan_ditolak(): void
    {
        $this->post(route('admin.menus.store'), [
            'category_id' => 999999,
            'name' => 'Menu Uji',
            'price' => 10000,
        ])->assertSessionHasErrors('category_id');
    }

    public function test_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');
        $kategori = Category::create(['name' => 'Makanan']);

        $this->post(route('admin.menus.store'), [
            'category_id' => $kategori->id,
            'name' => 'Menu Uji',
            'price' => 10000,
            'image' => UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('menu_items', ['name' => 'Menu Uji']);
    }

    public function test_ganti_gambar_menu_folder_menu_menghapus_file_lama(): void
    {
        Storage::fake('public');
        [, $menu] = $this->siapkanKategoriDanMenu(['image' => 'menu/lama.jpg']);
        Storage::disk('public')->put('menu/lama.jpg', 'lama');

        $this->put(route('admin.menus.update', $menu), [
            'category_id' => $menu->category_id,
            'name' => $menu->name,
            'price' => $menu->price,
            'is_available' => '1',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ])->assertRedirect(route('admin.menus.index'));

        $menu->refresh();
        Storage::disk('public')->assertMissing('menu/lama.jpg');
        Storage::disk('public')->assertExists($menu->image);
    }

    public function test_gambar_di_luar_folder_menu_tidak_dihapus(): void
    {
        Storage::fake('public');
        [, $menu] = $this->siapkanKategoriDanMenu(['image' => 'contoh.jpg']);
        Storage::disk('public')->put('contoh.jpg', 'contoh');

        $this->put(route('admin.menus.update', $menu), [
            'category_id' => $menu->category_id,
            'name' => $menu->name,
            'price' => $menu->price,
            'is_available' => '1',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ]);

        Storage::disk('public')->assertExists('contoh.jpg');
    }

    public function test_toggle_ketersediaan(): void
    {
        [, $menu] = $this->siapkanKategoriDanMenu();

        $this->patch(route('admin.menus.availability', $menu))
            ->assertRedirect();

        $menu->refresh();
        $this->assertFalse($menu->is_available);
    }

    public function test_hapus_menu_yang_sudah_dipesan_ditolak(): void
    {
        [, $menu] = $this->siapkanKategoriDanMenu();
        $meja = RestaurantTable::create(['table_number' => '1', 'qr_token' => str_repeat('A', 32), 'is_active' => true]);
        $pesanan = Order::create([
            'restaurant_table_id' => $meja->id,
            'order_number' => 'ORD-TEST-001',
            'status' => 'pending',
            'total_amount' => 18000,
        ]);
        OrderItem::create([
            'order_id' => $pesanan->id,
            'menu_item_id' => $menu->id,
            'menu_name' => $menu->name,
            'price' => 18000,
            'quantity' => 1,
            'subtotal' => 18000,
        ]);

        $this->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('menu_items', ['id' => $menu->id]);
    }

    public function test_hapus_menu_tanpa_riwayat_menghapus_file(): void
    {
        Storage::fake('public');
        [, $menu] = $this->siapkanKategoriDanMenu(['image' => 'menu/hapus.jpg']);
        Storage::disk('public')->put('menu/hapus.jpg', 'hapus');

        $this->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseMissing('menu_items', ['id' => $menu->id]);
        Storage::disk('public')->assertMissing('menu/hapus.jpg');
    }

    public function test_ubah_harga_tidak_mengubah_harga_order_item_lama(): void
    {
        [, $menu] = $this->siapkanKategoriDanMenu();
        $meja = RestaurantTable::create(['table_number' => '2', 'qr_token' => str_repeat('B', 32), 'is_active' => true]);
        $pesanan = Order::create([
            'restaurant_table_id' => $meja->id,
            'order_number' => 'ORD-TEST-002',
            'status' => 'pending',
            'total_amount' => 18000,
        ]);
        $item = OrderItem::create([
            'order_id' => $pesanan->id,
            'menu_item_id' => $menu->id,
            'menu_name' => $menu->name,
            'price' => 18000,
            'quantity' => 1,
            'subtotal' => 18000,
        ]);

        $this->put(route('admin.menus.update', $menu), [
            'category_id' => $menu->category_id,
            'name' => $menu->name,
            'price' => 25000,
            'is_available' => '1',
        ])->assertRedirect(route('admin.menus.index'));

        $item->refresh();
        $this->assertSame('18000.00', $item->price);
    }

    public function test_menu_tidak_ditemukan_404(): void
    {
        $this->get('/admin/menus/999999/edit')->assertNotFound();
        $this->put('/admin/menus/999999', ['name' => 'Tidak ada'])->assertNotFound();
        $this->delete('/admin/menus/999999')->assertNotFound();
    }
}
