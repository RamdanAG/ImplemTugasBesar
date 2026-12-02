<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Tidak Ditemukan - Menora</title>
    <link rel="stylesheet" href="{{ asset('css/menora.css') }}">
</head>
<body>
    <header class="mn-navbar">
        <div class="mn-navbar-inner mn-navbar-inner--narrow">
            <a href="{{ url('/menu/' . $table->qr_token) }}" class="mn-brand">
                <span class="mn-brand-mark">M</span>
                <span>Menora</span>
            </a>
        </div>
    </header>

    <main class="mn-container mn-container--center">
        <div class="mn-card mn-empty" style="max-width: 440px; width: 100%;">
            <div class="mn-empty-icon mn-empty-icon--danger">🍽️</div>
            <h1>Menu Tidak Ditemukan</h1>
            <p>
                Maaf, menu yang Anda cari tidak ditemukan atau sudah tidak tersedia dalam daftar menu.
            </p>
            <div style="margin-top: 20px;">
                <a href="{{ url('/menu/' . $table->qr_token) }}" class="mn-btn mn-btn--primary">
                    Kembali ke Daftar Menu
                </a>
            </div>
        </div>
    </main>
</body>
</html>
