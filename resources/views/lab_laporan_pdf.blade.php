<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Laboratorium</title>
    <style>
        @page { margin: 28px 36px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 10px; }
        .kop-surat h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop-surat h4 { margin: 3px 0; font-size: 12px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 9px; color: #555; }
        .judul { text-align: center; font-size: 12px; font-weight: bold; text-decoration: underline; margin-bottom: 8px; }
        .meta-info { width: 100%; margin-bottom: 8px; }
        .meta-info td { padding: 2px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 4px 6px; text-align: left; vertical-align: top; }
        .data-table th { background-color: #16a085; color: #ffffff; text-align: center; }
        /* Selector dibuat lebih spesifik agar tidak kalah oleh ".data-table td { text-align: left }" */
        .data-table .text-center { text-align: center; }
        .data-table .text-right { text-align: right; }
        .status-tersedia { color: #1e8449; font-weight: bold; }
        .status-maintenance { color: #c0392b; font-weight: bold; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 14px; page-break-inside: avoid; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 48px; }
    </style>
</head>
<body>
    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h2>Laboratorium Komputer Teknik Informatika</h2>
        <h4>Direktori &amp; Inventaris Laboratorium Komputer Kampus</h4>
        <p>Gedung Fakultas Ilmu Komputer Lantai 3 | Telp. (021) 7412 5566 | Email: labkom.if@kampus.ac.id</p>
    </div>

    <div class="judul">LAPORAN INVENTARIS RUANG &amp; UNIT PC LABORATORIUM</div>

    <!-- INFORMASI LAPORAN -->
    <table class="meta-info">
        <tr>
            <td style="width: 18%;"><b>Filter Status</b></td>
            <td style="width: 32%;">: {{ $filter_aktif }}</td>
            <td style="width: 18%;"><b>Tanggal Cetak</b></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Data</b></td>
            <td>: {{ count($daftar_lab) }} Laboratorium</td>
            <td><b>Status Dokumen</b></td>
            <td>: Resmi (Otomatis dari Sistem)</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 8%;">Kode</th>
                <th style="width: 20%;">Nama Laboratorium</th>
                <th style="width: 17%;">Penanggung Jawab</th>
                <th style="width: 9%;">Kapasitas PC</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 30%;">Fasilitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_lab as $lab)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $lab['kode_lab'] }}</td>
                <td>{{ $lab['nama_lab'] }}</td>
                <td>{{ $lab['penanggung_jawab'] }}</td>
                <td class="text-right">{{ $lab['kapasitas_pc'] }} unit</td>
                <td class="text-center {{ $lab['status'] === 'Tersedia' ? 'status-tersedia' : 'status-maintenance' }}">{{ $lab['status'] }}</td>
                <td>{{ $lab['fasilitas'] }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">Tidak ada laboratorium dengan status ini.</td></tr>
            @endforelse
            <tr class="total-row">
                <td colspan="4" class="text-right">Jumlah Laboratorium</td>
                <td class="text-right">{{ $rekap['jumlah_lab'] }} ruang</td>
                <td colspan="2"></td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="text-right">PC Siap Pakai</td>
                <td class="text-right">{{ $rekap['pc_siap'] }} unit</td>
                <td colspan="2"></td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="text-right">PC Dalam Maintenance</td>
                <td class="text-right">{{ $rekap['pc_maintenance'] }} unit</td>
                <td colspan="2"></td>
            </tr>
            <tr class="total-row" style="background-color: #d1f2eb;">
                <td colspan="4" class="text-right">TOTAL UNIT PC</td>
                <td class="text-right">{{ $rekap['total_pc'] }} unit</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <!-- TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Ketua Program Studi Teknik Informatika</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Kepala Laboratorium Komputer</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>
