<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3efe6; padding: 40px 16px; margin: 0; }
        .box { max-width: 650px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid #8e5b2c; }
        h2 { color: #5d3a1a; margin-top: 0; }
        .badge { padding: 4px 10px; border-radius: 12px; color: #fff; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-pustakawan { background: #8e44ad; }
        .bg-anggota { background: #27ae60; }
        .bg-lain { background: #7f8c8d; }
        .menu-box { margin-top: 20px; padding: 15px; background: #faf7f2; border: 1px solid #e5dccd; border-radius: 6px; }
        .menu-box h4 { margin-top: 0; }
        .btn { display: inline-block; padding: 8px 14px; background: #5d3a1a; color: #fff; text-decoration: none; border-radius: 5px; margin: 0 10px 8px 0; font-size: 14px; }
        .btn-logout { background: #e74c3c; color: #fff; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Selamat Datang di E-Perpustakaan, {{ Auth::user()->name }}!</h2>
        <p>
            Email Aktif: <b>{{ Auth::user()->email }}</b><br>
            Role Kamu:
            @if (Auth::user()->role === 'pustakawan')
                <span class="badge bg-pustakawan">Pustakawan</span>
            @elseif (Auth::user()->role === 'anggota')
                <span class="badge bg-anggota">Anggota</span>
            @else
                <span class="badge bg-lain">{{ Auth::user()->role }}</span>
            @endif
        </p>

        <div class="menu-box">
            <h4>Menu Perpustakaan:</h4>
            <a href="{{ url('/perpus/kelola-buku') }}" class="btn">Kelola Buku (Pustakawan)</a>
            <a href="{{ url('/perpus/pinjam-buku') }}" class="btn">Pinjam Buku (Anggota)</a>
            <a href="{{ url('/perpus/katalog-api') }}" class="btn">Katalog Buku via API</a>
        </div>

        <form method="POST" action="{{ url('/perpus/logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Keluar (Logout)</button>
        </form>
    </div>
</body>
</html>
