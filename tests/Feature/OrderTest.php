<?php

namespace Tests\Feature;

use App\Constants\OrderStatus;
use App\Constants\PaymentStatus;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RestaurantTable;
use App\Models\StatusHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private function siapkanMeja(): RestaurantTable
    {
        return RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => 'tokenuji1',
        ]);
    }

    private function buatPesanan(
        RestaurantTable $meja,
        string $nomor = 'MNR-20261202-ABC234',
        string $status = OrderStatus::PENDING,
        ?MenuItem $menu = null
    ): Order {
        $nama = $menu ? $menu->name : 'Nasi Goreng';
        $harga = $menu ? (float) $menu->price : 18000;

        $order = Order::create([
            'order_number' => $nomor,
            'restaurant_table_id' => $meja->id,
            'status' => $status,
            'total_amount' => $harga,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $menu ? $menu->id : null,
            'menu_name' => $nama,
            'price' => $harga,
            'quantity' => 1,
            'subtotal' => $harga,
        ]);

        StatusHistory::create([
            'order_id' => $order->id,
            'old_status' => null,
            'new_status' => $status,
            'note' => 'Pesanan dibuat',
        ]);

        return $order;
    }

    private function bukaPesanan(Order $order)
    {
        return $this->withSession([
            'pesanan_saya' => [$order->order_number],
        ])->get('/order/' . $order->order_number);
    }

    public function test_pemilik_session_dapat_melihat_detail_pesanan(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);

        $this->bukaPesanan($order)
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Nasi Goreng')
            ->assertSee('Menunggu konfirmasi')
            ->assertSee('Pesanan dibuat');
    }

    public function test_pesanan_di_luar_session_menghasilkan_404(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);

        $this->withSession(['pesanan_saya' => []])
            ->get('/order/' . $order->order_number)
            ->assertNotFound();
    }

    public function test_nomor_pesanan_yang_tidak_ada_menghasilkan_404(): void
    {
        $this->withSession(['pesanan_saya' => ['MNR-20261202-ABC234']])
            ->get('/order/MNR-20261202-ABC234')
            ->assertNotFound();
    }

    public function test_riwayat_hanya_menampilkan_pesanan_dari_session(): void
    {
        $meja = $this->siapkanMeja();
        $pesananSaya = $this->buatPesanan($meja, 'MNR-20261202-ABC234');
        $pesananLain = $this->buatPesanan($meja, 'MNR-20261202-DEF567');

        $this->withSession(['pesanan_saya' => [$pesananSaya->order_number]])
            ->get('/orders')
            ->assertOk()
            ->assertSee($pesananSaya->order_number)
            ->assertDontSee($pesananLain->order_number);
    }

    public function test_pesanan_tanpa_pembayaran_menampilkan_tombol_bayar(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);

        $this->bukaPesanan($order)
            ->assertOk()
            ->assertSee('Belum dibayar')
            ->assertSee('Bayar sekarang');
    }

    public function test_pesanan_lunas_menampilkan_status_paid_tanpa_tombol_bayar(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'amount' => $order->total_amount,
            'status' => PaymentStatus::PAID,
        ]);

        $this->bukaPesanan($order)
            ->assertOk()
            ->assertSee('Sudah dibayar')
            ->assertDontSee('Bayar sekarang');
    }

    public function test_pembayaran_paid_setelah_failed_tetap_dikenali_lunas(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'amount' => $order->total_amount,
            'status' => PaymentStatus::FAILED,
        ]);
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'amount' => $order->total_amount,
            'status' => PaymentStatus::PAID,
        ]);

        $this->bukaPesanan($order)
            ->assertOk()
            ->assertSee('Sudah dibayar')
            ->assertDontSee('Bayar sekarang');
    }

    public function test_pesanan_dibatalkan_tidak_menampilkan_tombol_bayar(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja, 'MNR-20261202-ABC234', OrderStatus::CANCELLED);

        $this->bukaPesanan($order)
            ->assertOk()
            ->assertSee('Dibatalkan')
            ->assertDontSee('Bayar sekarang');
    }

    public function test_meja_nonaktif_menghilangkan_tautan_kembali_ke_menu(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);
        $meja->update(['is_active' => false]);

        $this->bukaPesanan($order)
            ->assertOk()
            ->assertDontSee('/menu/' . $meja->qr_token);
    }

    public function test_detail_pesanan_menggunakan_snapshot_menu(): void
    {
        $meja = $this->siapkanMeja();
        $kategori = Category::create(['name' => 'Makanan']);
        $menu = MenuItem::create([
            'category_id' => $kategori->id,
            'name' => 'Nasi Goreng Lama',
            'price' => 18000,
            'is_available' => true,
        ]);
        $order = $this->buatPesanan($meja, 'MNR-20261202-ABC234', OrderStatus::PENDING, $menu);

        $menu->update([
            'name' => 'Nasi Goreng Baru',
            'price' => 25000,
        ]);

        $this->bukaPesanan($order)
            ->assertOk()
            ->assertSee('Nasi Goreng Lama')
            ->assertDontSee('Nasi Goreng Baru')
            ->assertSee('18.000');
    }

    public function test_halaman_pembayaran_menautkan_ke_status_pesanan_session_ini(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);

        $this->withSession(['pesanan_saya' => [$order->order_number]])
            ->get('/payment/' . $order->order_number)
            ->assertOk()
            ->assertSee('Lihat status pesanan')
            ->assertSee(url('/order/' . $order->order_number));
    }

    public function test_halaman_pembayaran_tidak_menampilkan_tautan_status_di_session_lain(): void
    {
        $meja = $this->siapkanMeja();
        $order = $this->buatPesanan($meja);

        $this->withSession(['pesanan_saya' => []])
            ->get('/payment/' . $order->order_number)
            ->assertOk()
            ->assertDontSee('Lihat status pesanan');
    }
}
