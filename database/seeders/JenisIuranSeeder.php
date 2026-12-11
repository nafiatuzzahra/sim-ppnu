<?php

namespace Database\Seeders;

use App\Models\JenisIuran;
use Illuminate\Database\Seeder;

class JenisIuranSeeder extends Seeder
{
    public function run(): void
    {
        $iurans = [
            [
                'nama' => 'SPP (Syahriyah)',
                'nominal' => 50000,
                'satuan' => 'rupiah',
                'periode' => 'bulanan',
                'penyetuju' => 'bendahara',
                'aktif' => true,
            ],
            [
                'nama' => 'Sampah',
                'nominal' => 10000,
                'satuan' => 'rupiah',
                'periode' => 'bulanan',
                'penyetuju' => 'bendahara',
                'aktif' => true,
            ],
            [
                'nama' => 'Masak',
                'nominal' => 5000,
                'satuan' => 'rupiah',
                'periode' => 'harian',
                'penyetuju' => 'admin',
                'aktif' => true,
            ],
            [
                'nama' => 'Beras',
                'nominal' => 1,
                'satuan' => 'kg',
                'periode' => '2mingguan',
                'penyetuju' => 'admin',
                'aktif' => true,
            ],
        ];

        foreach ($iurans as $item) {
            JenisIuran::updateOrCreate(['nama' => $item['nama']], $item);
        }
    }
}

