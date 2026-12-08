@extends('layouts.admin-manage-temp')

@section('title', $table->exists ? 'Ubah meja' : 'Tambah meja')

@push('styles')
    @include('admin.manage._styles')
@endpush

@section('content')
    <h1>{{ $table->exists ? 'Ubah meja' : 'Tambah meja' }}</h1>

    <form method="POST" action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}">
        @csrf
        @if ($table->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="table_number">Nomor meja</label>
            <input type="text" id="table_number" name="table_number" value="{{ old('table_number', $table->table_number) }}" maxlength="20" required>
            <p class="kecil">Huruf, angka, spasi, dan tanda hubung. Tidak boleh sama dengan meja lain.</p>
        </div>

        @if ($table->exists)
            <div class="field cek">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $table->is_active))>
                <label for="is_active" style="margin: 0;">Meja aktif</label>
            </div>
            <p class="kecil">Meja nonaktif tidak bisa dipakai membuat pesanan baru, dan QR-nya tidak valid.</p>
        @endif

        <button type="submit" class="tombol">Simpan</button>
        <a href="{{ route('admin.tables.index') }}" class="tombol polos">Batal</a>
    </form>
@endsection
