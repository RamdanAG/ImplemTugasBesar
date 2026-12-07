@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <h2>Menu</h2>
    <div class="ringkasan">
        <div><span>Total menu</span><strong>{{ $ringkasan['menu_total'] }}</strong></div>
        <div><span>Menu tersedia</span><strong>{{ $ringkasan['menu_tersedia'] }}</strong></div>
    </div>

    <h2>Pesanan</h2>
    <div class="ringkasan">
        <div><span>Total pesanan</span><strong>{{ $ringkasan['pesanan_total'] }}</strong></div>
        <div><span>Pesanan hari ini</span><strong>{{ $ringkasan['pesanan_hari_ini'] }}</strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Status pesanan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach (\App\Constants\OrderStatus::all() as $status)
                <tr>
                    <td>{{ $status }}</td>
                    <td>{{ $pesananPerStatus[$status] ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Transaksi</h2>
    <div class="ringkasan">
        <div><span>Transaksi berhasil</span><strong>{{ $ringkasan['transaksi_berhasil'] }}</strong></div>
        <div><span>Total penjualan</span><strong>Rp {{ number_format($ringkasan['total_penjualan'], 0, ',', '.') }}</strong></div>
    </div>

    <p style="font-size: 13px; color: #666;">
        Penjualan dihitung dari pembayaran berstatus paid pada pesanan yang tidak dibatalkan.
    </p>
@endsection
