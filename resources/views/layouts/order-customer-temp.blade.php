<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pesanan') - Menora</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; color: #111; background: #fff; }
        header { padding: 12px 20px; border-bottom: 1px solid #111; display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
        header strong { margin-right: auto; }
        header a { color: #111; text-decoration: none; }
        header a:hover { text-decoration: underline; }
        main { max-width: 480px; margin: 0 auto; padding: 20px; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        h2 { font-size: 16px; margin: 24px 0 8px; }
        .kecil { color: #666; font-size: 14px; margin: 0; }
        .baris { display: flex; gap: 8px; align-items: center; justify-content: space-between; flex-wrap: wrap; padding: 10px 0; border-bottom: 1px solid #ddd; }
        .baris.total { border-bottom: 1px solid #111; font-weight: 600; }
        .angka { white-space: nowrap; }
        .tag { border: 1px solid #111; font-size: 12px; padding: 1px 6px; margin-left: 6px; }
        .kotak { border: 1px solid #111; padding: 12px; margin: 16px 0; font-size: 14px; }
        .pesan { border: 1px solid #111; background: #eee; padding: 10px 12px; margin: 12px 0; font-size: 14px; }
        input[type=number] { width: 64px; padding: 6px; border: 1px solid #111; font: inherit; }
        button, .tombol { display: block; width: 100%; padding: 12px; border: 1px solid #111; background: #111; color: #fff; font: inherit; text-align: center; text-decoration: none; cursor: pointer; margin-top: 16px; }
        button.kecil-btn { display: inline-block; width: auto; padding: 6px 10px; margin: 0; background: #fff; color: #111; }
        .form-baris { display: flex; gap: 6px; align-items: center; }
        .form-baris form { margin: 0; }
    </style>
    @stack('head')
</head>
<body>
    <header>
        <strong>Menora</strong>
        @if (session('qr_token'))
            <a href="{{ url('/menu/' . session('qr_token')) }}">Menu</a>
        @endif
        <a href="{{ route('cart.index') }}">Keranjang ({{ \App\Support\Cart::count() }})</a>
        @if (Route::has('order.history'))
            <a href="{{ route('order.history') }}">Pesanan saya</a>
        @endif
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
