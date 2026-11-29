<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laboratorium - {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; margin: 0; padding: 40px 16px; }
        .card { max-width: 600px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #16a085; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .row { margin-bottom: 12px; line-height: 1.6; display: flex; gap: 8px; }
        .label { font-weight: bold; min-width: 150px; color: #555; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #fff; }
        .badge-hijau { background: #27ae60; }
        .badge-merah { background: #e74c3c; }
        .fasilitas-box { background: #f8f9fa; padding: 15px; border-radius: 6px; border: 1px solid #e9ecef; margin-top: 15px; line-height: 1.6; }
        .aksi { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; }
        .btn { display: inline-block; background: #2c3e50; color: #fff; padding: 8px 16px; text-decoration: none; border-radius: 5px; }
        .btn-simulasi { background: #16a085; }
        @media (max-width: 480px) { .row { flex-direction: column; gap: 2px; } }
    </style>
</head>
<body>
    <div class="card">
        <h2>Detail Laboratorium</h2>

        <div class="row"><span class="label">Kode Lab</span><b>{{ $lab['kode_lab'] }}</b></div>
        <div class="row"><span class="label">Nama Lab</span>{{ $lab['nama_lab'] }}</div>
        <div class="row"><span class="label">Penanggung Jawab</span>{{ $lab['penanggung_jawab'] }}</div>
        <div class="row"><span class="label">Kapasitas PC</span>{{ $lab['kapasitas_pc'] }} unit</div>
        <div class="row">
            <span class="label">Status</span>
            @if ($lab['status'] === 'Tersedia')
                <span class="badge badge-hijau">Tersedia</span>
            @else
                <span class="badge badge-merah">{{ $lab['status'] }}</span>
            @endif
        </div>

        <div class="fasilitas-box">
            <b>Fasilitas:</b><br>
            {{ $lab['fasilitas'] }}
        </div>

        <div class="aksi">
            <a href="{{ url('/laboratorium') }}" class="btn">&laquo; Kembali ke Direktori Laboratorium</a>
            <a href="{{ url('/laboratorium/simulasi/' . $lab['kode_lab']) }}" class="btn btn-simulasi">Simulasi Sesi Praktikum</a>
        </div>
    </div>
</body>
</html>
