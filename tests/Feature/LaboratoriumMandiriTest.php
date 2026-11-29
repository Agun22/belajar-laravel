<?php

namespace Tests\Feature;

use Tests\TestCase;

// Tugas Pertemuan 16: pengujian otomatis pada proyek mandiri (Direktori Laboratorium)
class LaboratoriumMandiriTest extends TestCase
{
    // ===== 1. Positive Test (skenario normal) =====

    public function test_halaman_utama_direktori_lab_dapat_diakses(): void
    {
        $response = $this->get('/laboratorium');

        $response->assertStatus(200);
        $response->assertViewIs('lab_index');
        $response->assertSee('Direktori & Inventaris Laboratorium Komputer');
        $response->assertSee('Lab Pemrograman Dasar');
        $response->assertSee('115 unit PC');
    }

    public function test_filter_status_maintenance_hanya_menampilkan_lab_maintenance(): void
    {
        $response = $this->get('/laboratorium/status/Maintenance');

        $response->assertStatus(200);
        $response->assertSee('Lab Multimedia & Desain');
        $response->assertDontSee('Lab Pemrograman Dasar');
    }

    public function test_filter_status_tanpa_parameter_default_tersedia(): void
    {
        $response = $this->get('/laboratorium/status');

        $response->assertStatus(200);
        $response->assertSee('Lab Jaringan Komputer');
        $response->assertDontSee('Lab Multimedia & Desain');
    }

    public function test_simulasi_sesi_normal_dihitung_akurat(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB01?mahasiswa=100');

        $response->assertStatus(200);
        $response->assertSee('Dibutuhkan 3 sesi praktikum');
    }

    // ===== 2. Exception Test (input ekstrem tertangkap try-catch, tidak crash) =====

    public function test_kapasitas_pc_nol_tertangkap_try_catch(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB05');

        $response->assertStatus(200);
        $response->assertSee('Peringatan Sistem');
        $response->assertSee('Kapasitas PC laboratorium');
    }

    public function test_input_mahasiswa_negatif_tertangkap_try_catch(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB01?mahasiswa=-5');

        $response->assertStatus(200);
        $response->assertSee('harus berupa angka');
    }

    public function test_input_mahasiswa_desimal_tertangkap_try_catch(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB01?mahasiswa=0.5');

        $response->assertStatus(200);
        $response->assertSee('Peringatan Sistem');
        $response->assertDontSee('Dibutuhkan 0 sesi praktikum');
    }

    public function test_input_mahasiswa_berupa_array_tidak_crash(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB01?mahasiswa[]=10');

        $response->assertStatus(200);
        $response->assertSee('Peringatan Sistem');
    }

    // ===== 3. Negative Test (data tidak ditemukan -> 404) =====

    public function test_kode_lab_palsu_di_detail_menampilkan_404(): void
    {
        $response = $this->get('/laboratorium/detail/LAB99');

        $response->assertStatus(404);
    }

    public function test_kode_lab_palsu_di_simulasi_menampilkan_404(): void
    {
        $response = $this->get('/laboratorium/simulasi/LAB99');

        $response->assertStatus(404);
    }
}
