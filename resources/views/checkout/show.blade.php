@extends('layouts.order-customer-temp')

@section('title', 'Checkout')

@section('content')
    <h1>Checkout</h1>
    <p class="kecil">Meja {{ $table->table_number }}</p>

    <h2>Ringkasan pesanan</h2>
    @foreach ($keranjang['baris'] as $b)
        <div class="baris">
            <div>
                {{ $b['nama'] }} x{{ $b['jumlah'] }}
                @unless ($b['tersedia'])
                    <span class="tag">Tidak tersedia</span>
                @endunless
            </div>
            <div class="angka">Rp {{ number_format($b['subtotal'], 0, ',', '.') }}</div>
        </div>
    @endforeach

    <div class="baris total">
        <div>Total</div>
        <div class="angka">Rp {{ number_format($keranjang['total'], 0, ',', '.') }}</div>
    </div>

    @if ($keranjang['ada_tidak_tersedia'])
        <div class="pesan">Ada menu yang tidak tersedia. Kembali ke keranjang dan hapus menu tersebut.</div>
        <a class="tombol" href="{{ route('cart.index') }}">Kembali ke keranjang</a>
    @else
        <form method="POST" action="{{ route('checkout.store') }}" id="form-checkout">
            @csrf
            <button type="submit">Buat pesanan</button>
        </form>

        <script>
            var form = document.getElementById('form-checkout');
            form.addEventListener('submit', function () {
                setTimeout(function () {
                    form.querySelector('button').disabled = true;
                }, 0);
            });

            window.addEventListener('pageshow', function (e) {
                if (e.persisted) {
                    form.querySelector('button').disabled = false;
                }
            });
        </script>
    @endif
@endsection
