<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// Verifikasi Tugas Pertemuan 19: audit keamanan XSS & SQL Injection pada proyek mandiri
// (E-Perpustakaan + Direktori Laboratorium).
class AuditKeamananTest extends TestCase
{
    use RefreshDatabase;

    private array $payloadXss = ["<script>alert('XSS')</script>", '<img src=x onerror=alert(1)>'];
    private array $payloadSqli = ["' OR '1'='1", "' UNION SELECT 1,2,3 -- "];

    private function isiBuku(): void
    {
        Buku::create(['kode_buku' => 'BK001', 'judul_buku' => 'Belajar Laravel', 'penulis' => 'Septa', 'stok' => 5]);
        Buku::create(['kode_buku' => 'BK002', 'judul_buku' => 'Keamanan Web', 'penulis' => 'Budi', 'stok' => 2]);
    }

    // ===== 1. Anti SQL Injection =====

    public function test_pencarian_buku_normal_dan_pengurutan_whitelist(): void
    {
        $this->isiBuku();

        $this->getJson('/api/buku?q=Laravel')
            ->assertStatus(200)
            ->assertJsonPath('jumlah_data', 1)
            ->assertJsonPath('data.0.kode_buku', 'BK001');

        $this->getJson('/api/buku?sort=stok')
            ->assertStatus(200)
            ->assertJsonPath('data.0.kode_buku', 'BK002');
    }

    public function test_payload_sql_injection_pada_pencarian_buku_tidak_membocorkan_data(): void
    {
        $this->isiBuku();

        foreach ($this->payloadSqli as $payload) {
            $this->getJson('/api/buku?q=' . urlencode($payload))
                ->assertStatus(200)
                ->assertJsonPath('jumlah_data', 0);
        }

        $this->assertDatabaseCount('bukus', 2);
    }

    public function test_sort_berbahaya_kembali_ke_urutan_bawaan(): void
    {
        $this->isiBuku();

        $this->getJson('/api/buku?sort=' . urlencode('id;DROP TABLE bukus'))
            ->assertStatus(200)
            ->assertJsonPath('jumlah_data', 2);

        $this->assertDatabaseCount('bukus', 2);
    }

    public function test_parameter_pencarian_tidak_wajar_ditolak_422(): void
    {
        $this->getJson('/api/buku?q[]=x')->assertStatus(422)->assertJsonValidationErrors('q');
        $this->getJson('/api/buku?q=' . str_repeat('a', 51))->assertStatus(422)->assertJsonValidationErrors('q');
    }

