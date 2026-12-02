<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Menora</title>
    <link rel="stylesheet" href="{{ asset('css/menora.css') }}">
</head>
<body>
    <header class="mn-navbar">
        <div class="mn-navbar-inner mn-navbar-inner--menu">
            <a href="{{ url('/') }}" class="mn-brand">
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
                @if (Route::has('order.history'))
                    <a href="{{ route('order.history') }}" class="mn-nav-link">Pesanan saya</a>
                @endif
            </nav>
        </div>
    </header>

    <main class="mn-container mn-container--menu">
        <section class="mn-hero">
            <div class="mn-hero-top">
                <div>
                    <h1>Menu Menora</h1>
                    <p>Silakan pilih hidangan dan minuman favorit Anda langsung dari meja.</p>
                </div>
                <div class="mn-table-pill">
                    <span>Nomor Meja:</span>
                    <strong>{{ $table->table_number }}</strong>
                </div>
            </div>
        </section>

        <form class="mn-filter-bar" method="GET" action="{{ url('/menu/' . $table->qr_token) }}">
            <div class="mn-filter-field">
                <label class="mn-label" for="search-q">Cari menu</label>
                <input
                    id="search-q"
                    type="text"
                    name="q"
                    class="mn-input"
                    placeholder="Cari nama atau deskripsi menu..."
                    value="{{ $kata }}"
                >
            </div>

            <div class="mn-filter-field">
                <label class="mn-label" for="search-kategori">Kategori</label>
                <select id="search-kategori" name="kategori" class="mn-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ $kategoriId == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mn-actions-inline">
                <button type="submit" class="mn-btn mn-btn--primary">Cari Menu</button>
                @if ($kata !== '' || $kategoriId > 0)
                    <a href="{{ url('/menu/' . $table->qr_token) }}" class="mn-btn mn-btn--secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="mn-flex-between" style="margin-bottom: 14px;">
            <h2 class="mn-section-title" style="margin: 0;">Daftar Menu</h2>
            <span class="mn-muted">{{ $menus->count() }} menu ditampilkan</span>
        </div>

        @if ($menus->isEmpty())
            <div class="mn-card mn-empty">
                <div class="mn-empty-icon">🍽️</div>
                <h2>Menu tidak ditemukan</h2>
                <p>Silakan coba kata kunci atau kategori lain.</p>
            </div>
        @else
            <div class="mn-menu-grid">
                @foreach ($menus as $menu)
                    <article class="mn-menu-card {{ $menu->is_available ? '' : 'is-unavailable' }}">
                        <div class="mn-menu-thumb">
                            @if ($menu->image)
                                <img
                                    src="{{ asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                >
                            @else
                                <div class="mn-menu-placeholder">
                                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path>
                                        <path d="M7 2v20"></path>
                                        <path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path>
                                    </svg>
                                    <span>Gambar belum tersedia</span>
                                </div>
                            @endif

                            @if ($menu->category)
                                <span class="mn-badge mn-badge--neutral mn-menu-thumb-cat">{{ $menu->category->name }}</span>
                            @endif

                            @if ($menu->is_available)
                                <span class="mn-badge mn-badge--success mn-menu-thumb-badge">Tersedia</span>
                            @else
                                <span class="mn-badge mn-badge--danger mn-menu-thumb-badge">Tidak tersedia</span>
                            @endif
                        </div>

                        <div class="mn-menu-body">
                            <h3 class="mn-menu-title">{{ $menu->name }}</h3>
                            <p class="mn-menu-desc">{{ $menu->description ?: 'Hidangan spesial pilihan Menora.' }}</p>

                            <div class="mn-menu-footer">
                                <span class="mn-price">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </span>

                                <a
                                    class="mn-btn mn-btn--dark mn-btn--sm"
                                    href="{{ url('/menu/' . $table->qr_token . '/item/' . $menu->id) }}"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
