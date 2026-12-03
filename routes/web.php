<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanLaboratoriumController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KeamananController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// ===== LATIHAN 14: Portal Akademik Multi-Role =====
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

// ===== LATIHAN 15: Portal Konsumen RESTful API Mahasiswa =====
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// ===== LATIHAN 16: Kalkulator IP - Error Handling & Debugging =====
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// ===== TUGAS 13: Direktori & Inventaris Laboratorium (+ simulasi Tugas 16) =====
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
    Route::get('/simulasi/{kode}', [LaboratoriumController::class, 'simulasiSesi']);
});

// ===== TUGAS 14 & 15: E-Perpustakaan (Autentikasi, Role, Konsumen API) =====
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::view('/katalog-api', 'perpus_katalog_api');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);
        Route::get('/kelola-buku', [PerpusAuthController::class, 'kelolaBuku'])->middleware('role:pustakawan');
        Route::get('/pinjam-buku', [PerpusAuthController::class, 'pinjamBuku'])->middleware('role:anggota');
    });
});

// ===== HALAMAN INDUK: Daftar Seluruh Latihan & Tugas Pertemuan 13-16 =====
Route::view('/daftar-tugas', 'daftar_tugas');
Route::view('/laporan-pengujian', 'laporan_pengujian');

// ===== LATIHAN 18 (Praktik 2): route baru untuk latihan git diff =====
Route::get('/tentang', function () {
    return "Portal Akademik Versi 1.1";
});

// ===== LATIHAN 17: Laporan Kas & Transaksi Himpunan Mahasiswa (Filter, Print, PDF, Excel) =====
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// ===== TUGAS 17: Laporan Inventaris Laboratorium (proyek mandiri) =====
Route::prefix('laboratorium/laporan')->group(function () {
    Route::get('/', [LaporanLaboratoriumController::class, 'index']);
    Route::get('/pdf', [LaporanLaboratoriumController::class, 'exportPdf']);
    Route::get('/excel', [LaporanLaboratoriumController::class, 'exportExcel']);
});

// ===== LATIHAN 18 (Praktik 3): halaman profil dari branch fitur-profil =====
Route::get('/profil', [ProfilController::class, 'index']);

// ===== LATIHAN 18 (Proyek Mini 18.4): halaman kontak dari branch fitur-kontak =====
Route::get('/kontak', function () {
    return view('kontak');
});

// ===== TUGAS 18: Lembar Kerja Mahasiswa (LKM) pengelolaan proyek dengan Git =====
Route::view('/lkm-git', 'lkm_git');

// ===== HALAMAN INDUK VERSI SEDERHANA (polos, tanpa desain) =====
Route::view('/daftar-tugas2', 'daftar_tugas2');

// ===== LATIHAN 19: Laboratorium Uji Keamanan Web (Anti-XSS & Anti-SQL Injection) =====
Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});

// ===== TUGAS 19: Lembar Kerja Audit Keamanan XSS & SQL Injection (proyek mandiri) =====
Route::view('/audit-keamanan', 'audit_keamanan');
