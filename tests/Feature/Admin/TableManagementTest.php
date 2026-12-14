<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TableManagementTest extends TestCase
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

    public function test_daftar_meja_urutan_natural(): void
    {
        RestaurantTable::create(['table_number' => '10', 'qr_token' => str_repeat('A', 32), 'is_active' => true]);
        RestaurantTable::create(['table_number' => '2', 'qr_token' => str_repeat('B', 32), 'is_active' => true]);

        $respons = $this->get(route('admin.tables.index'))->assertOk();
        $respons->assertSeeInOrder(['2', '10']);
    }

    public function test_tambah_meja_valid(): void
    {
        $this->post(route('admin.tables.store'), ['table_number' => '  A-1  '])
            ->assertRedirect(route('admin.tables.index'));

        $meja = RestaurantTable::where('table_number', 'A-1')->firstOrFail();
        $this->assertTrue($meja->is_active);
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{32}$/', $meja->qr_token);
    }

    public function test_dua_meja_mendapat_token_berbeda(): void
    {
        $this->post(route('admin.tables.store'), ['table_number' => '1']);
        $this->post(route('admin.tables.store'), ['table_number' => '2']);

        $this->assertCount(2, RestaurantTable::all());
        $this->assertNotSame(RestaurantTable::where('table_number', '1')->first()->qr_token,
            RestaurantTable::where('table_number', '2')->first()->qr_token);
    }

    public function test_nomor_meja_tidak_valid_ditolak(): void
    {
        foreach (['', str_repeat('A', 21), 'A/1', '@1'] as $nomor) {
            $this->post(route('admin.tables.store'), ['table_number' => $nomor])
                ->assertSessionHasErrors('table_number');
        }
    }

    public function test_nomor_meja_unik_dengan_trim_dan_huruf_besar_kecil(): void
    {
        RestaurantTable::create(['table_number' => 'A-1', 'qr_token' => str_repeat('A', 32), 'is_active' => true]);

        $this->post(route('admin.tables.store'), ['table_number' => '  a-1  '])
            ->assertSessionHasErrors('table_number');

        $this->assertDatabaseCount('restaurant_tables', 1);
    }

    public function test_ubah_meja_tanpa_ganti_nomor(): void
    {
        $meja = RestaurantTable::create(['table_number' => 'A-1', 'qr_token' => str_repeat('C', 32), 'is_active' => true]);

        $this->put(route('admin.tables.update', $meja), [
            'table_number' => 'A-1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.tables.index'));

        $meja->refresh();
        $this->assertSame(str_repeat('C', 32), $meja->qr_token);
    }

    public function test_ubah_nomor_menjadi_milik_meja_lain_ditolak(): void
    {
        RestaurantTable::create(['table_number' => '1', 'qr_token' => str_repeat('A', 32), 'is_active' => true]);
        $meja = RestaurantTable::create(['table_number' => '2', 'qr_token' => str_repeat('B', 32), 'is_active' => true]);

        $this->put(route('admin.tables.update', $meja), [
            'table_number' => '1',
            'is_active' => '1',
        ])->assertSessionHasErrors('table_number');
    }

    public function test_toggle_aktif_dan_nonaktif_via_form(): void
    {
        $meja = RestaurantTable::create(['table_number' => '1', 'qr_token' => str_repeat('D', 32), 'is_active' => true]);

        $this->patch(route('admin.tables.active', $meja))->assertRedirect();
        $meja->refresh();
        $this->assertFalse($meja->is_active);

        $this->put(route('admin.tables.update', $meja), [
            'table_number' => '1',
            'is_active' => '1',
        ]);
        $meja->refresh();
        $this->assertTrue($meja->is_active);

        $this->put(route('admin.tables.update', $meja), [
            'table_number' => '1',
            'is_active' => '0',
        ]);
        $meja->refresh();
        $this->assertFalse($meja->is_active);
    }

    public function test_tidak_ada_rute_hapus_meja(): void
    {
        $meja = RestaurantTable::create(['table_number' => '1', 'qr_token' => str_repeat('E', 32), 'is_active' => true]);

        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.tables.destroy'));
        $this->delete('/admin/tables/' . $meja->id)
            ->assertStatus(405);

        $this->assertDatabaseHas('restaurant_tables', ['id' => $meja->id]);
    }

    public function test_meja_tidak_ditemukan_404(): void
    {
        $this->get('/admin/tables/999999/edit')->assertNotFound();
        $this->put('/admin/tables/999999', ['table_number' => 'X'])->assertNotFound();
        $this->patch('/admin/tables/999999/active')->assertNotFound();
    }
}
