<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        User::firstOrCreate(
            ['email' => 'admin@nadhrotululum.ponpes.id'],
            [
                'name' => 'Administrator Pondok',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'no_hp' => '081234567891',
                'aktif' => true,
            ]
        );

        // 2. Pengasuh
        User::firstOrCreate(
            ['email' => 'pengasuh@nadhrotululum.ponpes.id'],
            [
                'name' => 'Pengasuh Pondok Pesantren',
                'password' => Hash::make('password'),
                'role' => 'pengasuh',
                'no_hp' => '081234567890',
                'aktif' => true,
            ]
        );

        // 3. Bendahara
        User::firstOrCreate(
            ['email' => 'bendahara@nadhrotululum.ponpes.id'],
            [
                'name' => 'Bendahara Pondok',
                'password' => Hash::make('password'),
                'role' => 'bendahara',
                'no_hp' => '081234567892',
                'aktif' => true,
            ]
        );

        // 4. Santri Putra (Ahmad Fikri)
        User::firstOrCreate(
            ['email' => 'santri@nadhrotululum.ponpes.id'],
            [
                'name' => 'Ahmad Fikri Mubarok',
                'password' => Hash::make('password'),
                'role' => 'santri',
                'no_hp' => '081234567893',
                'aktif' => true,
            ]
        );

        // 5. Santri Putri (Siti Fatimah)
        User::firstOrCreate(
            ['email' => 'santriwati@nadhrotululum.ponpes.id'],
            [
                'name' => 'Siti Fatimah Zahra',
                'password' => Hash::make('password'),
                'role' => 'santri',
                'no_hp' => '081234567894',
                'aktif' => true,
            ]
        );
    }
}

