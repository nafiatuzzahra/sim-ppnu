<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'nama' => 'Kelas Alfiyah (Kajian Alfiyah & Ibnu \'Aqil)',
                'deskripsi' => "Program intensif pendalaman gramatika bahasa Arab tingkat tinggi mengkaji bait-bait nadhom Alfiyyah Ibnu Malik dan syarah Ibnu 'Aqil yang diampu langsung oleh Pengasuh Dr. Asep Sunarko, M.Pd.I.",
                'aktif' => true,
            ],
            [
                'nama' => 'Kelas Miah (Kajian Kitab Dasar & Menengah)',
                'deskripsi' => "Pembinaan kitab kuning berjenjang bagi santri meliputi fan Nahwu (Al-Jurumiyyah), Adab (Adabut Ta'lim), Tarikh (Khulasoh Nurul Yaqin), Hadits (Lubabul Hadits), Tasawuf (Ayyuhal Walad), serta Tahsin Tajwid Al-Qur'an.",
                'aktif' => true,
            ],
            [
                'nama' => 'Kajian Akbar Tafsir Jalalain & Fathul Mu\'in',
                'deskripsi' => "Majelis taklim sentral pengajian kitab Tafsir Jalalain dan Fiqih Fathul Mu'in yang diikuti oleh seluruh santri lintas jenjang di bawah bimbingan langsung Pengasuh Dr. Asep Sunarko, M.Pd.I.",
                'aktif' => true,
            ],
            [
                'nama' => 'Tirakat, Burdah, & NU Got Talent',
                'deskripsi' => "Pembiasaan riyadhah spiritual santri melalui tirakat mingguan, pembacaan Qosidah Burdah, serta pembinaan minat, bakat orasi, khitobah, dan seni kreasi santri melalui panggung 'NU Got Talent'.",
                'aktif' => true,
            ],
        ];

        foreach ($programs as $prog) {
            Program::updateOrCreate(['nama' => $prog['nama']], $prog);
        }
    }
}
