<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kampus</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin: 0; padding: 40px 16px; color: #333; }
        .kartu { max-width: 560px; margin: auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 3px solid #2980b9; padding-bottom: 10px; }
        .baris { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #eee; }
        .baris:last-of-type { border-bottom: none; }
        .label { min-width: 110px; font-weight: bold; color: #555; }
        a { color: #2980b9; }
        .btn { display: inline-block; margin-top: 18px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="kartu">
        <h2>Kontak Kampus</h2>
        <div class="baris"><span class="label">Alamat</span><span>Jl. Pendidikan Raya No. 10, Gedung Fakultas Ilmu Komputer, Tangerang Selatan</span></div>
        <div class="baris"><span class="label">Telepon</span><span>(021) 7412 5500</span></div>
        <div class="baris"><span class="label">Email Resmi</span><span><a href="mailto:informatika@kampus.ac.id">informatika@kampus.ac.id</a></span></div>
        <div class="baris"><span class="label">Jam Layanan</span><span>Senin sampai Jumat, 08.00 - 16.00 WIB</span></div>
        <a href="{{ url('/daftar-tugas') }}" class="btn">&laquo; Daftar Tugas &amp; Latihan</a>
    </div>
</body>
</html>
