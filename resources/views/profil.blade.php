<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - {{ $profil['nama'] }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin: 0; padding: 40px 16px; color: #333; }
        .kartu { max-width: 520px; margin: auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .kepala { background: #2c3e50; color: #fff; padding: 22px 26px; }
        .kepala h2 { margin: 0; }
        .kepala p { margin: 4px 0 0; opacity: .85; }
        .isi { padding: 22px 26px; }
        .baris { margin-bottom: 10px; }
        .label { display: inline-block; width: 120px; font-weight: bold; color: #555; }
        .minat .tag { display: inline-block; background: #e8f1fb; color: #1f5f99; padding: 4px 10px; border-radius: 12px; font-size: 13px; margin: 4px 4px 0 0; }
        .btn { display: inline-block; margin-top: 18px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="kartu">
        <div class="kepala">
            <h2>{{ $profil['nama'] }}</h2>
            <p>Mahasiswa {{ $profil['prodi'] }}</p>
        </div>
        <div class="isi">
            <div class="baris"><span class="label">NIM</span>: {{ $profil['nim'] }}</div>
            <div class="baris"><span class="label">Angkatan</span>: {{ $profil['angkatan'] }}</div>
            <div class="baris"><span class="label">Email</span>: {{ $profil['email'] }}</div>
            <div class="baris minat"><span class="label">Minat</span>:
                @foreach ($profil['minat'] as $minat)
                    <span class="tag">{{ $minat }}</span>
                @endforeach
            </div>
            <a href="{{ url('/daftar-tugas') }}" class="btn">&laquo; Daftar Tugas &amp; Latihan</a>
        </div>
    </div>
</body>
</html>
