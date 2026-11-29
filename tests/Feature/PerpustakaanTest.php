<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// Verifikasi Tugas Pertemuan 14 (Autentikasi & Role) dan 15 (RESTful API Buku).
// Memakai database SQLite in-memory (lihat phpunit.xml), jadi database MySQL tidak tersentuh.
class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    // ===== Tugas 14 =====

    public function test_registrasi_menyimpan_password_terenkripsi(): void
    {
        $response = $this->post('/perpus/register', [
            'name'     => 'Pustakawan Uji',
            'email'    => 'pustakawan@kampus.ac.id',
            'password' => 'rahasia123',
            'role'     => 'pustakawan',
        ]);

        $response->assertRedirect('/perpus/login');

        $user = User::where('email', 'pustakawan@kampus.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertSame('pustakawan', $user->role);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_registrasi_menolak_role_di_luar_pustakawan_dan_anggota(): void
    {
        $response = $this->post('/perpus/register', [
            'name'     => 'Penyusup',
            'email'    => 'penyusup@kampus.ac.id',
            'password' => 'rahasia123',
            'role'     => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'penyusup@kampus.ac.id']);
    }

    public function test_login_berhasil_diarahkan_ke_dashboard_perpus(): void
    {
        User::factory()->create([
            'email'    => 'anggota@kampus.ac.id',
            'password' => Hash::make('rahasia123'),
            'role'     => 'anggota',
        ]);

        $response = $this->post('/perpus/login', [
            'email'    => 'anggota@kampus.ac.id',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/perpus/dashboard');
        $this->assertAuthenticated();
    }

    public function test_tamu_yang_belum_login_diarahkan_ke_halaman_login(): void
    {
        $response = $this->get('/perpus/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_anggota_hanya_boleh_pinjam_buku(): void
    {
        $anggota = User::factory()->create(['role' => 'anggota']);

        $this->actingAs($anggota)->get('/perpus/pinjam-buku')->assertStatus(200);
        $this->actingAs($anggota)->get('/perpus/kelola-buku')->assertStatus(403);
    }

    public function test_pustakawan_hanya_boleh_kelola_buku(): void
    {
        $pustakawan = User::factory()->create(['role' => 'pustakawan']);

        $this->actingAs($pustakawan)->get('/perpus/kelola-buku')->assertStatus(200);
        $this->actingAs($pustakawan)->get('/perpus/pinjam-buku')->assertStatus(403);
    }

    // ===== Tugas 15 =====

    public function test_api_buku_tambah_dan_ambil_data(): void
    {
        $this->postJson('/api/buku', [
            'kode_buku'  => 'BK001',
            'judul_buku' => 'Belajar Laravel',
            'penulis'    => 'Septa',
            'stok'       => 5,
        ])->assertStatus(201)->assertJsonPath('status', true);

        $this->getJson('/api/buku')
            ->assertStatus(200)
            ->assertJsonPath('jumlah_data', 1)
            ->assertJsonPath('data.0.kode_buku', 'BK001');
    }

    public function test_api_buku_menolak_kode_kembar_dan_input_kosong_dengan_422(): void
    {
        Buku::create(['kode_buku' => 'BK001', 'judul_buku' => 'A', 'penulis' => 'B', 'stok' => 1]);

        $this->postJson('/api/buku', [
            'kode_buku'  => 'BK001',
            'judul_buku' => 'Judul Lain',
            'penulis'    => 'Penulis Lain',
            'stok'       => 2,
        ])->assertStatus(422)->assertJsonValidationErrors('kode_buku');

        $this->postJson('/api/buku', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['kode_buku', 'judul_buku', 'penulis', 'stok']);

        $this->postJson('/api/buku', [
            'kode_buku'  => 'BK002',
            'judul_buku' => 'Stok Negatif',
            'penulis'    => 'X',
            'stok'       => -1,
        ])->assertStatus(422)->assertJsonValidationErrors('stok');
    }

    public function test_api_buku_detail_ubah_hapus_dan_404(): void
    {
        $buku = Buku::create(['kode_buku' => 'BK001', 'judul_buku' => 'Lama', 'penulis' => 'B', 'stok' => 1]);

        $this->getJson('/api/buku/' . $buku->id)->assertStatus(200)->assertJsonPath('data.judul_buku', 'Lama');
        $this->getJson('/api/buku/9999')->assertStatus(404)->assertJsonPath('status', false);

        $this->putJson('/api/buku/' . $buku->id, [
            'kode_buku'  => 'BK001',
            'judul_buku' => 'Baru',
            'penulis'    => 'B',
            'stok'       => 3,
        ])->assertStatus(200)->assertJsonPath('data.judul_buku', 'Baru');

        $this->deleteJson('/api/buku/' . $buku->id)->assertStatus(200);
        $this->deleteJson('/api/buku/' . $buku->id)->assertStatus(404);
        $this->assertDatabaseMissing('bukus', ['id' => $buku->id]);
    }

    public function test_halaman_konsumen_katalog_api_dapat_diakses(): void
    {
        $this->get('/perpus/katalog-api')
            ->assertStatus(200)
            ->assertSee('Katalog Buku E-Perpustakaan');
    }
}
