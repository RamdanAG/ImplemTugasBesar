<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Menora</title>
</head>
<body style="font-family: system-ui, sans-serif; padding: 24px;">
    <h1>Dashboard (sementara)</h1>
    <p>Login berhasil. Isi dashboard dibuat di Tahap 4.</p>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>
