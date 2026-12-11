<?php

namespace Database\Seeders;

use App\Models\JenisIuran;
use App\Models\Pembayaran;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $santriPutra = Santri::where('jenis_kelamin', 'L')->first();
        $santriPutri = Santri::where('jenis_kelamin', 'P')->first();

        $spp = JenisIuran::where('nama', 'LIKE', '%SPP%')->first();
        $sampah = JenisIuran::where('nama', 'LIKE', '%Sampah%')->first();
        $masak = JenisIuran::where('nama', 'LIKE', '%Masak%')->first();
        $beras = JenisIuran::where('nama', 'LIKE', '%Beras%')->first();

        $bendahara = User::where('role', 'bendahara')->first();
        $admin = User::where('role', 'admin')->first();

        if ($santriPutra && $spp && $bendahara) {
            // 1. SPP Disetujui (Bulan ini)
            Pembayaran::updateOrCreate(
                [
                    'santri_id' => $santriPutra->id,
                    'jenis_iuran_id' => $spp->id,
                    'periode_mulai' => now()->startOfMonth()->toDateString(),
                ],
                [
                    'periode_selesai' => now()->endOfMonth()->toDateString(),
                    'jumlah' => 50000,
                    'status' => 'disetujui',
                    'diverifikasi_oleh' => $bendahara->id,
                    'diverifikasi_pada' => now()->subDay(),
                    'catatan' => 'Lunas ditransfer dan bukti WA terverifikasi',
                    'tipe_pembayaran' => 'online',
                ]
            );

            // 2. Masak Menunggu (Rentang 7 hari)
            if ($masak) {
                Pembayaran::updateOrCreate(
                    [
                        'santri_id' => $santriPutra->id,
                        'jenis_iuran_id' => $masak->id,
                        'periode_mulai' => now()->toDateString(),
                    ],
                    [
                        'periode_selesai' => now()->addDays(6)->toDateString(),
                        'jumlah' => 7 * 5000, // Rp35.000
                        'status' => 'menunggu',
                        'catatan' => 'Pengajuan uang masak 7 hari',
                        'tipe_pembayaran' => 'online',
                    ]
                );
            }
        }

        if ($santriPutri && $beras && $admin) {
            // Beras disetujui (2 mingguan)
            Pembayaran::updateOrCreate(
                [
                    'santri_id' => $santriPutri->id,
                    'jenis_iuran_id' => $beras->id,
                    'periode_mulai' => now()->startOfWeek()->toDateString(),
                ],
                [
                    'periode_selesai' => now()->startOfWeek()->addDays(13)->toDateString(),
                    'jumlah' => 1, // 1 kg
                    'status' => 'disetujui',
                    'diverifikasi_oleh' => $admin->id,
                    'diverifikasi_pada' => now()->subHours(2),
                    'catatan' => 'Beras 1 kg diserahkan ke dapur putri',
                    'tipe_pembayaran' => 'tunai',
                ]
            );
        }
    }
}

