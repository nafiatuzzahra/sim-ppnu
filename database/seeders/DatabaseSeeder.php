<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProfilPondokSeeder::class,
            ProgramSeeder::class,
            AsatidzSeeder::class,
            BeritaSeeder::class,
            SantriSeeder::class,
            JenisIuranSeeder::class,
            JadwalPiketSeeder::class,
            PembayaranSeeder::class,
        ]);
    }
}
