<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pembayaran') - Menora</title>
    <link rel="stylesheet" href="{{ asset('css/menora.css') }}">
</head>
<body>
    <header class="mn-navbar">
        <div class="mn-navbar-inner mn-navbar-inner--narrow">
            <a href="{{ url('/') }}" class="mn-brand">
                <span class="mn-brand-mark">M</span>
                <span>Menora</span>
            </a>
            <span class="mn-brand-sub">Pembayaran</span>
        </div>
    </header>

    <main class="mn-container">
        @if (session('info'))
            <div class="mn-alert mn-alert--info">{{ session('info') }}</div>
        @endif

        @if ($errors->any())
            <div class="mn-alert mn-alert--error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
