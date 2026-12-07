<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - Menora</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; color: #111; background: #fff; }
        main { max-width: 360px; margin: 80px auto; padding: 0 20px; }
        h1 { font-size: 22px; margin: 0 0 20px; }
        label { display: block; font-size: 14px; margin: 14px 0 4px; }
        input[type=email], input[type=password] { width: 100%; padding: 10px; border: 1px solid #111; font: inherit; }
        button { width: 100%; margin-top: 20px; padding: 12px; border: 1px solid #111; background: #111; color: #fff; font: inherit; cursor: pointer; }
        .pesan { border: 1px solid #111; background: #eee; padding: 10px 12px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
    <main>
        <h1>Masuk Admin Menora</h1>

        @if ($errors->any())
            <div class="pesan">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
