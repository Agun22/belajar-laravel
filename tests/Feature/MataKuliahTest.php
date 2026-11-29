<?php

namespace Tests\Feature;

use Tests\TestCase;

class MataKuliahTest extends TestCase
{
    public function test_halaman_utama_katalog_matakuliah_dapat_diakses(): void
    {
        $response = $this->get('/matakuliah');
        $response->assertStatus(200);
        $response->assertSee('Katalog Mata Kuliah Teknik Informatika');
        $response->assertSee('Pemrograman Web Lanjut');
    }

    public function test_error_handling_saat_sks_bernilai_nol(): void
    {
        $response = $this->get('/matakuliah/IF000');
        $response->assertStatus(200);
        $response->assertSee('Beban SKS bernilai 0');
    }

    public function test_kode_matakuliah_tidak_terdaftar_menampilkan_404(): void
    {
        $response = $this->get('/matakuliah/IF999');
        $response->assertStatus(404);
    }
}