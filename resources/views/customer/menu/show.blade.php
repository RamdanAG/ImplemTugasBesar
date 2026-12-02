<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Menu - Menora</title>
    <link rel="stylesheet" href="{{ asset('css/menora.css') }}">
</head>
<body>
    <header class="mn-navbar">
        <div class="mn-navbar-inner mn-navbar-inner--narrow">
            <a href="{{ url('/menu/' . $table->qr_token) }}" class="mn-brand">
                <span class="mn-brand-mark">M</span>
                <span>Menora</span>
            </a>
            <nav class="mn-nav-links">
                <span class="mn-badge mn-badge--neutral">Meja {{ $table->table_number }}</span>
                @if (Route::has('cart.index'))
                    <a href="{{ route('cart.index') }}" class="mn-nav-link">
                        Keranjang
                        <span class="mn-nav-badge">{{ \App\Support\Cart::count() }}</span>
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="mn-container">
        <a class="mn-back-link" href="{{ url('/menu/' . $table->qr_token) }}">
            &larr; Kembali ke Menu
        </a>

        <div class="mn-card">
            <div class="mn-detail-hero">
                @if ($menu->image)
                    <img
                        src="{{ asset('storage/' . $menu->image) }}"
                        alt="{{ $menu->name }}"
                    >
                @else
                    <div class="mn-menu-placeholder">
                        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path>
                            <path d="M7 2v20"></path>
                            <path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path>
                        </svg>
                        <span>Gambar belum tersedia</span>
                    </div>
                @endif
            </div>

            <div class="mn-flex-between" style="margin-bottom: 10px;">
                <span class="mn-badge mn-badge--neutral">
                    Kategori: {{ $menu->category->name ?? 'Tanpa kategori' }}
                </span>

                @if ($menu->is_available)
                    <span class="mn-badge mn-badge--success">Menu tersedia</span>
                @else
                    <span class="mn-badge mn-badge--danger">Menu sedang tidak tersedia.</span>
                @endif
            </div>

            <h1 class="mn-page-title">{{ $menu->name }}</h1>
            <p class="mn-page-subtitle" style="margin-bottom: 16px;">
                {{ $menu->description ?: 'Hidangan spesial pilihan Menora.' }}
            </p>

            <div class="mn-price" style="font-size: 24px; margin-bottom: 20px;">
                Rp {{ number_format($menu->price, 0, ',', '.') }}
            </div>

            @if ($menu->is_available)
                <form method="POST" action="{{ url('/cart/add') }}" class="mn-stack-md">
                    @csrf
                    <input type="hidden" name="menu_item_id" value="{{ $menu->id }}">

                    <div>
                        <label class="mn-label" for="quantity">Jumlah pesanan</label>
                        <div class="mn-qty-stepper">
                            <button type="button" class="mn-qty-btn" id="qty-minus" aria-label="Kurangi jumlah">&minus;</button>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="1"
                                min="1"
                                max="99"
                                required
                            >
                            <button type="button" class="mn-qty-btn" id="qty-plus" aria-label="Tambah jumlah">+</button>
                        </div>
                    </div>

                    <button type="submit" class="mn-btn mn-btn--primary mn-btn--block">
                        Tambah ke Keranjang
                    </button>
                </form>

                <script>
                    (function () {
                        var input = document.getElementById('quantity');
                        document.getElementById('qty-minus').addEventListener('click', function () {
                            var val = parseInt(input.value || '1', 10);
                            if (val > 1) input.value = val - 1;
                        });
                        document.getElementById('qty-plus').addEventListener('click', function () {
                            var val = parseInt(input.value || '1', 10);
                            if (val < 99) input.value = val + 1;
                        });
                    })();
                </script>
            @else
                <button type="button" class="mn-btn mn-btn--secondary mn-btn--block" disabled>
                    Menu Tidak Tersedia
                </button>
            @endif
        </div>
    </main>
</body>
</html>
