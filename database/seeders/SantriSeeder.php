<?php

namespace Database\Seeders;

use App\Models\Santri;
use App\Models\User;
use Illuminate\Database\Seeder;

class SantriSeeder extends Seeder
{
    public function run(): void
    {
        $userPutra = User::where('email', 'santri@nadhrotululum.ponpes.id')->first();
        $userPutri = User::where('email', 'santriwati@nadhrotululum.ponpes.id')->first();

        // 1. Santri Putra
        Santri::updateOrCreate(
            ['nis' => 'NU-2026-001'],
            [
                'nama' => 'Ahmad Fikri Mubarok',
                'jenis_kelamin' => 'L',
                'nama_wali' => 'Bapak Mubarok',
                'kamar' => 'Kamar Al-Ghazali (Putra)',
                'kelas' => 'Ula 2',
                'status' => 'aktif',
                'user_id' => $userPutra?->id,
            ]
        );

        // 2. Santri Putri
        Santri::updateOrCreate(
            ['nis' => 'NU-2026-002'],
            [
                'nama' => 'Siti Fatimah Zahra',
                'jenis_kelamin' => 'P',
                'nama_wali' => 'Bapak H. Syamsuddin',
                'kamar' => 'Kamar Khadijah (Putri)',
                'kelas' => 'Wustho 1',
                'status' => 'aktif',
                'user_id' => $userPutri?->id,
            ]
        );

        // 3. Contoh Santri Putra Tambahan (belum ada akun user)
        Santri::updateOrCreate(
            ['nis' => 'NU-2026-003'],
            [
                'nama' => 'Muhammad Rifqi Fauzan',
                'jenis_kelamin' => 'L',
                'nama_wali' => 'Bapak Fauzan',
                'kamar' => 'Kamar Ibnu Sina (Putra)',
                'kelas' => 'Ula 1',
                'status' => 'aktif',
                'user_id' => null,
            ]
        );

        // 4. Contoh Santri Putri Tambahan (belum ada akun user)
        Santri::updateOrCreate(
            ['nis' => 'NU-2026-004'],
            [
                'nama' => 'Aisyah Nur Rohmah',
                'jenis_kelamin' => 'P',
                'nama_wali' => 'Bapak Rohmat',
                'kamar' => 'Kamar Aisyah (Putri)',
                'kelas' => 'Ula 1',
                'status' => 'aktif',
                'user_id' => null,
            ]
        );
    }
}

