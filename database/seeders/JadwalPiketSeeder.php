<?php

namespace Database\Seeders;

use App\Models\JadwalPiket;
use App\Models\Santri;
use Illuminate\Database\Seeder;

class JadwalPiketSeeder extends Seeder
{
    public function run(): void
    {
        $santriPutra = Santri::where('jenis_kelamin', 'L')->first();
        $santriPutri = Santri::where('jenis_kelamin', 'P')->first();

        if ($santriPutra) {
            // Jadwal hari ini
            JadwalPiket::updateOrCreate(
                [
                    'santri_id' => $santriPutra->id,
                    'tanggal' => now()->toDateString(),
                ],
                [
                    'keterangan' => 'Piket Masak Pagi & Menanak Nasi Santri Putra',
                ]
            );

            // Jadwal lusa
            JadwalPiket::updateOrCreate(
                [
                    'santri_id' => $santriPutra->id,
                    'tanggal' => now()->addDays(2)->toDateString(),
                ],
                [
                    'keterangan' => 'Piket Masak Sore Santri Putra',
                ]
            );
        }

        if ($santriPutri) {
            // Jadwal hari ini
            JadwalPiket::updateOrCreate(
                [
                    'santri_id' => $santriPutri->id,
                    'tanggal' => now()->toDateString(),
                ],
                [
                    'keterangan' => 'Piket Masak Pagi Dapur Santri Putri',
                ]
            );

            // Jadwal besok
            JadwalPiket::updateOrCreate(
                [
                    'santri_id' => $santriPutri->id,
                    'tanggal' => now()->addDay()->toDateString(),
                ],
                [
                    'keterangan' => 'Piket Dapur Sore Santri Putri',
                ]
            );
        }
    }
}

