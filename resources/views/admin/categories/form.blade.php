@extends('layouts.admin-manage-temp')

@section('title', $category->exists ? 'Ubah kategori' : 'Tambah kategori')

@push('styles')
    @include('admin.manage._styles')
@endpush

@section('content')
    <h1>{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h1>

    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="100" required>
        </div>

        <div class="field">
            <label for="description">Deskripsi (opsional)</label>
            <textarea id="description" name="description" maxlength="1000">{{ old('description', $category->description) }}</textarea>
        </div>

        <button type="submit" class="tombol">Simpan</button>
        <a href="{{ route('admin.categories.index') }}" class="tombol polos">Batal</a>
    </form>
@endsection
