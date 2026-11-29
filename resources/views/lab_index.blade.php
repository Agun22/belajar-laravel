<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; margin: 0; padding: 30px 16px; color: #333; }
        .container { max-width: 960px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; margin-top: 0; font-size: 24px; border-bottom: 3px solid #16a085; padding-bottom: 10px; }
        .nav-filter { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 15px; }
        .nav-filter a { padding: 7px 14px; border-radius: 20px; text-decoration: none; background: #ecf0f1; color: #2c3e50; font-size: 14px; }
        .nav-filter a.aktif { background: #16a085; color: #fff; font-weight: bold; }
        .info-box { background: #e8f8f5; border-left: 4px solid #16a085; padding: 12px 15px; margin-bottom: 15px; border-radius: 4px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 13px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #2c3e50; color: #fff; }
        tr:hover { background: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #fff; white-space: nowrap; }
        .badge-hijau { background: #27ae60; }
        .badge-merah { background: #e74c3c; }
        .btn-detail { background: #3498db; color: #fff; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; white-space: nowrap; }
        .kosong { text-align: center; color: #888; padding: 20px; }
        .kembali { display: inline-block; margin-top: 18px; color: #2c3e50; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $judul_halaman }}</h1>

        <div class="nav-filter">
            <a href="{{ url('/laboratorium') }}" class="{{ $filter_aktif === 'Semua' ? 'aktif' : '' }}">Semua Lab</a>
            <a href="{{ url('/laboratorium/status/Tersedia') }}" class="{{ $filter_aktif === 'Tersedia' ? 'aktif' : '' }}">Tersedia</a>
            <a href="{{ url('/laboratorium/status/Maintenance') }}" class="{{ $filter_aktif === 'Sedang Maintenance' ? 'aktif' : '' }}">Maintenance</a>
        </div>

        <div class="info-box">
            Menampilkan <b>{{ count($daftar_lab) }} laboratorium</b> dengan akumulasi total <b>{{ $total_pc }} unit PC</b>.
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Laboratorium</th>
                        <th>Penanggung Jawab</th>
                        <th>Kapasitas PC</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar_lab as $lab)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><b>{{ $lab['kode_lab'] }}</b></td>
                            <td>{{ $lab['nama_lab'] }}</td>
                            <td>{{ $lab['penanggung_jawab'] }}</td>
                            <td>{{ $lab['kapasitas_pc'] }} PC</td>
                            <td>
                                @if ($lab['status'] === 'Tersedia')
                                    <span class="badge badge-hijau">Tersedia</span>
                                @else
                                    <span class="badge badge-merah">{{ $lab['status'] }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn-detail">Lihat Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="kosong">Tidak ada laboratorium dengan status ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ url('/laboratorium/laporan') }}" class="kembali">Laporan &amp; Export (PDF/Excel)</a>
        <a href="{{ url('/daftar-tugas') }}" class="kembali">&laquo; Kembali ke Daftar Tugas &amp; Latihan</a>
    </div>
</body>
</html>
