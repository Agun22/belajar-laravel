<?php

namespace Tests\Feature;

use Tests\TestCase;

// Verifikasi halaman hasil Latihan & Tugas Pertemuan 18 (fitur dari branch Git).
class GitLatihanTest extends TestCase
{
    public function test_route_tentang_dari_praktik_git_diff(): void
    {
        $this->get('/tentang')->assertStatus(200)->assertSee('Portal Akademik Versi 1.1');
    }

    public function test_halaman_profil_dari_branch_fitur_profil(): void
    {
        $this->get('/profil')->assertStatus(200)->assertSee('Rizky Pratama')->assertSee('2410114001');
    }

    public function test_halaman_kontak_dari_branch_fitur_kontak(): void
    {
        $this->get('/kontak')
            ->assertStatus(200)
            ->assertSee('Kontak Kampus')
            ->assertSee('informatika@kampus.ac.id')
            ->assertSee('(021) 7412 5500');
    }

    public function test_lembar_kerja_git_menampilkan_hash_commit(): void
    {
        $this->get('/lkm-git')
            ->assertStatus(200)
            ->assertSee('Lembar Kerja Mahasiswa (LKM)')
            ->assertSee('fitur-laporan-lab')
            ->assertSee('a7e79a3');
    }
}
