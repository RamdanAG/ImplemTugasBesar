@extends('layouts.admin-manage-temp')

@section('title', 'QR Code meja ' . $table->table_number)

@push('styles')
    @include('admin.manage._styles')
@endpush

@section('content')
    <h1>QR Code meja {{ $table->table_number }}</h1>

    @unless ($table->is_active)
        <div class="pesan">
            Meja ini nonaktif. Kalau QR ini dipindai, pelanggan melihat halaman QR tidak valid.
        </div>
    @endunless

    <div class="qr-kotak">
        {!! $svg !!}
        <p style="text-align: center; margin: 8px 0 0;"><strong>Meja {{ $table->table_number }}</strong></p>
    </div>

    <p class="kecil">Alamat di dalam QR: {{ $url }}</p>

    <p class="tidak-dicetak">
        <a class="tombol" href="{{ route('admin.tables.qr.download', $table) }}">Unduh SVG</a>
        <button type="button" class="tombol polos" onclick="window.print()">Cetak</button>
        <a class="tombol polos" href="{{ route('admin.tables.index') }}">Kembali</a>
    </p>

    <div class="tidak-dicetak">
        <h2>Buat ulang token</h2>
        <p class="kecil">QR Code lama langsung tidak berlaku, dan keranjang pelanggan yang sedang berjalan di meja ini ikut tidak valid. Gunakan hanya kalau QR tersebar atau hilang.</p>
        <form method="POST" action="{{ route('admin.tables.token', $table) }}"
              onsubmit="return confirm('QR Code lama akan tidak berlaku. Lanjutkan?')">
            @csrf
            <button type="submit" class="tombol polos">Buat ulang token</button>
        </form>
    </div>
@endsection
