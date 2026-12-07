@extends('layouts.order-customer-temp')

@section('title', 'Pesanan ' . $order->order_number)

@if (in_array($order->status, [\App\Constants\OrderStatus::PENDING, \App\Constants\OrderStatus::CONFIRMED, \App\Constants\OrderStatus::PREPARING], true))
    @push('head')
        <meta http-equiv="refresh" content="30">
    @endpush
@endif

@section('content')
    <h1>Pesanan</h1>
    <p class="kecil">
        {{ $order->order_number }} &middot; Meja {{ $order->table->table_number }} &middot; {{ $order->created_at->format('d/m/Y H:i') }}
    </p>

    <div class="kotak">
        <div>Status pesanan: <strong>{{ \App\Support\OrderLabel::pesanan($order->status) }}</strong></div>
        <div>Status pembayaran: <strong>{{ \App\Support\OrderLabel::pembayaran($statusBayar) }}</strong></div>
    </div>

    <h2>Rincian</h2>
    @foreach ($order->items as $item)
        <div class="baris">
            <div>{{ $item->menu_name }} x{{ $item->quantity }}</div>
            <div class="angka">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
        </div>
    @endforeach
    <div class="baris total">
        <div>Total</div>
        <div class="angka">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
    </div>

    @if ($bisaDibayar)
        <a class="tombol" href="{{ url('/payment/' . $order->order_number) }}">Bayar sekarang</a>
    @endif

    <h2>Riwayat status</h2>
    @foreach ($order->statusHistories->sortBy('id') as $h)
        <div class="baris">
            <div>
                {{ \App\Support\OrderLabel::pesanan($h->new_status) }}
                @if ($h->note)
                    <p class="kecil">{{ $h->note }}</p>
                @endif
            </div>
            <div class="angka kecil">{{ $h->created_at->format('d/m H:i') }}</div>
        </div>
    @endforeach

    @if ($order->table->is_active)
        <p style="margin-top: 24px;">
            <a href="{{ url('/menu/' . $order->table->qr_token) }}">Kembali ke menu</a>
        </p>
    @endif
@endsection
