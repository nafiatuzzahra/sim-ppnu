<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\ProfilPondok;
use App\Models\Program;
use App\Models\Asatidz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_halaman_utama_profil_dapat_diakses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(config('pondok.nama'));
        $response->assertSee(config('pondok.tagline'));
        $response->assertSee('Sambutan Pengasuh');
        $response->assertSee('Visi dan Misi');
        $response->assertSee('Dewan Asatidz');
        $response->assertSee('Fasilitas Pesantren');
        $response->assertDontSee('Rutinitas Harian Santri');
        $response->assertSee('Program Unggulan');
        $response->assertSee('Galeri dan Dokumentasi');
        $response->assertSee('Potret Kegiatan Santri');
        $response->assertSee('Google Drive');
    }

    public function test_halaman_berita_dan_detail_berita_dapat_diakses(): void
    {
        $berita = Berita::first();
        $this->assertNotNull($berita);

        $responseList = $this->get('/berita');
        $responseList->assertStatus(200);
        $responseList->assertSee($berita->judul);

        $responseDetail = $this->get('/berita/' . $berita->slug);
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee($berita->judul);
    }

    public function test_halaman_info_pendaftaran_dapat_diakses(): void
    {
        $response = $this->get('/pendaftaran');

        $response->assertStatus(200);
        $response->assertSee('Informasi Pendaftaran Santri Baru');
    }

    public function test_registrasi_publik_dinonaktifkan_dan_diarahkan_ke_login(): void
    {
        $response = $this->get('/register');

        $response->assertRedirect('/login');
    }
}

