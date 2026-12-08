@extends('layouts.admin-manage-temp')

@section('title', 'Kategori')

@push('styles')
    @include('admin.manage._styles')
@endpush

@section('content')
    <h1>Kategori</h1>

    <p><a class="tombol" href="{{ route('admin.categories.create') }}">Tambah kategori</a></p>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th class="angka">Jumlah menu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->description }}</td>
                    <td class="angka">{{ $c->menu_items_count }}</td>
                    <td class="aksi">
                        <a href="{{ route('admin.categories.edit', $c) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tautan">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('admin.manage._halaman', ['paginator' => $categories])
@endsection
