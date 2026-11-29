<?php

namespace Tests\Feature;

use Tests\TestCase;

// Verifikasi Latihan Pertemuan 17: Laporan Kas Himpunan (filter, PDF, CSV, print).
class LaporanKasTest extends TestCase
{
    public function test_halaman_laporan_menampilkan_semua_transaksi_dan_rekap(): void
    {
        $response = $this->get('/laporan');

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan Kas Himpunan Mahasiswa (Kategori: Semua)');
        $response->assertSee('TRX-005');
        $response->assertSee('Rp 4.500.000');   // total pemasukan
        $response->assertSee('Rp 1.900.000');   // total pengeluaran
        $response->assertSee('Rp 2.600.000');   // saldo akhir
        $response->assertSee('@media print', false);
        $response->assertSee('window.print()', false);
    }

    public function test_filter_pengeluaran_mengubah_tabel_dan_tombol_export(): void
    {
        $response = $this->get('/laporan?kategori=Pengeluaran');

        $response->assertStatus(200);
        $response->assertDontSee('TRX-001');
        $response->assertSee('Rp -1.900.000');
        // Tombol export ikut membawa filter yang sedang aktif
        $response->assertSee('/laporan/pdf?kategori=Pengeluaran&amp;mode=stream', false);
        $response->assertSee('/laporan/excel?kategori=Pengeluaran', false);
    }

    public function test_export_pdf_preview_dan_download(): void
    {
        $preview = $this->get('/laporan/pdf?kategori=Semua&mode=stream');
        $preview->assertStatus(200);
        $preview->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $preview->getContent());
        $this->assertStringContainsString('inline', $preview->headers->get('Content-Disposition'));

        $unduh = $this->get('/laporan/pdf?kategori=Pengeluaran&mode=download');
        $unduh->assertStatus(200);
        $this->assertStringContainsString('attachment', $unduh->headers->get('Content-Disposition'));
        $this->assertStringContainsString('Laporan-Kas-Pengeluaran-', $unduh->headers->get('Content-Disposition'));
    }

    public function test_export_csv_memakai_bom_dan_pemisah_titik_koma(): void
    {
        $response = $this->get('/laporan/excel?kategori=Semua');
        $response->assertStatus(200);
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));

        $isi = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);
        $this->assertStringContainsString('No;"Kode Transaksi";Tanggal;Keterangan;Kategori;"Nominal (Rp)"', $isi);
        $this->assertStringContainsString('"SALDO AKHIR";;2600000', $isi);
    }
}
