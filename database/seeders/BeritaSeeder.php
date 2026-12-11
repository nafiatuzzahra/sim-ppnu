<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $beritas = [
            [
                'judul' => 'Pembukaan Pendaftaran Santri Baru Tahun Ajaran 2026/2027',
                'slug' => 'pembukaan-pendaftaran-santri-baru-2026-2027',
                'ringkasan' => 'Pondok Pesantren Nadhrotul Ulum resmi membuka pendaftaran santri baru untuk jenjang santri putra dan putri.',
                'isi' => "Alhamdulillah, Pondok Pesantren Nadhrotul Ulum kembali membuka kesempatan tholabul 'ilmi bagi calon santri putra dan santri putri untuk tahun ajaran 2026/2027.\n\nBagi calon wali santri yang hendak mendaftarkan putra-putrinya, silakan membaca informasi pendaftaran atau langsung menghubungi kontak sekretariat kami melalui WhatsApp resmi pondok.",
                'tanggal' => now()->toDateString(),
            ],
            [
                'judul' => 'Khataman Kitab Ta\'limul Muta\'allim Menjelang Ramadhan',
                'slug' => 'khataman-kitab-talimul-mutaallim',
                'ringkasan' => 'Santri putra dan putri bersama-sama mengikuti pengajian khataman kitab adab penuntut ilmu.',
                'isi' => "Kegiatan khataman kitab Ta'limul Muta'allim dipimpin langsung oleh pengasuh pondok pesantren. Seluruh santri menyimak dengan khidmat dan menerima ijazah sanad kitab.",
                'tanggal' => now()->subDays(5)->toDateString(),
            ],
        ];

        foreach ($beritas as $b) {
            Berita::firstOrCreate(['slug' => $b['slug']], $b);
        }
    }
}

