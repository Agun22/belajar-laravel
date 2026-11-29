<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber laboratorium disimpan di dalam Model (tanpa database)
    private static $daftar_lab = [
        [
            'kode_lab'         => 'LAB01',
            'nama_lab'         => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Andi Wijaya, S.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => 'PC Core i5, Proyektor, AC, Visual Studio Code, XAMPP',
        ],
        [
            'kode_lab'         => 'LAB02',
            'nama_lab'         => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc'     => 30,
            'status'           => 'Tersedia',
            'fasilitas'        => 'Router & Switch Cisco, Kabel UTP, Crimping Tool, Cisco Packet Tracer',
        ],
        [
            'kode_lab'         => 'LAB03',
            'nama_lab'         => 'Lab Multimedia & Desain',
            'penanggung_jawab' => 'Dewi Lestari, S.Ds.',
            'kapasitas_pc'     => 25,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => 'iMac, Pen Tablet, Adobe Creative Cloud, Blender',
        ],
        [
            'kode_lab'         => 'LAB04',
            'nama_lab'         => 'Lab Kecerdasan Buatan',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc'     => 20,
            'status'           => 'Tersedia',
            'fasilitas'        => 'PC GPU RTX, Python, Jupyter Notebook, TensorFlow',
        ],
        [
            'kode_lab'         => 'LAB05',
            'nama_lab'         => 'Lab Game & Teknologi Imersif (AR/VR)',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'     => 0,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => 'Headset VR, Unity Engine (seluruh PC sedang ditarik untuk perbaikan)',
        ],
    ];

    // Method 1: Mengambil seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mencari satu laboratorium berdasarkan kode (tidak peka huruf besar/kecil)
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Memfilter daftar laboratorium berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}
