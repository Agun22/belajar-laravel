<?php

namespace Tests\Feature;

use App\Models\Komentar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Verifikasi Latihan Pertemuan 19: Laboratorium Uji Keamanan Web (/lab-keamanan).
class KeamananLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_lab_mengisi_data_awal_anggota(): void
    {
        $this->get('/lab-keamanan')
            ->assertStatus(200)
            ->assertSee('Laboratorium Pengujian Keamanan Web Laravel')
            ->assertSee('AGT-001')
            ->assertSee('Budi Hartono');

        $this->assertDatabaseCount('anggotas', 3);
    }

    public function test_payload_sql_injection_tidak_membocorkan_data(): void
    {
        $this->get('/lab-keamanan'); // isi data awal

        foreach (["' OR '1'='1", "' UNION SELECT 1,2,3 -- "] as $payload) {
            $this->get('/lab-keamanan?q=' . urlencode($payload))
                ->assertStatus(200)
                ->assertSee('Data tidak ditemukan (Payload SQLi berhasil ditangkal).')
                ->assertDontSee('rizky@kampus.ac.id');
        }
    }

    public function test_sort_berbahaya_kembali_ke_kolom_whitelist(): void
    {
        $this->get('/lab-keamanan?sort=' . urlencode('id;DROP'))
            ->assertStatus(200)
            ->assertViewHas('sort', 'kode_anggota')
            ->assertSee('AGT-001');

        $this->assertDatabaseCount('anggotas', 3);
    }

    public function test_payload_xss_pada_komentar_tampil_sebagai_teks(): void
    {
        $payloads = ["<script>alert('XSS')</script>", "<img src=x onerror=alert('XSS')>"];

        foreach ($payloads as $payload) {
            $this->post('/lab-keamanan/komentar', ['pengirim' => 'Penguji', 'isi_komentar' => $payload])
                ->assertRedirect('/lab-keamanan');
        }

        $html = $this->get('/lab-keamanan')->assertStatus(200)->getContent();

        // Tersimpan apa adanya di database, tetapi dicetak sebagai entitas HTML
        $this->assertDatabaseHas('komentars', ['isi_komentar' => $payloads[0]]);
        $this->assertStringContainsString('&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;', $html);
        $this->assertStringContainsString('&lt;img src=x onerror=alert(&#039;XSS&#039;)&gt;', $html);
        // Periksa hanya isi kotak komentar (placeholder textarea memang berisi contoh payload statis)
        preg_match_all('/<div class="komen">(.*?)<\/div>/s', $html, $kotak);
        $isiKomentar = implode("\n", $kotak[1]);
        $this->assertCount(2, $kotak[1]);
        $this->assertStringNotContainsString('<script>', $isiKomentar);
        $this->assertStringNotContainsString('<img', $isiKomentar);
    }

    public function test_validasi_server_menolak_komentar_kosong_dan_terlalu_panjang(): void
    {
        $this->post('/lab-keamanan/komentar', ['pengirim' => '', 'isi_komentar' => str_repeat('a', 301)])
            ->assertSessionHasErrors(['pengirim', 'isi_komentar']);

        $this->assertSame(0, Komentar::count());
    }
}
