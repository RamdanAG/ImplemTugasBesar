<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QrManagementTest extends TestCase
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

    public function test_halaman_qr_memuat_svg_dan_alamat_app_url(): void
    {
        config(['app.url' => 'http://192.168.1.10:8000/']);
        $meja = RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => str_repeat('A', 32),
            'is_active' => true,
        ]);

        $this->get(route('admin.tables.qr', $meja))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee('http://192.168.1.10:8000/menu/' . $meja->qr_token);
    }

    public function test_unduh_qr_berupa_svg_attachment(): void
    {
        $meja = RestaurantTable::create([
            'table_number' => 'A-1',
            'qr_token' => str_repeat('B', 32),
            'is_active' => true,
        ]);

        $respons = $this->get(route('admin.tables.qr.download', $meja))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertHeader('Content-Disposition', 'attachment; filename="qr-meja-a-1.svg"');

        $respons->assertSee('<svg', false);
    }

    public function test_buat_ulang_token_mengganti_token_lama(): void
    {
        $meja = RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => str_repeat('C', 32),
            'is_active' => true,
        ]);
        $tokenLama = $meja->qr_token;

        $this->post(route('admin.tables.token', $meja))
            ->assertRedirect(route('admin.tables.qr', $meja))
            ->assertSessionHas('success');

        $meja->refresh();
        $this->assertNotSame($tokenLama, $meja->qr_token);
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{32}$/', $meja->qr_token);
        $this->assertDatabaseMissing('restaurant_tables', ['qr_token' => $tokenLama]);
    }

    public function test_buat_ulang_token_dua_kali_menghasilkan_token_unik(): void
    {
        $meja = RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => str_repeat('D', 32),
            'is_active' => true,
        ]);

        $this->post(route('admin.tables.token', $meja));
        $meja->refresh();
        $tokenPertama = $meja->qr_token;

        $this->post(route('admin.tables.token', $meja));
        $meja->refresh();

        $this->assertNotSame($tokenPertama, $meja->qr_token);
    }

    public function test_qr_meja_nonaktif_memuat_peringatan(): void
    {
        $meja = RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => str_repeat('E', 32),
            'is_active' => false,
        ]);

        $this->get(route('admin.tables.qr', $meja))
            ->assertOk()
            ->assertSee('Meja ini nonaktif');
    }

    public function test_meja_tidak_ditemukan_404(): void
    {
        $this->get('/admin/tables/999999/qr')->assertNotFound();
        $this->get('/admin/tables/999999/qr/download')->assertNotFound();
        $this->post('/admin/tables/999999/token')->assertNotFound();
    }

    public function test_qr_tidak_menyimpan_file(): void
    {
        Storage::fake('public');
        $meja = RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => str_repeat('F', 32),
            'is_active' => true,
        ]);

        $this->get(route('admin.tables.qr', $meja))->assertOk();
        $this->get(route('admin.tables.qr.download', $meja))->assertOk();

        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
