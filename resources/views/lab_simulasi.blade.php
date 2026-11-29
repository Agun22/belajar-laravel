<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Sesi Praktikum - {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; margin: 0; padding: 40px 16px; }
        .card { max-width: 600px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
        form { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin: 15px 0; }
        input { padding: 8px; border: 1px solid #ccc; border-radius: 5px; width: 120px; }
        button { padding: 8px 14px; background: #16a085; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        .uji { font-size: 13px; color: #555; line-height: 1.8; }
        .btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Simulasi Sesi Praktikum</h2>

        @if ($pesan_error)
            <div class="alert-error">
                <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
                {{ $pesan_error }}
            </div>
        @endif

        <p><b>Laboratorium:</b> {{ $lab['kode_lab'] }} - {{ $lab['nama_lab'] }}</p>
        <p><b>Kapasitas PC:</b> {{ $lab['kapasitas_pc'] }} unit</p>

        <form method="GET" action="{{ url('/laboratorium/simulasi/' . $lab['kode_lab']) }}">
            <label for="mahasiswa">Jumlah mahasiswa:</label>
            <input type="text" id="mahasiswa" name="mahasiswa" value="{{ $jumlah_mahasiswa }}">
            <button type="submit">Hitung</button>
        </form>

        @if (!$pesan_error)
            <div class="alert-sukses">
                <b>Dibutuhkan {{ $jumlah_sesi }} sesi praktikum</b><br>
                agar {{ $jumlah_mahasiswa }} mahasiswa masing-masing mendapat 1 PC.
            </div>
        @endif

        <p class="uji">
            <b>Skenario uji cepat:</b>
            <a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=100') }}">Normal (LAB01, 100 mhs)</a> &middot;
            <a href="{{ url('/laboratorium/simulasi/LAB05') }}">Kapasitas 0 (LAB05)</a> &middot;
            <a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=-5') }}">Input negatif</a> &middot;
            <a href="{{ url('/laboratorium/simulasi/LAB01?debug=1') }}">Debug dd()</a> &middot;
            <a href="{{ url('/laboratorium/simulasi/LAB99') }}">Kode palsu (404)</a>
        </p>

        <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn">&laquo; Kembali ke Detail Lab</a>
    </div>
</body>
</html>
