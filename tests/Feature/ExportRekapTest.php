<?php

namespace Tests\Feature;

use App\Models\JenisIuran;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportRekapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_dapat_export_excel_dan_pdf_rekap_pembayaran(): void
    {
        $admin = User::where('role', 'admin')->first();

        // 1. Export Excel CSV
        $responseExcel = $this->actingAs($admin)->get(route('admin.rekap.export.excel'));
        $responseExcel->assertStatus(200);
        $this->assertTrue(str_contains($responseExcel->headers->get('content-type'), 'text/csv'));
        $this->assertTrue(str_contains($responseExcel->headers->get('content-disposition'), 'rekap_pembayaran_ppnu_'));

        // 2. Export / Print PDF view
        $responsePdf = $this->actingAs($admin)->get(route('admin.rekap.export.pdf'));
        $responsePdf->assertStatus(200);
        $responsePdf->assertSee('Laporan Rekapitulasi Pembayaran Iuran');
        $responsePdf->assertSee('Pondok Pesantren ' . config('pondok.nama'));
    }

    public function test_pengasuh_dapat_memantau_dan_export_rekap(): void
    {
        $pengasuh = User::where('role', 'pengasuh')->first();

        $responseExcel = $this->actingAs($pengasuh)->get(route('pengasuh.rekap.export.excel'));
        $responseExcel->assertStatus(200);
        $this->assertTrue(str_contains($responseExcel->headers->get('content-type'), 'text/csv'));

        $responsePdf = $this->actingAs($pengasuh)->get(route('pengasuh.rekap.export.pdf'));
        $responsePdf->assertStatus(200);
        $responsePdf->assertSee('Laporan Rekapitulasi Pembayaran Iuran');
    }

    public function test_bendahara_dapat_export_rekap_khusus_spp_dan_sampah(): void
    {
        $bendahara = User::where('role', 'bendahara')->first();

        $responseExcel = $this->actingAs($bendahara)->get(route('bendahara.rekap.export.excel'));
        $responseExcel->assertStatus(200);

        $responsePdf = $this->actingAs($bendahara)->get(route('bendahara.rekap.export.pdf'));
        $responsePdf->assertStatus(200);
    }
}
