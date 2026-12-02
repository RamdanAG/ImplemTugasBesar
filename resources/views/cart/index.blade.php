@extends('layouts.order-customer-temp')

@section('title', 'Keranjang')

@section('content')
    <div class="mn-page-header">
        <h1 class="mn-page-title">Keranjang</h1>
        <p class="mn-page-subtitle">Periksa kembali menu dan jumlah pesanan Anda sebelum checkout.</p>
    </div>

    @if (count($keranjang['baris']) === 0)
        <div class="mn-card mn-empty">
            <div class="mn-empty-icon">🛒</div>
            <h2>Keranjang masih kosong.</h2>
            <p>Pilih hidangan favorit Anda dari daftar menu untuk mulai memesan.</p>
            @if (session('qr_token'))
                <div style="margin-top: 20px;">
                    <a class="mn-btn mn-btn--primary" href="{{ url('/menu/' . session('qr_token')) }}">Lihat menu</a>
                </div>
            @endif
        </div>
    @else
        <div class="mn-card">
            <div class="mn-line-list">
                @foreach ($keranjang['baris'] as $b)
                    <div class="mn-line-item">
                        <div style="flex: 1 1 200px;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <strong>{{ $b['nama'] }}</strong>
                                @unless ($b['tersedia'])
                                    <span class="mn-badge mn-badge--danger">Tidak tersedia</span>
                                @endunless
                            </div>
                            <p class="mn-muted mn-num" style="margin: 2px 0 0;">
                                Rp {{ number_format($b['harga'], 0, ',', '.') }} / porsi
                            </p>
                        </div>

                        <div class="mn-actions-inline">
                            @if ($b['tersedia'])
                                <form method="POST" action="{{ route('cart.update', $b['menu_item_id']) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $b['jumlah'] }}" min="1" max="99" class="mn-input mn-input--qty">
                                    <button type="submit" class="mn-btn mn-btn--secondary mn-btn--sm">Ubah</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('cart.remove', $b['menu_item_id']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="mn-btn mn-btn--danger-outline mn-btn--sm">Hapus</button>
                            </form>
                        </div>

                        <div class="mn-num" style="font-weight: 800; min-width: 96px; text-align: right;">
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
                Ada menu yang tidak tersedia. Hapus menu tersebut untuk melanjutkan.
            </div>
        @elseif (Route::has('checkout.show'))
            <div style="margin-top: 16px;">
                <a class="mn-btn mn-btn--primary mn-btn--block" href="{{ route('checkout.show') }}">
                    Lanjut ke checkout
                </a>
            </div>
        @endif
    @endif
@endsection
