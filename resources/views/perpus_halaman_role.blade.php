<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3efe6; padding: 40px 16px; margin: 0; }
        .box { max-width: 600px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid #8e5b2c; }
        h1 { color: #5d3a1a; margin-top: 0; font-size: 24px; }
        .btn { display: inline-block; margin-top: 15px; padding: 8px 14px; background: #5d3a1a; color: #fff; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>{{ $judul }}</h1>
        <p>{{ $isi }}</p>
        <p>Login sebagai: <b>{{ Auth::user()->name }}</b> ({{ Auth::user()->role }})</p>
        <a href="{{ url('/perpus/dashboard') }}" class="btn">&laquo; Kembali ke Dashboard</a>
    </div>
</body>
</html>
