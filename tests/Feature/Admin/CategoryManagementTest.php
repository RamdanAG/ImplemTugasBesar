<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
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

    public function test_daftar_kategori(): void
    {
        $kategori = Category::create(['name' => 'Makanan', 'description' => 'Menu utama']);
        MenuItem::create([
            'category_id' => $kategori->id,
            'name' => 'Nasi Goreng',
            'price' => 18000,
            'is_available' => true,
        ]);

        $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Makanan')
            ->assertSee('1');
    }

    public function test_tambah_kategori_valid(): void
    {
        $this->post(route('admin.categories.store'), [
            'name' => '  Minuman  ',
            'description' => 'Segala jenis minuman',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Minuman']);
    }

    public function test_nama_kategori_wajib_dan_maksimal_100_karakter(): void
    {
        $this->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['name' => ''])
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');

        $this->post(route('admin.categories.store'), ['name' => str_repeat('A', 101)])
            ->assertSessionHasErrors('name');
    }

    public function test_nama_kategori_unik_dengan_trim_dan_beda_huruf(): void
    {
        Category::create(['name' => 'Makanan']);

        $this->post(route('admin.categories.store'), ['name' => '  makanan  '])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_ubah_kategori_tanpa_mengganti_nama(): void
    {
        $kategori = Category::create(['name' => 'Makanan']);

        $this->put(route('admin.categories.update', $kategori), [
            'name' => 'Makanan',
            'description' => 'Diperbarui',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $kategori->id,
            'description' => 'Diperbarui',
        ]);
    }

    public function test_ubah_nama_kategori_menjadi_milik_kategori_lain_ditolak(): void
    {
        Category::create(['name' => 'Makanan']);
        $kategori = Category::create(['name' => 'Minuman']);

        $this->from(route('admin.categories.edit', $kategori))
            ->put(route('admin.categories.update', $kategori), ['name' => '  MAKANAN  '])
            ->assertRedirect(route('admin.categories.edit', $kategori))
            ->assertSessionHasErrors('name');
    }

    public function test_hapus_kategori_tanpa_menu(): void
    {
        $kategori = Category::create(['name' => 'Dessert']);

        $this->delete(route('admin.categories.destroy', $kategori))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $kategori->id]);
    }

    public function test_hapus_kategori_yang_punya_menu_ditolak(): void
    {
        $kategori = Category::create(['name' => 'Makanan']);
        MenuItem::create([
            'category_id' => $kategori->id,
            'name' => 'Nasi Goreng',
            'price' => 18000,
            'is_available' => true,
        ]);

        $this->delete(route('admin.categories.destroy', $kategori))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $kategori->id]);
    }

    public function test_kategori_tidak_ditemukan_404(): void
    {
        $this->get('/admin/categories/999999/edit')->assertNotFound();
        $this->put('/admin/categories/999999', ['name' => 'Tidak ada'])->assertNotFound();
        $this->delete('/admin/categories/999999')->assertNotFound();
    }
}
