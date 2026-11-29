<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris Laboratorium</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef1f5; margin: 0; padding: 30px 16px; color: #2c3e50; }
        .container { max-width: 1040px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin: 0 0 4px; border-bottom: 3px solid #16a085; padding-bottom: 10px; }
        .sub { color: #5f6b7a; font-size: 14px; margin: 8px 0 18px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
        .toolbar form { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .aksi { display: flex; gap: 6px; flex-wrap: wrap; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: #fff; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #34495e; }
        .btn-preview { background: #e67e22; }
        .btn-pdf { background: #e74c3c; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #3498db; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 760px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; font-size: 14px; vertical-align: top; }
        th { background: #2c3e50; color: #fff; }
        .text-right { text-align: right; }
        .badge { padding: 4px 9px; border-radius: 10px; color: #fff; font-size: 12px; font-weight: bold; white-space: nowrap; }
        .bg-tersedia { background: #27ae60; }
        .bg-maintenance { background: #c0392b; }
        .summary-box { margin-top: 20px; padding: 15px; background: #e8f6f3; border-left: 5px solid #16a085; border-radius: 5px; line-height: 1.8; }
        .kosong { text-align: center; color: #7f8c8d; padding: 20px; }
        .navigasi { margin-top: 22px; display: flex; gap: 8px; flex-wrap: wrap; }
        .navigasi a { padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; }

        /* Saat dicetak: tombol, filter, dan navigasi disembunyikan */
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
            table { min-width: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Laporan Inventaris Laboratorium Komputer (Status: {{ $filter_aktif }})</h2>
        <p class="sub">Program Studi Teknik Informatika. Data diambil dari Model Laboratorium.</p>

        <!-- Filter dan tombol export (disembunyikan saat dicetak) -->
        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/laboratorium/laporan') }}">
                <label for="status"><b>Filter Status:</b></label>
                <select name="status" id="status">
                    <option value="Semua" {{ $filter_aktif == 'Semua' ? 'selected' : '' }}>Semua Laboratorium</option>
                    <option value="Tersedia" {{ $filter_aktif == 'Tersedia' ? 'selected' : '' }}>Tersedia Saja</option>
                    <option value="Maintenance" {{ $filter_aktif == 'Maintenance' ? 'selected' : '' }}>Sedang Maintenance Saja</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan Filter</button>
            </form>

            <div class="aksi">
                <a href="{{ url('/laboratorium/laporan/pdf?status=' . $filter_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/laboratorium/laporan/pdf?status=' . $filter_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/laboratorium/laporan/excel?status=' . $filter_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button type="button" onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Laboratorium</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-right">Kapasitas PC</th>
                        <th>Status</th>
                        <th>Fasilitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar_lab as $lab)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><b>{{ $lab['kode_lab'] }}</b></td>
                        <td>{{ $lab['nama_lab'] }}</td>
                        <td>{{ $lab['penanggung_jawab'] }}</td>
                        <td class="text-right">{{ $lab['kapasitas_pc'] }} unit</td>
                        <td>
                            @if ($lab['status'] === 'Tersedia')
                                <span class="badge bg-tersedia">Tersedia</span>
                            @else
                                <span class="badge bg-maintenance">Sedang Maintenance</span>
                            @endif
                        </td>
                        <td>{{ $lab['fasilitas'] }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="kosong">Tidak ada laboratorium dengan status ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="summary-box">
            <b>Jumlah Laboratorium:</b> {{ $rekap['jumlah_lab'] }} ruang <br>
            <b>Total Unit PC:</b> {{ $rekap['total_pc'] }} unit <br>
            <b>PC Siap Pakai:</b> {{ $rekap['pc_siap'] }} unit <br>
            <b>PC Dalam Maintenance:</b> {{ $rekap['pc_maintenance'] }} unit
        </div>

        <div class="navigasi no-print">
            <a href="{{ url('/laboratorium') }}">&laquo; Direktori Laboratorium</a>
            <a href="{{ url('/daftar-tugas') }}">Daftar Tugas &amp; Latihan</a>
        </div>
    </div>
</body>
</html>
