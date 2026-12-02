<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pesanan') - Menora</title>
    <link rel="stylesheet" href="{{ asset('css/menora.css') }}">
    @stack('head')
</head>
<body>
    <header class="mn-navbar">
        <div class="mn-navbar-inner mn-navbar-inner--narrow">
            <a href="{{ session('qr_token') ? url('/menu/' . session('qr_token')) : url('/') }}" class="mn-brand">
                <span class="mn-brand-mark">M</span>
                <span>Menora</span>
            </a>

            <nav class="mn-nav-links">
                @if (session('qr_token'))
                    <a href="{{ url('/menu/' . session('qr_token')) }}" class="mn-nav-link">Menu</a>
                @endif
                <a href="{{ route('cart.index') }}" class="mn-nav-link {{ request()->routeIs('cart.*') ? 'is-active' : '' }}">
                    Keranjang
                    <span class="mn-nav-badge">{{ \App\Support\Cart::count() }}</span>
                </a>
                @if (Route::has('order.history'))
                    <a href="{{ route('order.history') }}" class="mn-nav-link {{ request()->routeIs('order.*') ? 'is-active' : '' }}">
                        Pesanan saya
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="mn-container">
        @if (session('success'))
            <div class="mn-alert mn-alert--success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mn-alert mn-alert--error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mn-alert mn-alert--error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
