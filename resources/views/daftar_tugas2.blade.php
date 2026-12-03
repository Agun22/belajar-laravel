<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas (Versi Sederhana)</title>
</head>
<body>
    <h1>Daftar Latihan &amp; Tugas Pemrograman Web (Laravel)</h1>
    <p>Agun Afriansah / 231011402455 / 07TPLP013</p>
    <hr>

    <h2>Pertemuan 13 - Konsep MVC</h2>
    <p><b>Latihan:</b> Sistem Katalog Mata Kuliah</p>
    <ul>
        <li><a href="{{ url('/matakuliah') }}">Katalog Mata Kuliah</a></li>
        <li><a href="{{ url('/matakuliah/IF305') }}">Detail IF305</a></li>
        <li><a href="{{ url('/matakuliah/IF999') }}">Uji 404</a></li>
    </ul>
    <p><b>Tugas:</b> Direktori &amp; Inventaris Laboratorium</p>
    <ul>
        <li><a href="{{ url('/laboratorium') }}">Semua Lab</a></li>
        <li><a href="{{ url('/laboratorium/status/Tersedia') }}">Lab Tersedia</a></li>
        <li><a href="{{ url('/laboratorium/status/Maintenance') }}">Lab Maintenance</a></li>
        <li><a href="{{ url('/laboratorium/detail/LAB01') }}">Detail LAB01</a></li>
        <li><a href="{{ url('/laboratorium/detail/LAB99') }}">Uji 404</a></li>
    </ul>

    <h2>Pertemuan 14 - Autentikasi &amp; Otorisasi</h2>
    <p><b>Latihan:</b> Portal Akademik Multi-Role</p>
    <ul>
        <li><a href="{{ url('/register') }}">Registrasi</a></li>
        <li><a href="{{ url('/login') }}">Login</a></li>
        <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    </ul>
    <p><b>Tugas:</b> E-Perpustakaan (Pustakawan &amp; Anggota)</p>
    <ul>
        <li><a href="{{ url('/perpus/register') }}">Registrasi</a></li>
        <li><a href="{{ url('/perpus/login') }}">Login</a></li>
        <li><a href="{{ url('/perpus/dashboard') }}">Dashboard</a></li>
        <li><a href="{{ url('/perpus/kelola-buku') }}">Kelola Buku (pustakawan)</a></li>
        <li><a href="{{ url('/perpus/pinjam-buku') }}">Pinjam Buku (anggota)</a></li>
    </ul>

    <h2>Pertemuan 15 - RESTful API</h2>
    <p><b>Latihan:</b> API Data Mahasiswa &amp; Portal Konsumen</p>
    <ul>
        <li><a href="{{ url('/client-mahasiswa') }}">Portal Konsumen</a></li>
        <li><a href="{{ url('/api/mahasiswa') }}" target="_blank">JSON /api/mahasiswa</a></li>
    </ul>
    <p><b>Tugas:</b> API Katalog Buku E-Perpustakaan</p>
    <ul>
        <li><a href="{{ url('/perpus/katalog-api') }}">Katalog via API</a></li>
        <li><a href="{{ url('/api/buku') }}" target="_blank">JSON /api/buku</a></li>
        <li><a href="{{ url('/api/buku/99999') }}" target="_blank">Uji 404 JSON</a></li>
    </ul>

    <h2>Pertemuan 16 - Error Handling, Debugging &amp; Testing</h2>
    <p><b>Latihan:</b> Modul Kalkulator IP Mahasiswa</p>
    <ul>
        <li><a href="{{ url('/uji-nilai') }}">Panel Uji Nilai</a></li>
        <li><a href="{{ url('/uji-nilai/hitung/2410114001') }}">IP Normal</a></li>
        <li><a href="{{ url('/uji-nilai/hitung/2410114003') }}">SKS 0 (try-catch)</a></li>
        <li><a href="{{ url('/uji-nilai/hitung/2410114001?debug=1') }}">Debug dd()</a></li>
        <li><a href="{{ url('/uji-nilai/hitung/99999999') }}">Uji 404</a></li>
    </ul>
    <p><b>Tugas:</b> QA Proyek Mandiri (Simulasi Sesi Lab)</p>
    <ul>
        <li><a href="{{ url('/laporan-pengujian') }}">Laporan Pengujian</a></li>
        <li><a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=100') }}">Simulasi Normal</a></li>
        <li><a href="{{ url('/laboratorium/simulasi/LAB05') }}">Kapasitas 0</a></li>
        <li><a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=0.5') }}">Input Desimal</a></li>
        <li><a href="{{ url('/laboratorium/simulasi/LAB01?debug=1') }}">Debug dd()</a></li>
    </ul>

    <h2>Pertemuan 17 - Laporan &amp; Export Data</h2>
    <p><b>Latihan:</b> Laporan Kas Himpunan Mahasiswa</p>
    <ul>
        <li><a href="{{ url('/laporan') }}">Buka Laporan</a></li>
        <li><a href="{{ url('/laporan?kategori=Pengeluaran') }}">Filter Pengeluaran</a></li>
        <li><a href="{{ url('/laporan/pdf?kategori=Semua&mode=stream') }}" target="_blank">Preview PDF</a></li>
        <li><a href="{{ url('/laporan/excel?kategori=Semua') }}">Unduh CSV</a></li>
    </ul>
    <p><b>Tugas:</b> Laporan Inventaris Laboratorium</p>
    <ul>
        <li><a href="{{ url('/laboratorium/laporan') }}">Buka Laporan Lab</a></li>
        <li><a href="{{ url('/laboratorium/laporan?status=Maintenance') }}">Filter Maintenance</a></li>
        <li><a href="{{ url('/laboratorium/laporan/pdf?status=Semua&mode=stream') }}" target="_blank">Preview PDF</a></li>
        <li><a href="{{ url('/laboratorium/laporan/excel?status=Semua') }}">Unduh CSV</a></li>
    </ul>

    <h2>Pertemuan 18 - Version Control &amp; Git</h2>
    <p><b>Latihan:</b> Praktik Git (diff, branch, merge)</p>
    <ul>
        <li><a href="{{ url('/tentang') }}">Tentang</a></li>
        <li><a href="{{ url('/profil') }}">Profil (branch fitur-profil)</a></li>
        <li><a href="{{ url('/kontak') }}">Kontak Kampus (branch fitur-kontak)</a></li>
    </ul>
    <p><b>Tugas:</b> Pengelolaan Proyek Mandiri dengan Git</p>
    <ul>
        <li><a href="{{ url('/lkm-git') }}">Lembar Kerja Git</a></li>
        <li><a href="https://github.com/Agun22/belajar-laravel" target="_blank">Repositori GitHub</a></li>
    </ul>

    <h2>Pertemuan 19 - Keamanan Web (XSS &amp; SQL Injection)</h2>
    <p><b>Latihan:</b> Laboratorium Uji Keamanan Web</p>
    <ul>
        <li><a href="{{ url('/lab-keamanan') }}">Lab Keamanan</a></li>
        <li><a href="{{ url('/lab-keamanan?q=%27%20OR%20%271%27%3D%271') }}">Uji SQL Injection: ' OR '1'='1</a></li>
        <li><a href="{{ url('/lab-keamanan?sort=id%3BDROP') }}">Uji sort=id;DROP</a></li>
    </ul>
    <p><b>Tugas:</b> Audit Keamanan Proyek Mandiri</p>
    <ul>
        <li><a href="{{ url('/audit-keamanan') }}">Lembar Kerja Audit Keamanan</a></li>
        <li><a href="{{ url('/perpus/katalog-api') }}">Pencarian Buku (uji SQLi &amp; XSS)</a></li>
        <li><a href="{{ url('/client-mahasiswa') }}">Portal Mahasiswa (perbaikan XSS)</a></li>
    </ul>

    <hr>
    <p><a href="{{ url('/daftar-tugas') }}">Lihat versi berwarna (/daftar-tugas)</a></p>
</body>
</html>
