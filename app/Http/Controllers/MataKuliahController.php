<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $matkul = MataKuliah::semuaData();

        $total_sks = 0;
        foreach ($matkul as $item) {
            $total_sks += $item['sks'];
        }

        return view('matakuliah_index', [
            'judul_halaman' => 'Katalog Mata Kuliah Teknik Informatika',
            'data_matkul' => $matkul,
            'total_sks' => $total_sks
        ]);
    }

    public function detail(Request $request, $kode)
    {
        $matkul_pilihan = MataKuliah::cariKode($kode);

        if (!$matkul_pilihan) {
            Log::warning("Percobaan akses kode mata kuliah tidak terdaftar: {$kode}");
            abort(404, "Data Mata Kuliah dengan kode {$kode} tidak ditemukan.");
        }

        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa data mata kuliah sebelum dihitung beban durasinya',
                'kode_dicari' => $kode,
                'data_matkul' => $matkul_pilihan
            ]);
        }

        try {
            if ($matkul_pilihan['sks'] <= 0) {
                throw new \Exception("Beban SKS bernilai 0. Tidak dapat menghitung durasi tatap muka perkuliahan.");
            }

            $durasi_menit = $matkul_pilihan['sks'] * 50;
            Log::info("Berhasil memuat detail mata kuliah {$kode}", ['sks' => $matkul_pilihan['sks']]);

            return view('matakuliah_detail', [
                'mk' => $matkul_pilihan,
                'durasi_menit' => $durasi_menit,
                'pesan_error' => null
            ]);
        } catch (\Throwable $e) {
            Log::error("Error perhitungan durasi pada mata kuliah {$kode}: " . $e->getMessage());

            return view('matakuliah_detail', [
                'mk' => $matkul_pilihan,
                'durasi_menit' => 0,
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}