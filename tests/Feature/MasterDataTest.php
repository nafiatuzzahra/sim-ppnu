<?php

namespace Tests\Feature;

use App\Models\Asatidz;
use App\Models\Berita;
use App\Models\JadwalPiket;
use App\Models\ProfilPondok;
use App\Models\Program;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_dapat_crud_santri_dan_filter(): void
    {
        $admin = User::where('role', 'admin')->first();

        // 1. Create Santri
        $responseCreate = $this->actingAs($admin)->post(route('admin.santris.store'), [
            'nis' => 'NU-TEST-999',
            'nama' => 'Santri Percobaan',
            'jenis_kelamin' => 'L',
            'nama_wali' => 'Wali Percobaan',
            'kamar' => 'Kamar Baru',
            'kelas' => 'Ula 1',
            'status' => 'aktif',
        ]);
        $responseCreate->assertRedirect(route('admin.santris.index'));
        $this->assertDatabaseHas('santris', ['nis' => 'NU-TEST-999']);

        $santri = Santri::where('nis', 'NU-TEST-999')->first();

        // 2. Filter Santri
        $responseFilterL = $this->actingAs($admin)->get(route('admin.santris.index', ['jenis_kelamin' => 'L']));
        $responseFilterL->assertStatus(200);
        $responseFilterL->assertSee('Santri Percobaan');

        $responseFilterP = $this->actingAs($admin)->get(route('admin.santris.index', ['jenis_kelamin' => 'P']));
        $responseFilterP->assertStatus(200);
        $responseFilterP->assertDontSee('Santri Percobaan');

        // 3. Update Santri
        $responseUpdate = $this->actingAs($admin)->put(route('admin.santris.update', $santri), [
            'nis' => 'NU-TEST-999',
            'nama' => 'Santri Percobaan Diperbarui',
            'jenis_kelamin' => 'L',
            'nama_wali' => 'Wali Percobaan',
            'kamar' => 'Kamar Baru 2',
            'kelas' => 'Ula 2',
            'status' => 'aktif',
        ]);
        $responseUpdate->assertRedirect(route('admin.santris.index'));
        $this->assertDatabaseHas('santris', ['nama' => 'Santri Percobaan Diperbarui']);

        // 4. Delete Santri
        $responseDelete = $this->actingAs($admin)->delete(route('admin.santris.destroy', $santri));
        $responseDelete->assertRedirect(route('admin.santris.index'));
        $this->assertDatabaseMissing('santris', ['nis' => 'NU-TEST-999']);
    }

    public function test_admin_mengelola_program_dan_pengasuh_hanya_memantau(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pengasuh = User::where('role', 'pengasuh')->first();

        // 1. Admin dapat membuat program
        $this->actingAs($admin)->post(route('admin.programs.store'), [
            'nama' => 'Program Binaan Khusus',
            'deskripsi' => 'Deskripsi program binaan',
            'aktif' => '1',
        ])->assertRedirect(route('admin.programs.index'));
        $this->assertDatabaseHas('programs', ['nama' => 'Program Binaan Khusus']);

        $prog = Program::where('nama', 'Program Binaan Khusus')->first();

        // 2. Pengasuh dapat memantau program
        $this->actingAs($pengasuh)->get(route('pengasuh.programs.index'))
            ->assertStatus(200)
            ->assertSee('Program Binaan Khusus')
            ->assertSee('Mode Pemantauan');

        // 3. Pengasuh TIDAK BISA membuat program (403 Forbidden)
        $this->actingAs($pengasuh)->post(route('admin.programs.store'), [
            'nama' => 'Program Dibuat Pengasuh',
            'deskripsi' => 'Harus ditolak',
        ])->assertStatus(403);

        // 4. Pengasuh TIDAK BISA mengedit program (403 Forbidden)
        $this->actingAs($pengasuh)->put(route('admin.programs.update', $prog), [
            'nama' => 'Program Edit Pengasuh',
            'deskripsi' => 'Harus ditolak',
        ])->assertStatus(403);
    }

    public function test_admin_mengelola_profil_pondok_dan_pengasuh_hanya_memantau(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pengasuh = User::where('role', 'pengasuh')->first();
        $sejarah = ProfilPondok::where('bagian', 'sejarah')->first();

        // 1. Pengasuh dapat memantau profil pondok (read-only)
        $this->actingAs($pengasuh)->get(route('pengasuh.profil.index'))
            ->assertStatus(200)
            ->assertSee($sejarah->judul);

        // 2. Admin dapat memperbarui profil pondok
        $this->actingAs($admin)->put(route('admin.profil.update', $sejarah), [
            'judul' => 'Sejarah Lengkap Pesantren Diperbarui Admin',
            'isi' => 'Pondok Pesantren Nadhrotul Ulum didirikan dengan penuh berkah...',
        ])->assertRedirect(route('admin.profil.index'));

        $this->assertDatabaseHas('profil_pondok', [
            'bagian' => 'sejarah',
            'judul' => 'Sejarah Lengkap Pesantren Diperbarui Admin',
        ]);

        // 3. Pengasuh TIDAK BISA memperbarui profil pondok (403 Forbidden)
        $this->actingAs($pengasuh)->put(route('admin.profil.update', $sejarah), [
            'judul' => 'Diubah Pengasuh',
            'isi' => 'Harus ditolak',
        ])->assertStatus(403);
    }

    public function test_admin_kelola_jadwal_piket_dan_santri_melihat_jadwal(): void
    {
        $admin = User::where('role', 'admin')->first();
        $santri = Santri::first();
        $userSantri = $santri->user;

        // Admin buat jadwal piket
        $this->actingAs($admin)->post(route('admin.jadwal-piket.store'), [
            'santri_id' => $santri->id,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Piket Masak Sayur dan Lauk Siang',
        ])->assertRedirect(route('admin.jadwal-piket.index'));

        $this->assertDatabaseHas('jadwal_pikets', [
            'santri_id' => $santri->id,
            'keterangan' => 'Piket Masak Sayur dan Lauk Siang',
        ]);

        // Santri login dan melihat jadwalnya
        $this->actingAs($userSantri)->get(route('santri.piket'))
            ->assertStatus(200)
            ->assertSee('Piket Masak Sayur dan Lauk Siang')
            ->assertSee('HARI INI');
    }
}
