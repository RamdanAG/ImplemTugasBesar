<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $ringkasan = [
            'menu_total' => MenuItem::count(),
            'menu_tersedia' => MenuItem::where('is_available', true)->count(),
            'pesanan_total' => Order::count(),
            'pesanan_hari_ini' => Order::whereDate('created_at', today())->count(),
            'transaksi_berhasil' => Payment::penjualan()->count(),
            'total_penjualan' => Payment::penjualan()->sum('amount'),
        ];

        $pesananPerStatus = Order::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.dashboard', compact('ringkasan', 'pesananPerStatus'));
    }
}
