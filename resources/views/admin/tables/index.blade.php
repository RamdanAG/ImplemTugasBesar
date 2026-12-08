@extends('layouts.admin-manage-temp')

@section('title', 'Meja')

@push('styles')
    @include('admin.manage._styles')
@endpush

@section('content')
    <h1>Meja</h1>

    <p><a class="tombol" href="{{ route('admin.tables.create') }}">Tambah meja</a></p>

    <table>
        <thead>
            <tr>
                <th>Nomor meja</th>
                <th>Status</th>
                <th>Token</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tables as $t)
                <tr>
                    <td>{{ $t->table_number }}</td>
                    <td>
                        @if ($t->is_active)
                            <span class="tag">Aktif</span>
                        @else
                            <span class="tag">Nonaktif</span>
                        @endif
                    </td>
                    <td class="kecil">{{ substr($t->qr_token, 0, 6) }}...</td>
                    <td class="aksi">
                        <a href="{{ route('admin.tables.edit', $t) }}">Ubah</a>
                        @if (Route::has('admin.tables.qr'))
                            <a href="{{ route('admin.tables.qr', $t) }}">QR</a>
                        @endif
                        <form method="POST" action="{{ route('admin.tables.active', $t) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="tautan">{{ $t->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada meja.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('admin.manage._halaman', ['paginator' => $tables])
@endsection
