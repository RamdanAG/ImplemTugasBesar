@extends('layouts.order-customer-temp')

@section('title', 'Pesanan saya')

@section('content')
    <h1>Pesanan saya</h1>
    <p class="kecil">Hanya pesanan dari perangkat ini.</p>

    @forelse ($orders as $o)
        <div class="baris">
            <div>
                <a href="{{ route('order.show', $o->order_number) }}">{{ $o->order_number }}</a>
                <p class="kecil">
                    Meja {{ $o->table->table_number }} &middot; {{ \App\Support\OrderLabel::pesanan($o->status) }}
                </p>
            </div>
            <div class="angka">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</div>
        </div>
    @empty
        <p>Belum ada pesanan.</p>
    @endforelse
@endsection
