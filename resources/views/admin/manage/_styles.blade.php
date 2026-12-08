<style>
    h1 { font-size: 22px; margin: 0 0 16px; }
    th.angka, td.angka { text-align: right; white-space: nowrap; }
    .aksi { white-space: nowrap; }
    .aksi form { display: inline; margin: 0; }
    .aksi a, .aksi button.tautan { color: #111; background: none; border: 0; padding: 0; font: inherit; text-decoration: underline; cursor: pointer; margin-right: 10px; }
    .tombol, button.tombol { display: inline-block; padding: 8px 14px; border: 1px solid #111; background: #111; color: #fff; font: inherit; text-decoration: none; cursor: pointer; }
    .tombol.polos { background: #fff; color: #111; }
    .tag { border: 1px solid #111; font-size: 12px; padding: 1px 6px; }
    .kecil { color: #666; font-size: 13px; }
    .field { margin-bottom: 16px; max-width: 480px; }
    .field label { display: block; font-size: 14px; margin-bottom: 4px; }
    .field input[type=text], .field input[type=number], .field input[type=file], .field select, .field textarea { width: 100%; padding: 8px; border: 1px solid #111; background: #fff; font: inherit; }
    .field textarea { min-height: 90px; }
    .cek { display: flex; gap: 8px; align-items: center; font-size: 14px; }
    .gambar-kecil { width: 48px; height: 48px; object-fit: cover; border: 1px solid #111; display: block; }
    .tanpa-gambar { width: 48px; height: 48px; border: 1px solid #111; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #666; }
    .nav-halaman { display: flex; justify-content: space-between; margin-top: 16px; }
    .nav-halaman a { color: #111; }
    .qr-kotak { border: 1px solid #111; padding: 16px; display: inline-block; background: #fff; }
    .qr-kotak svg { display: block; max-width: 100%; height: auto; }
    @media print {
        header, .tidak-dicetak, .pesan { display: none !important; }
        main { padding: 0; }
    }
</style>
