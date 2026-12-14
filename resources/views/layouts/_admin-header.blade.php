@php
    $menuNav = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['Menu', 'admin.menus.index', 'admin.menus.*'],
        ['Kategori', 'admin.categories.index', 'admin.categories.*'],
        ['Meja', 'admin.tables.index', 'admin.tables.*'],
        ['Transaksi', 'admin.transactions.index', 'admin.transactions.*'],
        ['Laporan', 'admin.reports.index', 'admin.reports.*'],
    ];
@endphp

<header>
    <strong>
        @if (Route::has('admin.dashboard'))
            <a href="{{ route('admin.dashboard') }}">Menora Admin</a>
        @else
            Menora Admin
        @endif
    </strong>
    <nav>
        @foreach ($menuNav as [$label, $nama, $pola])
            @if (Route::has($nama))
                <a href="{{ route($nama) }}" class="{{ request()->routeIs($pola) ? 'aktif' : '' }}">{{ $label }}</a>
            @endif
        @endforeach
    </nav>
    @if (Route::has('admin.logout'))
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    @endif
</header>
