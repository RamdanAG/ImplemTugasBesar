<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Menora') - Menora Admin</title>
    <link rel="stylesheet" href="{{ asset('css/menora.css') }}">
</head>
<body>
    <header class="mn-navbar">
        <div class="mn-navbar-inner">
            <a href="{{ url('/') }}" class="mn-brand">
                <span class="mn-brand-mark">M</span>
                <span>Menora</span>
                <span class="mn-brand-sub">Admin</span>
            </a>

            <nav class="mn-nav-links">
                <a href="{{ url('/') }}" class="mn-nav-link">Beranda</a>
                <a href="{{ route('admin.transactions.index') }}" class="mn-nav-link {{ request()->routeIs('admin.transactions.*') ? 'is-active' : '' }}">
                    Transaksi
                </a>
                <a href="{{ route('admin.reports.index') }}" class="mn-nav-link {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">
                    Laporan
                </a>
            </nav>
        </div>
    </header>

    <main class="mn-container mn-container--admin">
        @yield('content')
    </main>
</body>
</html>
