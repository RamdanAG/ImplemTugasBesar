<?php

namespace Tests\Feature\Admin;

use App\Constants\OrderStatus;
use App\Constants\PaymentMethod;
use App\Constants\PaymentStatus;
use App\Models\Admin;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_shows_zero_counts_without_data(): void
    {
        $this->actingAs($this->makeAdmin(), 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('ringkasan', function (array $ringkasan): bool {
                return $ringkasan === [
                    'menu_total' => 0,
                    'menu_tersedia' => 0,
                    'pesanan_total' => 0,
                    'pesanan_hari_ini' => 0,
                    'transaksi_berhasil' => 0,
                    'total_penjualan' => 0,
                ];
            });
    }

    public function test_dashboard_excludes_cancelled_sales_and_counts_paid_retries_once(): void
    {
        $admin = $this->makeAdmin();
        $category = Category::create(['name' => 'Makanan']);
        MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Menu tersedia',
            'price' => 12000,
            'is_available' => true,
        ]);
        MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Menu tidak tersedia',
            'price' => 8000,
            'is_available' => false,
        ]);

        $table = RestaurantTable::create([
            'table_number' => '1',
            'qr_token' => 'dashboardtesttoken',
        ]);
        $completedOrder = $this->makeOrder($table, 'DASHBOARD-1', OrderStatus::COMPLETED);
        $retryOrder = $this->makeOrder($table, 'DASHBOARD-2', OrderStatus::CONFIRMED);
        $cancelledOrder = $this->makeOrder($table, 'DASHBOARD-3', OrderStatus::CANCELLED);

        $this->makePayment($completedOrder, PaymentStatus::PAID, 15000);
        $this->makePayment($retryOrder, PaymentStatus::FAILED, 30000);
        $this->makePayment($retryOrder, PaymentStatus::PAID, 20000);
        $this->makePayment($cancelledOrder, PaymentStatus::PAID, 55000);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('ringkasan', function (array $ringkasan): bool {
                return $ringkasan['menu_total'] === 2
                    && $ringkasan['menu_tersedia'] === 1
                    && $ringkasan['pesanan_total'] === 3
                    && $ringkasan['pesanan_hari_ini'] === 3
                    && $ringkasan['transaksi_berhasil'] === 2
                    && (float) $ringkasan['total_penjualan'] === 35000.0;
            })
            ->assertViewHas('pesananPerStatus', function ($pesananPerStatus): bool {
                return $pesananPerStatus[OrderStatus::COMPLETED] === 1
                    && $pesananPerStatus[OrderStatus::CONFIRMED] === 1
                    && $pesananPerStatus[OrderStatus::CANCELLED] === 1;
            });
    }

    private function makeAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password123',
        ]);
    }

    private function makeOrder(RestaurantTable $table, string $orderNumber, string $status): Order
    {
        return Order::create([
            'order_number' => $orderNumber,
            'restaurant_table_id' => $table->id,
            'status' => $status,
            'total_amount' => 10000,
        ]);
    }

    private function makePayment(Order $order, string $status, int $amount): Payment
    {
        return Payment::create([
            'order_id' => $order->id,
            'payment_method' => PaymentMethod::QRIS,
            'amount' => $amount,
            'status' => $status,
        ]);
    }
}
