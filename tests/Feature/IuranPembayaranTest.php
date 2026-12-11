<?php

namespace Tests\Feature;

use App\Models\JenisIuran;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IuranPembayaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_perhitungan_jumlah_iuran_masak_harian(): void
    {
        // 3 hari masak: 22 Nov s/d 24 Nov (inclusive) = 3 hari * 5.000 = 15.000
        $mulai = '2026-11-22';
        $selesai = '2026-11-24';
        $nominalPerHari = 5000.0;

        $total = Pembayaran::hitungJumlahMasak($mulai, $selesai, $nominalPerHari);
        $this->assertEquals(15000.0, $total);

        // 1 hari masak: 22 Nov s/d 22 Nov = 1 hari * 5.000 = 5.000
        $total1Hari = Pembayaran::hitungJumlahMasak($mulai, $mulai, $nominalPerHari);
        $this->assertEquals(5000.0, $total1Hari);

        // 7 hari masak = 35.000
        $selesai7 = '2026-11-28';
        $total7Hari = Pembayaran::hitungJumlahMasak($mulai, $selesai7, $nominalPerHari);
        $this->assertEquals(35000.0, $total7Hari);
    }

    public function test_santri_dapat_mengajukan_iuran_dan_melihat_tombol_wa(): void
    {
        $santri = Santri::first();
        $userSantri = $santri->user;
        $iuranMasak = JenisIuran::where('nama', 'LIKE', '%Masak%')->first();

        $response = $this->actingAs($userSantri)->post(route('santri.bayar.store'), [
            'jenis_iuran_id' => $iuranMasak->id,
            'periode_mulai' => '2026-12-01',
            'periode_selesai' => '2026-12-03', // 3 hari = 15.000
            'catatan' => 'Uang masak 3 hari',
        ]);
        $response->assertRedirect();

        $pembayaran = Pembayaran::latest('id')->first();

        $this->assertNotNull($pembayaran);
        $this->assertEquals(15000.0, (float) $pembayaran->jumlah);
        $this->assertEquals('menunggu', $pembayaran->status);

        $response->assertRedirect(route('santri.bayar.sukses', $pembayaran));

        // Halaman sukses menampilkan tombol wa.me
        $responseSukses = $this->actingAs($userSantri)->get(route('santri.bayar.sukses', $pembayaran));
        $responseSukses->assertStatus(200);
        $responseSukses->assertSee('https://wa.me/', false);
        $responseSukses->assertSee('Kirim Bukti via WhatsApp');
    }

    public function test_bendahara_dapat_menyetujui_spp_tetapi_dilarang_menyetujui_masak(): void
    {
        $bendahara = User::where('role', 'bendahara')->first();
        $santri = Santri::first();

        $spp = JenisIuran::where('nama', 'LIKE', '%SPP%')->first();
        $masak = JenisIuran::where('nama', 'LIKE', '%Masak%')->first();

        // 1. Pengajuan SPP
        $pembayaranSpp = Pembayaran::create([
            'santri_id' => $santri->id,
            'jenis_iuran_id' => $spp->id,
            'periode_mulai' => '2026-12-01',
            'periode_selesai' => '2026-12-31',
            'jumlah' => 50000,
            'status' => 'menunggu',
        ]);

        // Bendahara menyetujui SPP -> SUKSES
        $responseVerif = $this->actingAs($bendahara)->put(route('bendahara.verifikasi.update', $pembayaranSpp), [
            'status' => 'disetujui',
        ]);
        $responseVerif->assertRedirect(route('bendahara.verifikasi.index'));

        $pembayaranSpp->refresh();
        $this->assertEquals('disetujui', $pembayaranSpp->status);
        $this->assertEquals($bendahara->id, $pembayaranSpp->diverifikasi_oleh);

        // 2. Pengajuan Masak
        $pembayaranMasak = Pembayaran::create([
            'santri_id' => $santri->id,
            'jenis_iuran_id' => $masak->id,
            'periode_mulai' => '2026-12-01',
            'periode_selesai' => '2026-12-05',
            'jumlah' => 25000,
            'status' => 'menunggu',
        ]);

        // Bendahara mencoba menyetujui Masak -> DITOLAK 403 Forbidden!
        $responseIlegal = $this->actingAs($bendahara)->put(route('bendahara.verifikasi.update', $pembayaranMasak), [
            'status' => 'disetujui',
        ]);
        $responseIlegal->assertStatus(403);
    }

    public function test_admin_dapat_menyetujui_masak_tetapi_dilarang_menyetujui_spp(): void
    {
        $admin = User::where('role', 'admin')->first();
        $santri = Santri::first();

        $spp = JenisIuran::where('nama', 'LIKE', '%SPP%')->first();
        $masak = JenisIuran::where('nama', 'LIKE', '%Masak%')->first();

        // 1. Pengajuan Masak
        $pembayaranMasak = Pembayaran::create([
            'santri_id' => $santri->id,
            'jenis_iuran_id' => $masak->id,
            'periode_mulai' => '2026-12-10',
            'periode_selesai' => '2026-12-12',
            'jumlah' => 15000,
            'status' => 'menunggu',
        ]);

        // Admin menyetujui Masak -> SUKSES
        $responseVerif = $this->actingAs($admin)->put(route('admin.verifikasi.update', $pembayaranMasak), [
            'status' => 'disetujui',
        ]);
        $responseVerif->assertRedirect(route('admin.verifikasi.index'));

        $pembayaranMasak->refresh();
        $this->assertEquals('disetujui', $pembayaranMasak->status);
        $this->assertEquals($admin->id, $pembayaranMasak->diverifikasi_oleh);

        // 2. Pengajuan SPP
        $pembayaranSpp = Pembayaran::create([
            'santri_id' => $santri->id,
            'jenis_iuran_id' => $spp->id,
            'periode_mulai' => '2026-12-01',
            'periode_selesai' => '2026-12-31',
            'jumlah' => 50000,
            'status' => 'menunggu',
        ]);

        // Admin mencoba menyetujui SPP di halaman verifikasi -> DITOLAK 403 Forbidden!
        $responseIlegal = $this->actingAs($admin)->put(route('admin.verifikasi.update', $pembayaranSpp), [
            'status' => 'disetujui',
        ]);
        $responseIlegal->assertStatus(403);
    }

    public function test_penolakan_pembayaran_dengan_alasan_dan_pengajuan_ulang(): void
    {
        $bendahara = User::where('role', 'bendahara')->first();
        $santri = Santri::first();
        $userSantri = $santri->user;
        $sampah = JenisIuran::where('nama', 'LIKE', '%Sampah%')->first();

        $pembayaran = Pembayaran::create([
            'santri_id' => $santri->id,
            'jenis_iuran_id' => $sampah->id,
            'periode_mulai' => '2026-12-01',
            'periode_selesai' => '2026-12-31',
            'jumlah' => 10000,
            'status' => 'menunggu',
        ]);

        // Bendahara menolak dengan alasan
        $this->actingAs($bendahara)->put(route('bendahara.verifikasi.update', $pembayaran), [
            'status' => 'ditolak',
            'alasan_tolak' => 'Bukti struk transfer tidak terbaca jelas',
        ])->assertRedirect(route('bendahara.verifikasi.index'));

        $pembayaran->refresh();
        $this->assertEquals('ditolak', $pembayaran->status);
        $this->assertEquals('Bukti struk transfer tidak terbaca jelas', $pembayaran->alasan_tolak);

        // Santri dapat melihat status ditolak di riwayat
        $this->actingAs($userSantri)->get(route('santri.riwayat'))
            ->assertStatus(200)
            ->assertSee('Ditolak: Bukti struk transfer tidak terbaca jelas')
            ->assertSee('Ajukan Ulang');
    }

    public function test_pencatatan_pembayaran_langsung_tunai_langsung_disetujui(): void
    {
        $bendahara = User::where('role', 'bendahara')->first();
        $santri = Santri::first();
        $spp = JenisIuran::where('nama', 'LIKE', '%SPP%')->first();

        $response = $this->actingAs($bendahara)->post(route('bendahara.tunai.store'), [
            'santri_id' => $santri->id,
            'jenis_iuran_id' => $spp->id,
            'periode_mulai' => '2027-01-01',
            'periode_selesai' => '2027-01-31',
            'catatan' => 'Bayar tunai di kantor bendahara',
        ]);

        $response->assertRedirect(route('bendahara.rekap.index'));

        $bayar = Pembayaran::latest('id')->first();

        $this->assertNotNull($bayar);
        $this->assertEquals('disetujui', $bayar->status);
        $this->assertEquals('tunai', $bayar->tipe_pembayaran);
        $this->assertEquals($bendahara->id, $bayar->diverifikasi_oleh);
    }
}
