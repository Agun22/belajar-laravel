<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Laboratorium;

// ===== TUGAS PERTEMUAN 17: Laporan Inventaris Laboratorium (Filter, Print, PDF, Excel/CSV) =====
class LaporanLaboratoriumController extends Controller
{
    // Pilihan filter yang sah: nilai di URL => status asli di Model
    private $pilihan_status = [
        'Semua'       => 'Semua',
        'Tersedia'    => 'Tersedia',
        'Maintenance' => 'Sedang Maintenance',
    ];

    // Membaca ?status= dari URL. Nilai di luar daftar dianggap 'Semua'
    // agar teks sembarangan tidak ikut tercetak di judul atau nama file.
    private function ambilFilter(Request $request)
    {
        $status = $request->query('status', 'Semua');

        return array_key_exists($status, $this->pilihan_status) ? $status : 'Semua';
    }

    // Data laporan diambil dari Model Laboratorium (Pertemuan 13)
    private function ambilDataLab($filter)
    {
        if ($filter === 'Semua') {
            return Laboratorium::ambilSemuaLab();
        }

        return Laboratorium::filterBerdasarkanStatus($this->pilihan_status[$filter]);
    }

    // Rekapitulasi total untuk baris ringkasan di web, PDF, dan CSV
    private function hitungRekap($daftar_lab)
    {
        $total_pc = 0;
        $pc_siap = 0;
        $pc_maintenance = 0;

        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];

            if ($lab['status'] === 'Tersedia') {
                $pc_siap += $lab['kapasitas_pc'];
            } else {
                $pc_maintenance += $lab['kapasitas_pc'];
            }
        }

        return [
            'jumlah_lab'     => count($daftar_lab),
            'total_pc'       => $total_pc,
            'pc_siap'        => $pc_siap,
            'pc_maintenance' => $pc_maintenance,
        ];
    }

    // 1. Halaman laporan di web (/laboratorium/laporan)
    public function index(Request $request)
    {
        $filter = $this->ambilFilter($request);
        $daftar_lab = $this->ambilDataLab($filter);

        return view('lab_laporan', [
            'daftar_lab'   => $daftar_lab,
            'filter_aktif' => $filter,
            'rekap'        => $this->hitungRekap($daftar_lab),
        ]);
    }

    // 2. Export PDF dengan DomPDF (/laboratorium/laporan/pdf?status=...&mode=stream|download)
    public function exportPdf(Request $request)
    {
        $filter = $this->ambilFilter($request);
        $mode = $request->query('mode', 'download');
        $daftar_lab = $this->ambilDataLab($filter);

        $pdf = Pdf::loadView('lab_laporan_pdf', [
            'daftar_lab'    => $daftar_lab,
            'filter_aktif'  => $filter,
            'rekap'         => $this->hitungRekap($daftar_lab),
            'tanggal_cetak' => now()->locale('id')->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        $nama_file = 'Laporan-Inventaris-Lab-' . $filter . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel/CSV dengan streamDownload + UTF-8 BOM (/laboratorium/laporan/excel?status=...)
    public function exportExcel(Request $request)
    {
        $filter = $this->ambilFilter($request);
        $daftar_lab = $this->ambilDataLab($filter);
        $rekap = $this->hitungRekap($daftar_lab);

        $nama_file = 'Laporan-Inventaris-Lab-' . $filter . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($daftar_lab, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca huruf dan simbol dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // Header kolom (pemisah ';' untuk Excel dengan setting Indonesia)
            fputcsv($handle, ['No', 'Kode Lab', 'Nama Laboratorium', 'Penanggung Jawab', 'Kapasitas PC', 'Status', 'Fasilitas'], ';');

            $no = 1;
            foreach ($daftar_lab as $lab) {
                fputcsv($handle, [
                    $no++,
                    $lab['kode_lab'],
                    $lab['nama_lab'],
                    $lab['penanggung_jawab'],
                    $lab['kapasitas_pc'],
                    $lab['status'],
                    $lab['fasilitas'],
                ], ';');
            }

            // Baris kosong lalu rekapitulasi total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'JUMLAH LABORATORIUM', $rekap['jumlah_lab'], '', ''], ';');
            fputcsv($handle, ['', '', '', 'TOTAL UNIT PC', $rekap['total_pc'], '', ''], ';');
            fputcsv($handle, ['', '', '', 'PC SIAP PAKAI', $rekap['pc_siap'], '', ''], ';');
            fputcsv($handle, ['', '', '', 'PC DALAM MAINTENANCE', $rekap['pc_maintenance'], '', ''], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
