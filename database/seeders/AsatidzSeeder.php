<?php

namespace Database\Seeders;

use App\Models\Asatidz;
use Illuminate\Database\Seeder;

class AsatidzSeeder extends Seeder
{
    public function run(): void
    {
        $asatidz = [
            [
                'nama' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
                'bidang' => 'Pengasuh • Mengajar kitab: Tafsir Jalalain, Alfiyah Ibnu Malik, Fathul Mu\'in, Bidayatul Hidayah',
                'kontak' => 'Pengasuh Pondok Pesantren',
            ],
            [
                'nama' => 'Nyai Sofhaturrohmah, S.Pd',
                'bidang' => 'Pengasuh • Mengajar kitab: Ayyuhal Walad, Tahsinul Qur\'an',
                'kontak' => 'Ibu Nyai Pondok Pesantren',
            ],
            [
                'nama' => 'Rendi Setiyawan',
                'bidang' => 'Mengajar kitab: Jurumiah, Mutammimah Al-Jurumiah, Arba\'in An-Nawawi, Maqoshidus Shoum',
                'kontak' => 'Dewan Asatidz',
            ],
            [
                'nama' => 'Umar Said Assegaf',
                'bidang' => 'Mengajar kitab: Ta\'limul Muta\'alim, Washiyatul Musthofa',
                'kontak' => 'Dewan Asatidz',
            ],
            [
                'nama' => 'Siti Nurul Anjani Safitri',
                'bidang' => 'Mengajar kitab: Khulasoh Nurul Yaqin',
                'kontak' => 'Dewan Asatidzah',
            ],
            [
                'nama' => 'Nadia Nurul Aini',
                'bidang' => 'Mengajar kitab: Lubabul Hadits',
                'kontak' => 'Dewan Asatidzah',
            ],
            [
                'nama' => 'Latifah Munawaroh',
                'bidang' => 'Mengajar kitab: Ayyuhal Walad',
                'kontak' => 'Dewan Asatidzah',
            ],
            [
                'nama' => 'Dwi Ayu Siti Masitoh',
                'bidang' => 'Mengajar kitab: Tahsinul Qur\'an',
                'kontak' => 'Dewan Asatidzah',
            ],
        ];

        foreach ($asatidz as $guru) {
            Asatidz::updateOrCreate(['nama' => $guru['nama']], $guru);
        }
    }
}
