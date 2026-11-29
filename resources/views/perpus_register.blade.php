<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3efe6; display: flex; justify-content: center; padding: 50px 16px; margin: 0; }
        .card { background: #fff; width: 100%; max-width: 380px; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 5px solid #8e5b2c; }
        h2 { margin-top: 0; color: #5d3a1a; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 9px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 10px; background: #8e5b2c; color: #fff; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .error { color: #c0392b; font-size: 13px; background: #fdecea; padding: 10px; border-radius: 5px; }
        .link { text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Registrasi E-Perpustakaan</h2>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $err)
                    <div>&bull; {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ url('/perpus/register') }}">
            @csrf
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>

            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@kampus.ac.id" required>

            <label for="password">Password (Min. 6 Karakter)</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>

            <label for="role">Daftar Sebagai</label>
            <select id="role" name="role" required>
                <option value="anggota" {{ old('role') === 'anggota' ? 'selected' : '' }}>Anggota (Mahasiswa Peminjam)</option>
                <option value="pustakawan" {{ old('role') === 'pustakawan' ? 'selected' : '' }}>Pustakawan (Pengelola)</option>
            </select>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <div class="link">
            Sudah punya akun? <a href="{{ url('/perpus/login') }}">Login di sini</a>
        </div>
    </div>
</body>
</html>
