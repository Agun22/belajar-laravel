<?php

namespace App\Http\Controllers;

// ===== LATIHAN 18 (Praktik 3): fitur yang dikembangkan di branch fitur-profil =====
class ProfilController extends Controller
{
    public function index()
    {
        $profil = [
            'nim'      => '2410114001',
            'nama'     => 'Rizky Pratama',
            'prodi'    => 'Teknik Informatika',
            'angkatan' => 2024,
            'email'    => 'rizky.pratama@kampus.ac.id',
            'minat'    => ['Pemrograman Web', 'Kecerdasan Buatan', 'Keamanan Jaringan'],
        ];

        return view('profil', ['profil' => $profil]);
    }
}
