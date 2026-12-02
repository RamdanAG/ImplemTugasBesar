@extends('layouts.order-customer-temp')

@section('title', 'Checkout')

@section('content')
    <a class="mn-back-link" href="{{ route('cart.index') }}">&larr; Kembali ke keranjang</a>

    <div class="mn-page-header mn-flex-between">
        <div>
            <h1 class="mn-page-title">Checkout</h1>
            <p class="mn-page-subtitle">Konfirmasi pesanan Anda sebelum melanjutkan ke pembayaran.</p>
        </div>
        <span class="mn-badge mn-badge--neutral">Meja {{ $table->table_number }}</span>
    </div>

    <div class="mn-card">
        <h2 class="mn-section-title" style="margin-top: 0;">Ringkasan pesanan</h2>

        <div class="mn-line-list">
            @foreach ($keranjang['baris'] as $b)
                <div class="mn-line-item">
                    <div>
                        <strong>{{ $b['nama'] }} x{{ $b['jumlah'] }}</strong>
                        @unless ($b['tersedia'])
                            <span class="mn-badge mn-badge--danger" style="margin-left: 6px;">Tidak tersedia</span>
                        @endunless
                    </div>
                    <div class="mn-num" style="font-weight: 700;">
                        Rp {{ number_format($b['subtotal'], 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mn-line-total">
            <span>Total</span>
            <span class="mn-price mn-num">Rp {{ number_format($keranjang['total'], 0, ',', '.') }}</span>
        </div>
    </div>

    @if ($keranjang['ada_tidak_tersedia'])
        <div class="mn-alert mn-alert--error" style="margin-top: 16px;">
            Ada menu yang tidak tersedia. Kembali ke keranjang dan hapus menu tersebut.
        </div>
        <a class="mn-btn mn-btn--secondary mn-btn--block" href="{{ route('cart.index') }}">Kembali ke keranjang</a>
    @else
        <form method="POST" action="{{ route('checkout.store') }}" id="form-checkout" style="margin-top: 16px;">
            @csrf
            <button type="submit" class="mn-btn mn-btn--primary mn-btn--block">Buat pesanan</button>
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
