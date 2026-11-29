<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // ===== TUGAS PERTEMUAN 13 =====

    // GET /laboratorium -> seluruh lab + total unit PC
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $this->hitungTotalPc($daftar_lab),
            'filter_aktif'  => 'Semua',
        ]);
    }

    // GET /laboratorium/detail/{kode} -> detail 1 lab, 404 jika tidak ada
    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, "Laboratorium dengan kode {$kode} tidak terdaftar di direktori kampus.");
        }

        return view('lab_detail', ['lab' => $lab]);
    }

    // GET /laboratorium/status/{status?} -> filter berdasarkan status
    public function statusLab($status = 'Tersedia')
    {
        // URL boleh memakai kata singkat "Maintenance" untuk status "Sedang Maintenance"
        if (strtolower($status) === 'maintenance') {
            $status = 'Sedang Maintenance';
        }

        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . $status,
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $this->hitungTotalPc($daftar_lab),
            'filter_aktif'  => $status,
        ]);
    }

    private function hitungTotalPc(array $daftar_lab)
    {
        $total = 0;
        foreach ($daftar_lab as $lab) {
            $total += $lab['kapasitas_pc'];
        }
        return $total;
    }

    // ===== TUGAS PERTEMUAN 16 (Error Handling, Debugging, Log) =====

    // GET /laboratorium/simulasi/{kode}?mahasiswa=40
    // Menghitung berapa sesi praktikum yang dibutuhkan agar seluruh mahasiswa kebagian 1 PC.
    public function simulasiSesi(Request $request, $kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            Log::warning("Percobaan simulasi pada kode lab tidak terdaftar: " . $kode);
            abort(404, "Laboratorium dengan kode {$kode} tidak terdaftar di direktori kampus.");
        }

        // PERBAIKAN BUG #1 (Runtime Error): URL ?mahasiswa[]=10 mengirim array dan membuat view crash (500).
        // Input array dibuang menjadi string kosong agar ditolak oleh validasi di bawah.
        $input = $request->query('mahasiswa', '40');
        $jumlah_mahasiswa = is_array($input) ? '' : trim((string) $input);

        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG'       => 'Memeriksa data lab dan input sebelum simulasi dihitung',
                'kode'             => $kode,
                'jumlah_mahasiswa' => $jumlah_mahasiswa,
                'data_lab'         => $lab,
            ]);
        }

        try {
            // PERBAIKAN BUG #2 (Logical Error): dulu memakai is_numeric(), sehingga 0.5 lolos lalu
            // dibulatkan (int) menjadi 0 dan hasilnya "0 sesi". Sekarang wajib bilangan bulat positif.
            if (!ctype_digit($jumlah_mahasiswa) || (int) $jumlah_mahasiswa <= 0) {
                throw new \Exception("Jumlah mahasiswa harus berupa angka bulat lebih dari 0 (input yang diterima: \"{$jumlah_mahasiswa}\").");
            }

            if ($lab['kapasitas_pc'] <= 0) {
                throw new \Exception("Kapasitas PC laboratorium {$lab['nama_lab']} bernilai 0. Simulasi sesi praktikum tidak dapat dihitung.");
            }

            $jumlah_mahasiswa = (int) $jumlah_mahasiswa;
            $jumlah_sesi = (int) ceil($jumlah_mahasiswa / $lab['kapasitas_pc']);

            Log::info("Simulasi sesi praktikum berhasil untuk lab {$lab['kode_lab']}", [
                'mahasiswa' => $jumlah_mahasiswa,
                'sesi'      => $jumlah_sesi,
            ]);

            return view('lab_simulasi', [
                'lab'              => $lab,
                'jumlah_mahasiswa' => $jumlah_mahasiswa,
                'jumlah_sesi'      => $jumlah_sesi,
                'pesan_error'      => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Error simulasi sesi pada lab {$lab['kode_lab']}: " . $e->getMessage(), [
                'file'  => $e->getFile(),
                'baris' => $e->getLine(),
            ]);

            return view('lab_simulasi', [
                'lab'              => $lab,
                'jumlah_mahasiswa' => $jumlah_mahasiswa,
                'jumlah_sesi'      => 0,
                'pesan_error'      => $e->getMessage(),
            ]);
        }
    }
}
