@extends('layouts.admin-manage-temp')

@section('title', 'Menu')

@push('styles')
    @include('admin.manage._styles')
@endpush

@section('content')
    <h1>Menu</h1>

    <p><a class="tombol" href="{{ route('admin.menus.create') }}">Tambah menu</a></p>

    <table>
        <thead>
            <tr>
                <th></th>
                <th>Nama</th>
                <th>Kategori</th>
                <th class="angka">Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $m)
                <tr>
                    <td>
                        @if ($m->image)
                            <img class="gambar-kecil" src="{{ asset('storage/' . $m->image) }}" alt="">
                        @else
                            <div class="tanpa-gambar">tanpa gambar</div>
                        @endif
                    </td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->category->name ?? '-' }}</td>
                    <td class="angka">Rp {{ number_format($m->price, 0, ',', '.') }}</td>
                    <td>
                        @if ($m->is_available)
                            <span class="tag">Tersedia</span>
                        @else
                            <span class="tag">Tidak tersedia</span>
                        @endif
                    </td>
                    <td class="aksi">
                        <a href="{{ route('admin.menus.edit', $m) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.menus.availability', $m) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="tautan">{{ $m->is_available ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.menus.destroy', $m) }}" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tautan">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('admin.manage._halaman', ['paginator' => $menus])
@endsection
