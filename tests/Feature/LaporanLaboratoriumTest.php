<?php

namespace Tests\Feature;

use Tests\TestCase;

// Verifikasi Tugas Pertemuan 17: laporan inventaris laboratorium (proyek mandiri).
class LaporanLaboratoriumTest extends TestCase
{
    public function test_halaman_laporan_semua_lab_beserta_rekap_dan_tombol_cetak(): void
    {
        $response = $this->get('/laboratorium/laporan');

        $response->assertStatus(200);
        $response->assertSee('Laporan Inventaris Laboratorium Komputer (Status: Semua)');
        $response->assertSee('LAB05');
        $response->assertSee('Total Unit PC:</b> 115 unit', false);
        $response->assertSee('PC Siap Pakai:</b> 90 unit', false);
        $response->assertSee('PC Dalam Maintenance:</b> 25 unit', false);
        $response->assertSee('@media print', false);
        $response->assertSee('window.print()', false);
    }

    public function test_filter_maintenance_sinkron_dengan_tombol_export(): void
    {
        $response = $this->get('/laboratorium/laporan?status=Maintenance');

        $response->assertStatus(200);
        $response->assertSee('LAB03');
        $response->assertDontSee('LAB01');
        $response->assertSee('/laboratorium/laporan/pdf?status=Maintenance&amp;mode=stream', false);
        $response->assertSee('/laboratorium/laporan/excel?status=Maintenance', false);
    }

    public function test_filter_tidak_dikenal_kembali_ke_semua(): void
    {
        $response = $this->get('/laboratorium/laporan?status=<script>');

        $response->assertStatus(200);
        $response->assertSee('(Status: Semua)');
        $response->assertDontSee('<script>', false);
    }

    public function test_export_pdf_preview_dan_download(): void
    {
        $preview = $this->get('/laboratorium/laporan/pdf?status=Tersedia&mode=stream');
        $preview->assertStatus(200);
        $preview->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $preview->getContent());
        $this->assertStringContainsString('inline', $preview->headers->get('Content-Disposition'));

        $unduh = $this->get('/laboratorium/laporan/pdf?status=Semua');
        $unduh->assertStatus(200);
        $this->assertStringContainsString('attachment', $unduh->headers->get('Content-Disposition'));
        $this->assertStringContainsString('Laporan-Inventaris-Lab-Semua-', $unduh->headers->get('Content-Disposition'));
    }

    public function test_export_csv_memakai_bom_dan_baris_rekap(): void
    {
        $response = $this->get('/laboratorium/laporan/excel?status=Tersedia');
        $response->assertStatus(200);
        $this->assertStringContainsString('Laporan-Inventaris-Lab-Tersedia-', $response->headers->get('Content-Disposition'));

        $isi = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);
        $this->assertStringContainsString('No;"Kode Lab";"Nama Laboratorium"', $isi);
        $this->assertStringContainsString('"TOTAL UNIT PC";90', $isi);
        $this->assertStringNotContainsString('LAB03', $isi);
    }
}
