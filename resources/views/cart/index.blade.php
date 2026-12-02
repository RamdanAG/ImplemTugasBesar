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
                    <p class="kecil">Rp {{ number_format($b['harga'], 0, ',', '.') }}</p>
                </div>
                <div class="form-baris">
                    @if ($b['tersedia'])
                        <form method="POST" action="{{ route('cart.update', $b['menu_item_id']) }}" class="form-baris">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $b['jumlah'] }}" min="1" max="99">
                            <button type="submit" class="kecil-btn">Ubah</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('cart.remove', $b['menu_item_id']) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="kecil-btn">Hapus</button>
                    </form>
                </div>
                <div class="angka">Rp {{ number_format($b['subtotal'], 0, ',', '.') }}</div>
            </div>
        @endforeach

        <div class="baris total">
            <div>Total</div>
            <div class="angka">Rp {{ number_format($keranjang['total'], 0, ',', '.') }}</div>
        </div>

        @if ($keranjang['ada_tidak_tersedia'])
            <div class="pesan">Ada menu yang tidak tersedia. Hapus menu tersebut untuk melanjutkan.</div>
        @elseif (Route::has('checkout.show'))
            <a class="tombol" href="{{ route('checkout.show') }}">Lanjut ke checkout</a>
        @endif
    @endif
@endsection
