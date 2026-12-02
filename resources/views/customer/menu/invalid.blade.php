<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Tidak Valid - Menora</title>
    <link rel="stylesheet" href="{{ asset('css/menora.css') }}">
</head>
<body>
    <header class="mn-navbar">
        <div class="mn-navbar-inner mn-navbar-inner--narrow">
            <a href="{{ url('/') }}" class="mn-brand">
                <span class="mn-brand-mark">M</span>
                <span>Menora</span>
            </a>
        </div>
    </header>

    <main class="mn-container mn-container--center">
        <div class="mn-card mn-empty" style="max-width: 440px; width: 100%;">
            <div class="mn-empty-icon mn-empty-icon--danger">⚠️</div>
            <h1>QR Code Tidak Valid</h1>
            <p>
                Maaf, QR Code yang Anda pindai tidak valid atau meja sudah tidak aktif.
            </p>
            <p style="margin-top: 10px;">
                Silakan hubungi pelayan untuk mendapatkan QR Code yang benar.
            </p>
            <div style="margin-top: 20px;">
                <a href="{{ url('/') }}" class="mn-btn mn-btn--secondary">Kembali ke Beranda</a>
            </div>
        </div>
    </main>
</body>
</html>
