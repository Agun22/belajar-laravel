<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Memastikan halaman induk /daftar-tugas dan seluruh tautannya tidak ada yang rusak (error 500).
class HalamanIndukTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_daftar_tugas_dan_laporan_dapat_diakses(): void
    {
        $this->get('/daftar-tugas')->assertStatus(200)->assertSee('Daftar Latihan & Tugas');
        $this->get('/laporan-pengujian')->assertStatus(200)->assertSee('Laporan Hasil Temuan');
    }

    public function test_semua_tautan_di_daftar_tugas_tidak_error_500(): void
    {
        $html = $this->get('/daftar-tugas')->getContent();
        preg_match_all('/href="([^"]+)"/', $html, $cocok);

        $this->assertNotEmpty($cocok[1]);

        foreach (array_unique($cocok[1]) as $tautan) {
            $tautan = html_entity_decode($tautan);
            // Tautan dd() sengaja menghentikan eksekusi, jadi tidak diuji di sini
            if (str_contains($tautan, 'debug=1')) {
                continue;
            }
            $status = $this->get($tautan)->getStatusCode();
            $this->assertLessThan(500, $status, "Tautan {$tautan} menghasilkan status {$status}");
        }
    }
}
