@extends('layouts.admin-manage-temp')

@section('title', $menu->exists ? 'Ubah menu' : 'Tambah menu')

@push('styles')
    @include('admin.manage._styles')
@endpush

@section('content')
    <h1>{{ $menu->exists ? 'Ubah menu' : 'Tambah menu' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $menu->exists ? route('admin.menus.update', $menu) : route('admin.menus.store') }}">
        @csrf
        @if ($menu->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((int) old('category_id', $menu->category_id) === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @if ($categories->isEmpty())
                <p class="kecil">Belum ada kategori. Buat kategori dulu.</p>
            @endif
        </div>

        <div class="field">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}" maxlength="150" required>
        </div>

        <div class="field">
            <label for="description">Deskripsi (opsional)</label>
            <textarea id="description" name="description" maxlength="2000">{{ old('description', $menu->description) }}</textarea>
        </div>

        <div class="field">
            <label for="price">Harga (rupiah, tanpa titik)</label>
            <input type="number" id="price" name="price" value="{{ old('price', $menu->exists ? (int) $menu->price : '') }}" min="1" step="1" required>
        </div>

        <div class="field">
            <label for="image">Gambar (jpg, png, atau webp, maksimal 2 MB)</label>
            @if ($menu->image)
                <img class="gambar-kecil" src="{{ asset('storage/' . $menu->image) }}" alt="" style="margin-bottom: 8px;">
            @endif
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="field cek">
            <input type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $menu->is_available))>
            <label for="is_available" style="margin: 0;">Menu tersedia</label>
        </div>

        <button type="submit" class="tombol">Simpan</button>
        <a href="{{ route('admin.menus.index') }}" class="tombol polos">Batal</a>
    </form>
@endsection
