<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_dan_redirect_ke_dashboard_sesuai_peran(): void
    {
        // 1. Admin
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));

        // 2. Pengasuh
        $pengasuh = User::where('role', 'pengasuh')->first();
        $this->actingAs($pengasuh)->get('/dashboard')
            ->assertRedirect(route('pengasuh.dashboard'));

        // 3. Bendahara
        $bendahara = User::where('role', 'bendahara')->first();
        $this->actingAs($bendahara)->get('/dashboard')
            ->assertRedirect(route('bendahara.dashboard'));

        // 4. Santri
        $santri = User::where('role', 'santri')->first();
        $this->actingAs($santri)->get('/dashboard')
            ->assertRedirect(route('santri.dashboard'));
    }

    public function test_pembatasan_akses_per_peran_menghasilkan_403(): void
    {
        $santri = User::where('role', 'santri')->first();
        $bendahara = User::where('role', 'bendahara')->first();
        $pengasuh = User::where('role', 'pengasuh')->first();

        // Santri dilarang masuk admin & bendahara dashboard
        $this->actingAs($santri)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($santri)->get('/bendahara/dashboard')->assertStatus(403);
        $this->actingAs($santri)->get('/pengasuh/dashboard')->assertStatus(403);

        // Bendahara dilarang masuk admin dashboard
        $this->actingAs($bendahara)->get('/admin/dashboard')->assertStatus(403);

        // Pengasuh dilarang masuk bendahara dashboard
        $this->actingAs($pengasuh)->get('/bendahara/dashboard')->assertStatus(403);
    }

    public function test_dashboard_pengasuh_dan_admin_dapat_dibuka_tanpa_error(): void
    {
        $pengasuh = User::where('role', 'pengasuh')->first();
        $admin = User::where('role', 'admin')->first();

        // 1. Dashboard Pengasuh
        $responsePengasuh = $this->actingAs($pengasuh)->get(route('pengasuh.dashboard'));
        $responsePengasuh->assertStatus(200);
        $responsePengasuh->assertSee('Dashboard Pengasuh');
        $responsePengasuh->assertSee('Pantau Profil Pondok');

        // 2. Dashboard Admin
        $responseAdmin = $this->actingAs($admin)->get(route('admin.dashboard'));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('Dashboard Administrator');
        $responseAdmin->assertSee('Profil dan Sambutan Website Pondok');
        $responseAdmin->assertSee('Kurikulum dan Program Pondok');
        $responseAdmin->assertSee(route('admin.profil.index'));
        $responseAdmin->assertSee(route('admin.programs.index'));
    }

    public function test_admin_dapat_membuat_dan_mengubah_akun_pengguna_serta_reset_password(): void
    {
        $admin = User::where('role', 'admin')->first();

        // 1. Admin tambah user baru
        $responseCreate = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Ustadz Baru',
            'email' => 'ustadzbaru@nadhrotululum.ponpes.id',
            'role' => 'pengasuh',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'no_hp' => '08999999999',
            'aktif' => '1',
        ]);

        $responseCreate->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'ustadzbaru@nadhrotululum.ponpes.id']);

        $newUser = User::where('email', 'ustadzbaru@nadhrotululum.ponpes.id')->first();

        // 2. Admin update data user
        $responseUpdate = $this->actingAs($admin)->put(route('admin.users.update', $newUser), [
            'name' => 'Ustadz Pembina',
            'email' => 'ustadzbaru@nadhrotululum.ponpes.id',
            'role' => 'pengasuh',
            'no_hp' => '08888888888',
            'aktif' => '1',
        ]);
        $responseUpdate->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['name' => 'Ustadz Pembina']);

        // 3. Admin reset password user
        $responseReset = $this->actingAs($admin)->post(route('admin.users.reset-password', $newUser), [
            'password' => 'newsecretpass123',
            'password_confirmation' => 'newsecretpass123',
        ]);
        $responseReset->assertRedirect(route('admin.users.index'));

        $newUser->refresh();
        $this->assertTrue(Hash::check('newsecretpass123', $newUser->password));
    }

    public function test_santri_dapat_melihat_jadwal_ngaji_harian_di_dashboard(): void
    {
        $santriUser = User::where('role', 'santri')->first();

        $response = $this->actingAs($santriUser)->get(route('santri.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Jadwal Pengajian Kitab');
        $response->assertSee('Tafsir Al-Jalalain');
        $response->assertSee('Fathul Qorib Al-Mujib');
    }
}

