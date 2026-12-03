<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Latihan &amp; Tugas Laravel</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef1f5; margin: 0; padding: 32px 16px; color: #2c3e50; }
        .wrap { max-width: 1040px; margin: auto; }
        header { margin-bottom: 24px; }
        header h1 { margin: 0 0 6px; font-size: 28px; }
        header p { margin: 0; color: #5f6b7a; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,0.06); overflow: hidden; display: flex; flex-direction: column; }
        .card-head { padding: 16px 20px; color: #fff; }
        .card-head small { display: block; opacity: .85; font-size: 12px; letter-spacing: .5px; text-transform: uppercase; }
        .card-head h2 { margin: 4px 0 0; font-size: 18px; }
        .p13 { background: #c0392b; }
        .p14 { background: #2c3e50; }
        .p15 { background: #2980b9; }
        .p16 { background: #16a085; }
        .p17 { background: #8e44ad; }
        .p18 { background: #d35400; }
        .p19 { background: #1b365d; }
        .card-body { padding: 16px 20px 20px; flex: 1; }
        .blok { margin-bottom: 16px; }
        .blok:last-child { margin-bottom: 0; }
        .label { display: inline-block; font-size: 11px; font-weight: bold; padding: 3px 8px; border-radius: 10px; margin-bottom: 6px; }
        .latihan { background: #e8f1fb; color: #1f5f99; }
        .tugas { background: #fdf0e3; color: #a0521b; }
        .blok h3 { margin: 0 0 4px; font-size: 15px; }
        .blok p { margin: 0 0 8px; font-size: 13px; color: #5f6b7a; line-height: 1.5; }
        .links { display: flex; flex-wrap: wrap; gap: 6px; }
        .links a { font-size: 13px; text-decoration: none; padding: 6px 10px; border-radius: 6px; background: #f2f4f7; color: #2c3e50; border: 1px solid #e1e5eb; }
        .links a:hover { background: #2c3e50; color: #fff; }
        .links a.utama { background: #2c3e50; color: #fff; border-color: #2c3e50; }
        .catatan { margin-top: 24px; background: #fff; border-radius: 12px; padding: 16px 20px; font-size: 13px; color: #5f6b7a; line-height: 1.7; box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
        code { background: #f2f4f7; padding: 2px 6px; border-radius: 4px; color: #c0392b; }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <h1>Daftar Latihan &amp; Tugas Pemrograman Web (Laravel)</h1>
            <p>Pertemuan 13 sampai 19. Klik tautan untuk membuka hasil setiap latihan dan tugas.</p>
        </header>

        <div class="grid">
            {{-- PERTEMUAN 13 --}}
            <section class="card">
                <div class="card-head p13">
                    <small>Pertemuan 13</small>
                    <h2>Konsep MVC pada Laravel</h2>
                </div>
                <div class="card-body">
                    <div class="blok">
                        <span class="label latihan">LATIHAN</span>
                        <h3>Sistem Katalog Mata Kuliah</h3>
                        <p>Model data statis, Controller menghitung total SKS, View Blade dengan badge kategori.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/matakuliah') }}">Buka Katalog</a>
                            <a href="{{ url('/matakuliah/IF305') }}">Detail IF305</a>
                            <a href="{{ url('/matakuliah/IF999') }}">Uji 404</a>
                        </div>
                    </div>
                    <div class="blok">
                        <span class="label tugas">TUGAS</span>
                        <h3>Direktori &amp; Inventaris Laboratorium</h3>
                        <p>Model Laboratorium (5 lab), filter status, total unit PC, badge hijau/merah, detail lab.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/laboratorium') }}">Semua Lab</a>
                            <a href="{{ url('/laboratorium/status/Tersedia') }}">Tersedia</a>
                            <a href="{{ url('/laboratorium/status/Maintenance') }}">Maintenance</a>
                            <a href="{{ url('/laboratorium/detail/LAB01') }}">Detail LAB01</a>
                            <a href="{{ url('/laboratorium/detail/LAB99') }}">Uji 404</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PERTEMUAN 14 --}}
            <section class="card">
                <div class="card-head p14">
                    <small>Pertemuan 14</small>
                    <h2>Autentikasi &amp; Otorisasi</h2>
                </div>
                <div class="card-body">
                    <div class="blok">
                        <span class="label latihan">LATIHAN</span>
                        <h3>Portal Akademik Multi-Role</h3>
                        <p>Register, login, dashboard, middleware role admin/mahasiswa (403 jika role tidak sesuai).</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/register') }}">Registrasi</a>
                            <a href="{{ url('/login') }}">Login</a>
                            <a href="{{ url('/dashboard') }}">Dashboard</a>
                        </div>
                    </div>
                    <div class="blok">
                        <span class="label tugas">TUGAS</span>
                        <h3>E-Perpustakaan: Pustakawan &amp; Anggota</h3>
                        <p>Password di-hash, @csrf di setiap form, kelola-buku khusus pustakawan, pinjam-buku khusus anggota.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/perpus/register') }}">Registrasi</a>
                            <a href="{{ url('/perpus/login') }}">Login</a>
                            <a href="{{ url('/perpus/dashboard') }}">Dashboard</a>
                            <a href="{{ url('/perpus/kelola-buku') }}">Kelola Buku</a>
                            <a href="{{ url('/perpus/pinjam-buku') }}">Pinjam Buku</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PERTEMUAN 15 --}}
            <section class="card">
                <div class="card-head p15">
                    <small>Pertemuan 15</small>
                    <h2>RESTful API</h2>
                </div>
                <div class="card-body">
                    <div class="blok">
                        <span class="label latihan">LATIHAN</span>
                        <h3>API Data Mahasiswa &amp; Portal Konsumen</h3>
                        <p>Endpoint CRUD <code>/api/mahasiswa</code> berformat JSON, dikonsumsi dengan Fetch API.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/client-mahasiswa') }}">Portal Konsumen</a>
                            <a href="{{ url('/api/mahasiswa') }}" target="_blank">JSON /api/mahasiswa</a>
                        </div>
                    </div>
                    <div class="blok">
                        <span class="label tugas">TUGAS</span>
                        <h3>API Katalog Buku E-Perpustakaan</h3>
                        <p>CRUD <code>/api/buku</code> dengan status 200/201/404/422, plus halaman konsumen (tambah &amp; hapus).</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/perpus/katalog-api') }}">Katalog via API</a>
                            <a href="{{ url('/api/buku') }}" target="_blank">JSON /api/buku</a>
                            <a href="{{ url('/api/buku/99999') }}" target="_blank">Uji 404 JSON</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PERTEMUAN 16 --}}
            <section class="card">
                <div class="card-head p16">
                    <small>Pertemuan 16</small>
                    <h2>Error Handling, Debugging &amp; Testing</h2>
                </div>
                <div class="card-body">
                    <div class="blok">
                        <span class="label latihan">LATIHAN</span>
                        <h3>Modul Kalkulator IP Mahasiswa</h3>
                        <p>try-catch, Log, abort(404), dd(), dan Feature Test <code>NilaiAkademikTest</code>.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/uji-nilai') }}">Panel Uji Nilai</a>
                            <a href="{{ url('/uji-nilai/hitung/2410114001') }}">IP Normal</a>
                            <a href="{{ url('/uji-nilai/hitung/2410114003') }}">SKS 0</a>
                            <a href="{{ url('/uji-nilai/hitung/2410114001?debug=1') }}">Debug dd()</a>
                            <a href="{{ url('/uji-nilai/hitung/99999999') }}">Uji 404</a>
                        </div>
                    </div>
                    <div class="blok">
                        <span class="label tugas">TUGAS</span>
                        <h3>QA Proyek Mandiri: Simulasi Sesi Lab</h3>
                        <p>Error handling dan perbaikan 2 bug pada modul Laboratorium, <code>LaboratoriumMandiriTest</code>, serta laporan temuan.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/laporan-pengujian') }}">Laporan Pengujian</a>
                            <a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=100') }}">Simulasi Normal</a>
                            <a href="{{ url('/laboratorium/simulasi/LAB05') }}">Kapasitas 0</a>
                            <a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=0.5') }}">Input Desimal</a>
                            <a href="{{ url('/laboratorium/simulasi/LAB01?debug=1') }}">Debug dd()</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PERTEMUAN 17 --}}
            <section class="card">
                <div class="card-head p17">
                    <small>Pertemuan 17</small>
                    <h2>Laporan &amp; Export Data</h2>
                </div>
                <div class="card-body">
                    <div class="blok">
                        <span class="label latihan">LATIHAN</span>
                        <h3>Laporan Kas Himpunan Mahasiswa</h3>
                        <p>Filter kategori, preview/download PDF (DomPDF), export CSV UTF-8 BOM, dan cetak langsung dengan <code>@media print</code>.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/laporan') }}">Buka Laporan</a>
                            <a href="{{ url('/laporan?kategori=Pengeluaran') }}">Filter Pengeluaran</a>
                            <a href="{{ url('/laporan/pdf?kategori=Semua&mode=stream') }}" target="_blank">Preview PDF</a>
                            <a href="{{ url('/laporan/excel?kategori=Semua') }}">Unduh CSV</a>
                        </div>
                    </div>
                    <div class="blok">
                        <span class="label tugas">TUGAS</span>
                        <h3>Laporan Inventaris Laboratorium</h3>
                        <p>Kop surat lab, tanggal cetak, rekap total PC, kolom tanda tangan, filter status yang ikut ke tombol export.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/laboratorium/laporan') }}">Buka Laporan Lab</a>
                            <a href="{{ url('/laboratorium/laporan?status=Maintenance') }}">Filter Maintenance</a>
                            <a href="{{ url('/laboratorium/laporan/pdf?status=Semua&mode=stream') }}" target="_blank">Preview PDF</a>
                            <a href="{{ url('/laboratorium/laporan/excel?status=Semua') }}">Unduh CSV</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PERTEMUAN 18 --}}
            <section class="card">
                <div class="card-head p18">
                    <small>Pertemuan 18</small>
                    <h2>Version Control &amp; Git</h2>
                </div>
                <div class="card-body">
                    <div class="blok">
                        <span class="label latihan">LATIHAN</span>
                        <h3>Praktik Git: diff, branch, merge</h3>
                        <p>Route <code>/tentang</code> (git diff), halaman profil dari branch <code>fitur-profil</code>, halaman kontak dari branch <code>fitur-kontak</code>.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/profil') }}">Profil</a>
                            <a href="{{ url('/kontak') }}">Kontak Kampus</a>
                            <a href="{{ url('/tentang') }}">Tentang</a>
                        </div>
                    </div>
                    <div class="blok">
                        <span class="label tugas">TUGAS</span>
                        <h3>Pengelolaan Proyek Mandiri dengan Git</h3>
                        <p>Branch <code>fitur-laporan-lab</code> dan <code>fitur-readme-dokumentasi</code>, merge ke <code>main</code>, README, serta Lembar Kerja Mahasiswa.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/lkm-git') }}">Lembar Kerja Git</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PERTEMUAN 19 --}}
            <section class="card">
                <div class="card-head p19">
                    <small>Pertemuan 19</small>
                    <h2>Keamanan Web: XSS &amp; SQL Injection</h2>
                </div>
                <div class="card-body">
                    <div class="blok">
                        <span class="label latihan">LATIHAN</span>
                        <h3>Laboratorium Uji Keamanan Web</h3>
                        <p>Pencarian anggota anti-SQLi (Eloquent binding + whitelist sort) dan papan komentar anti-XSS (Blade escaping + <code>@csrf</code>).</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/lab-keamanan') }}">Buka Lab Keamanan</a>
                            <a href="{{ url('/lab-keamanan?q=%27%20OR%20%271%27%3D%271') }}">Uji ' OR '1'='1</a>
                            <a href="{{ url('/lab-keamanan?sort=id%3BDROP') }}">Uji sort=id;DROP</a>
                        </div>
                    </div>
                    <div class="blok">
                        <span class="label tugas">TUGAS</span>
                        <h3>Audit Keamanan Proyek Mandiri</h3>
                        <p>Perbaikan DOM-XSS di portal mahasiswa, pencarian buku aman, uji payload XSS &amp; SQLi, serta lembar kerja audit.</p>
                        <div class="links">
                            <a class="utama" href="{{ url('/audit-keamanan') }}">Lembar Kerja Audit</a>
                            <a href="{{ url('/perpus/katalog-api') }}">Cari Buku (uji SQLi)</a>
                            <a href="{{ url('/api/buku?q=%27%20OR%20%271%27%3D%271') }}" target="_blank">JSON payload SQLi</a>
                            <a href="{{ url('/client-mahasiswa') }}">Portal Mahasiswa (uji XSS)</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="catatan">
            <b>Catatan:</b><br>
            &bull; Halaman Dashboard (Pertemuan 14) wajib login dulu. Akun Portal Akademik (admin/mahasiswa) berbeda role dengan akun E-Perpustakaan (pustakawan/anggota).<br>
            &bull; Pengujian otomatis dijalankan dari terminal dengan perintah <code>php artisan test</code>.<br>
            &bull; Catatan log (info, warning, error) tersimpan di <code>storage/logs/laravel.log</code>.<br>
            &bull; Riwayat versi proyek dapat dilihat dengan <code>git log --oneline --graph --decorate</code>.
        </div>
    </div>
</body>
</html>
