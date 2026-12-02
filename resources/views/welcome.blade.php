@php
    $activeTables = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('restaurant_tables')) {
            $activeTables = \App\Models\RestaurantTable::where('is_active', true)
                ->orderBy('table_number')
                ->get();
        }
    } catch (\Throwable $e) {
        $activeTables = collect();
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menora - Sistem Pemesanan Restoran</title>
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
                <a href="{{ route('cart.index') }}" class="mn-nav-link">
                    Keranjang
                    <span class="mn-nav-badge">{{ \App\Support\Cart::count() }}</span>
                </a>
                <a href="{{ route('order.history') }}" class="mn-nav-link">Pesanan saya</a>
                <a href="{{ route('admin.transactions.index') }}" class="mn-nav-link">Admin Transaksi</a>
                <a href="{{ route('admin.reports.index') }}" class="mn-nav-link">Admin Laporan</a>
            </nav>
        </div>
    </header>

    <main class="mn-container mn-container--menu">
        <section class="mn-hero">
            <div class="mn-hero-top">
                <div>
                    <h1>Selamat Datang di Menora</h1>
                    <p>Portal pemesanan menu berbasis QR meja, keranjang, checkout, simulasi pembayaran, dan laporan admin.</p>
                </div>
                <span class="mn-table-pill">Preview Interface</span>
            </div>
        </section>

        <div class="mn-menu-grid">
            <section class="mn-card">
                <div class="mn-flex-between" style="margin-bottom: 10px;">
                    <h2 class="mn-section-title" style="margin: 0;">Halaman Pelanggan</h2>
                    <span class="mn-badge mn-badge--success">Siap digunakan</span>
                </div>
                <p class="mn-muted" style="margin: 0 0 14px;">
                    Pelanggan masuk melalui QR Code meja (<code>/menu/{qrToken}</code>), memilih menu, menambah ke keranjang, checkout, lalu membayar secara simulasi.
                </p>

                @if ($activeTables->isNotEmpty())
                    <p class="mn-label">Pilih meja aktif untuk langsung mencoba menu:</p>
                    <div class="mn-actions-inline" style="margin-bottom: 16px;">
                        @foreach ($activeTables as $table)
                            <a href="{{ url('/menu/' . $table->qr_token) }}" class="mn-btn mn-btn--primary mn-btn--sm">
                                Meja {{ $table->table_number }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="mn-alert mn-alert--warning">
                        Belum ada data meja aktif di database. Jalankan migrasi &amp; seeder agar tombol meja muncul otomatis di sini.
                    </div>
                @endif

                <div class="mn-line-list">
                    <a href="{{ route('cart.index') }}" class="mn-line-item">
                        <div>
                            <strong>Keranjang Belanja</strong>
                            <div class="mn-muted"><code>/cart</code></div>
                        </div>
                        <span class="mn-btn mn-btn--secondary mn-btn--sm">Buka</span>
                    </a>
                    <a href="{{ route('order.history') }}" class="mn-line-item">
                        <div>
                            <strong>Riwayat Pesanan Saya</strong>
                            <div class="mn-muted"><code>/orders</code> (berdasarkan session perangkat)</div>
                        </div>
                        <span class="mn-btn mn-btn--secondary mn-btn--sm">Buka</span>
                    </a>
                </div>
            </section>

            <section class="mn-card">
                <div class="mn-flex-between" style="margin-bottom: 10px;">
                    <h2 class="mn-section-title" style="margin: 0;">Halaman Admin</h2>
                    <span class="mn-badge mn-badge--info">Bisa diakses langsung</span>
                </div>
                <p class="mn-muted" style="margin: 0 0 14px;">
                    Halaman monitoring transaksi dan laporan penjualan sudah aktif dan dapat diakses tanpa login sementara menunggu integrasi auth.
                </p>

                <div class="mn-line-list">
                    <a href="{{ route('admin.transactions.index') }}" class="mn-line-item">
                        <div>
                            <strong>Riwayat Transaksi</strong>
                            <div class="mn-muted"><code>/admin/transactions</code> &middot; Filter &amp; Ekspor CSV</div>
                        </div>
                        <span class="mn-btn mn-btn--dark mn-btn--sm">Buka</span>
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="mn-line-item">
                        <div>
                            <strong>Laporan Penjualan</strong>
                            <div class="mn-muted"><code>/admin/reports</code> &middot; Harian, Bulanan &amp; Menu Terlaris</div>
                        </div>
                        <span class="mn-btn mn-btn--dark mn-btn--sm">Buka</span>
                    </a>
                </div>

                <div class="mn-note">
                    Catatan: Halaman <code>/checkout</code>, <code>/payment/{orderNumber}</code>, dan <code>/order/{orderNumber}</code> diakses mengikuti alur setelah memilih menu dari QR meja dan membuat pesanan.
                </div>
            </section>
        </div>
    </main>
</body>
</html>
