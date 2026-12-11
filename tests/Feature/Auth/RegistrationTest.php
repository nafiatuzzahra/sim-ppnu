<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrasi_publik_dinonaktifkan_dan_dialihkan_ke_login(): void
    {
        $response = $this->get('/register');

        $response->assertRedirect('/login');
    }

    public function test_publik_tidak_dapat_mendaftar_sendiri(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pengguna Ilegal',
            'email' => 'ilegal@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'email' => 'ilegal@example.com',
        ]);
    }
}