    public function test_payload_sql_injection_pada_form_login_gagal(): void
    {
        User::factory()->create(['email' => 'pustakawan@kampus.ac.id', 'password' => Hash::make('rahasia123'), 'role' => 'pustakawan']);

        // Payload di kolom email ditolak validasi format email
        $this->post('/perpus/login', ['email' => "' OR '1'='1' -- ", 'password' => 'apa saja'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Payload di kolom password tidak membypass Auth::attempt (binding + hash)
        $this->post('/perpus/login', ['email' => 'pustakawan@kampus.ac.id', 'password' => "' OR '1'='1"])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // ===== 2. Anti XSS =====

    public function test_payload_xss_pada_buku_disimpan_sebagai_teks_dan_halaman_memakai_textcontent(): void
    {
        foreach ($this->payloadXss as $i => $payload) {
            $this->postJson('/api/buku', ['kode_buku' => 'XSS' . $i, 'judul_buku' => $payload, 'penulis' => 'Penguji', 'stok' => 1])
                ->assertStatus(201);
        }
        $this->assertDatabaseHas('bukus', ['judul_buku' => $this->payloadXss[1]]);

        $html = $this->get('/perpus/katalog-api')->assertStatus(200)->getContent();
        $this->assertStringContainsString('td.textContent = teks;', $html);
        $this->assertStringNotContainsString('innerHTML +=', $html);
    }

    public function test_portal_mahasiswa_tidak_lagi_memakai_innerhtml_untuk_data_api(): void
    {
        $html = $this->get('/client-mahasiswa')->assertStatus(200)->getContent();

        $this->assertStringNotContainsString('innerHTML +=', $html);
        $this->assertStringNotContainsString('${mhs.nama}', $html);
        $this->assertStringContainsString('td.textContent = nilai;', $html);
    }

    public function test_payload_xss_pada_nama_registrasi_tampil_aman_di_dashboard(): void
    {
        $this->post('/perpus/register', [
            'name' => $this->payloadXss[0], 'email' => 'xss@kampus.ac.id', 'password' => 'rahasia123', 'role' => 'anggota',
        ])->assertRedirect('/perpus/login');

        $user = User::where('email', 'xss@kampus.ac.id')->first();
        $html = $this->actingAs($user)->get('/perpus/dashboard')->assertStatus(200)->getContent();

        $this->assertStringContainsString('&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString("<script>alert('XSS')</script>", $html);
    }

    public function test_payload_xss_pada_parameter_url_laboratorium_tidak_tereksekusi(): void
    {
        foreach ($this->payloadXss as $payload) {
            $html = $this->get('/laboratorium/simulasi/LAB01?mahasiswa=' . urlencode($payload))
                ->assertStatus(200)
                ->assertSee('Jumlah mahasiswa harus berupa angka bulat')
                ->getContent();

            $this->assertStringNotContainsString($payload, $html);
        }

        $html = $this->get('/laboratorium/laporan?status=' . urlencode($this->payloadXss[1]))->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('<img src=x', $html);
    }

    // ===== 3. Pertahanan pendukung (pemeriksaan statis kode) =====

    public function test_tidak_ada_view_yang_memakai_sintaks_unescaped(): void
    {
        foreach (glob(resource_path('views/**/*.blade.php')) ?: [] as $f) {
            $this->assertStringNotContainsString('{!!', file_get_contents($f), basename($f));
        }
        foreach (glob(resource_path('views/*.blade.php')) as $f) {
            $this->assertStringNotContainsString('{!!', file_get_contents($f), basename($f));
        }
    }

    public function test_setiap_form_post_memakai_csrf(): void
    {
        foreach (glob(resource_path('views/*.blade.php')) as $f) {
            $isi = file_get_contents($f);
            $jumlahForm = preg_match_all('/<form[^>]*method="POST"/i', $isi);
            if ($jumlahForm > 0) {
                $this->assertGreaterThanOrEqual($jumlahForm, substr_count($isi, '@csrf'), basename($f) . ' memiliki form POST tanpa @csrf');
            }
        }
    }

    public function test_setiap_model_eloquent_mendefinisikan_fillable(): void
    {
        foreach (glob(app_path('Models/*.php')) as $f) {
            $kelas = 'App\\Models\\' . basename($f, '.php');
            if (!class_exists($kelas) || !is_subclass_of($kelas, Model::class)) {
                continue; // Laboratorium & MataKuliah adalah model data statis, bukan Eloquent
            }
            $this->assertNotEmpty((new $kelas)->getFillable(), "$kelas belum mendefinisikan \$fillable");
        }
    }

    public function test_tidak_ada_query_mentah_yang_menggabungkan_variabel(): void
    {
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(app_path()));
        foreach ($iterator as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $isi = file_get_contents($file->getPathname());
            $this->assertDoesNotMatchRegularExpression('/(DB::(select|statement|unprepared)|whereRaw|orderByRaw|havingRaw)\s*\(\s*"[^"]*\$/', $isi, $file->getFilename());
        }
    }

    public function test_lembar_kerja_audit_dapat_diakses(): void
    {
        $this->get('/audit-keamanan')
            ->assertStatus(200)
            ->assertSee('Lembar Kerja Audit Keamanan Web')
            ->assertSee('231011402455')
            // Ditulis sebagai entitas &#123;...&#125; agar tampil sebagai teks {!! !!} dan tidak diproses Blade
            ->assertSee('&#123;!! !!&#125;', false);
    }

    public function test_cookie_sesi_http_only_dan_same_site(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
    }
}
