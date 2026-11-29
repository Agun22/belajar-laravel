<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3efe6; display: flex; justify-content: center; padding: 60px 16px; margin: 0; }
        .card { background: #fff; width: 100%; max-width: 360px; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 5px solid #8e5b2c; }
        h2 { margin-top: 0; color: #5d3a1a; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 9px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 10px; background: #5d3a1a; color: #fff; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .alert-sukses { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 10px; }
        .link { text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login E-Perpustakaan</h2>

        @if (session('sukses'))
            <div class="alert-sukses">{{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ url('/perpus/login') }}">
            @csrf
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk (Login)</button>
        </form>

        <div class="link">
            Belum punya akun? <a href="{{ url('/perpus/register') }}">Daftar Akun Baru</a>
        </div>
    </div>
</body>
</html>
