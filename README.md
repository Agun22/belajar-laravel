# Belajar Laravel: Latihan & Tugas Pemrograman Web (Pertemuan 13–18)

Proyek Laravel 12 berisi seluruh latihan dan tugas mata kuliah Pemrograman Web, Pertemuan 13 sampai 18.
Proyek mandirinya adalah **Sistem Informasi Direktori & Inventaris Laboratorium Komputer Kampus**. Semua
hasil latihan dan tugas bisa dibuka dari satu halaman induk, yaitu `/daftar-tugas`.

**Pembuat:** _isi nama lengkap_ / **NIM:** _isi NIM_
**Kelas / Program Studi:** _isi kelas_ / Teknik Informatika
**Dosen Pengampu:** Septa, S.Kom., M.Kom.

## Isi Proyek

| Pertemuan | Latihan | Tugas (proyek mandiri) |
|---|---|---|
| 13. Konsep MVC | Katalog Mata Kuliah (`/matakuliah`) | Direktori & Inventaris Laboratorium (`/laboratorium`) |
| 14. Autentikasi & Otorisasi | Portal Akademik multi-role (`/register`, `/login`, `/dashboard`) | E-Perpustakaan pustakawan/anggota (`/perpus/...`) |
| 15. RESTful API | API Mahasiswa + portal konsumen (`/api/mahasiswa`, `/client-mahasiswa`) | API Katalog Buku + halaman konsumen (`/api/buku`, `/perpus/katalog-api`) |
| 16. Testing & Debugging | Kalkulator IP (`/uji-nilai`) | Simulasi sesi lab + laporan pengujian (`/laboratorium/simulasi/{kode}`, `/laporan-pengujian`) |
| 17. Laporan & Export | Laporan Kas Himpunan: filter, PDF, CSV, cetak (`/laporan`) | Laporan Inventaris Laboratorium (`/laboratorium/laporan`) |
| 18. Git & Kolaborasi | `/tentang`, `/profil` (branch `fitur-profil`), `/kontak` (branch `fitur-kontak`) | Branch `fitur-laporan-lab` & `fitur-readme-dokumentasi`, Lembar Kerja Git (`/lkm-git`) |

## Kebutuhan

- PHP 8.2 atau lebih baru, dengan ekstensi `pdo_mysql`, `mbstring`, `dom`, dan `gd` (untuk DomPDF)
- Composer
- MySQL/MariaDB (misalnya dari XAMPP)

## Cara Menjalankan

```bash
# 1. Ambil kode dari GitHub
git clone <url-repositori-ini> belajar-laravel
cd belajar-laravel

# 2. Pasang library PHP (folder vendor/ tidak ikut diunggah ke GitHub)
composer install

# 3. Siapkan file konfigurasi (.env tidak ikut diunggah karena berisi rahasia)
cp .env.example .env
php artisan key:generate
```

Buka `.env`, lalu atur koneksi database. Buat dulu database kosong bernama `latihan_laravel` di phpMyAdmin.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=latihan_laravel
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Buat tabel (users + kolom role, mahasiswas, bukus, sessions, dll.)
php artisan migrate

# 5. Jalankan server
php artisan serve
```

Buka **http://127.0.0.1:8000/daftar-tugas** untuk melihat semua latihan dan tugas.

## Pengujian Otomatis

```bash
php artisan test
```

Pengujian memakai SQLite in-memory (diatur di `phpunit.xml`), jadi data di MySQL tidak tersentuh.

## Catatan Keamanan

File `.env` dan folder `vendor/` sudah tercantum di `.gitignore`, sehingga tidak ikut ter-commit maupun ter-push ke GitHub.
