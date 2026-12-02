@extends('layouts.order-customer-temp')

@section('title', 'Keranjang')

@section('content')
    <h1>Keranjang</h1>

    @if (count($keranjang['baris']) === 0)
        <p>Keranjang masih kosong.</p>
        @if (session('qr_token'))
            <a class="tombol" href="{{ url('/menu/' . session('qr_token')) }}">Lihat menu</a>
        @endif
    @else
        @foreach ($keranjang['baris'] as $b)
            <div class="baris">
                <div>
                    <strong>{{ $b['nama'] }}</strong>
                    @unless ($b['tersedia'])
                        <span class="tag">Tidak tersedia</span>
                    @endunless
                    <p class="kecil">Rp {{ number_format($b['harga'], 0, ',', '.') }} x {{ $b['jumlah'] }}</p>
                </div>
                <div class="angka">Rp {{ number_format($b['subtotal'], 0, ',', '.') }}</div>
            </div>
        @endforeach

        <div class="baris total">
            <div>Total</div>
            <div class="angka">Rp {{ number_format($keranjang['total'], 0, ',', '.') }}</div>
        </div>
    @endif
@endsection
