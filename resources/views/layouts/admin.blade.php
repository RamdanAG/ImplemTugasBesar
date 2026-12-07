<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Menora</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; color: #111; background: #fff; }
        header { padding: 14px 24px; border-bottom: 1px solid #111; display: flex; gap: 24px; align-items: center; flex-wrap: wrap; }
        header strong { font-size: 18px; }
        header nav { display: flex; gap: 16px; flex-wrap: wrap; flex: 1; }
        header a { color: #111; text-decoration: none; }
        header a:hover, header a.aktif { text-decoration: underline; }
        header form { margin: 0; }
        header button { border: 1px solid #111; background: #fff; padding: 6px 12px; font: inherit; cursor: pointer; }
        main { max-width: 1000px; margin: 0 auto; padding: 24px; }
        h2 { font-size: 16px; margin: 24px 0 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #ddd; vertical-align: middle; }
        th { border-bottom: 1px solid #111; }
        .pesan { border: 1px solid #111; background: #eee; padding: 10px 12px; margin-bottom: 16px; font-size: 14px; }
        .ringkasan { border: 1px solid #111; padding: 10px 12px; margin-bottom: 16px; display: flex; gap: 32px; flex-wrap: wrap; }
        .ringkasan span { display: block; font-size: 13px; color: #666; }
        .ringkasan strong { font-size: 20px; }
    </style>
    @stack('styles')
</head>
<body>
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
        <strong>Menora Admin</strong>
        <nav>
            @foreach ($menuNav as [$label, $nama, $pola])
                @if (Route::has($nama))
                    <a href="{{ route($nama) }}" class="{{ request()->routeIs($pola) ? 'aktif' : '' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </header>

    <main>
        @if (session('success'))
            <div class="pesan">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="pesan">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="pesan">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
