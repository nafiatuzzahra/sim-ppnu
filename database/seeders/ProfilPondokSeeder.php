<?php

namespace Database\Seeders;

use App\Models\ProfilPondok;
use Illuminate\Database\Seeder;

class ProfilPondokSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'bagian' => 'sambutan',
                'judul' => 'Sambutan Pengasuh Pondok Pesantren',
                'isi' => "Assalamu’alaikum Warahmatullahi Wabarakatuh.\n\nAlhamdulillah wa syukrulillah, puji syukur kehadirat Allah SWT yang senantiasa melimpahkan taufiq, inayah, dan hidayah-Nya kepada kita semua. Sholawat serta salam semoga senantiasa tercurahkan kepada baginda Nabi Agung Muhammad SAW, beserta keluarga, sahabat, dan para pengikutnya hingga akhir zaman.\n\nPondok Pesantren Nadhrotul Ulum didirikan semata-mata karena \"nderek dawuh guru\" (menjalankan titah mulia dan amanah masyaikh guru tercinta) pada tanggal 19 Juli 2024. Pesantren ini hadir dan berfokus murni sebagai *pondok pesantren kitab*—sebuah kawah candradimuka tafaqquh fiddin yang secara istiqomah mengaji, mendalami, dan mengamalkan khazanah kitab-kitab turats salafiyah (kitab kuning).\n\nSesuai semboyan kami: \"Nderek Masyaikh Nyetak Sholihin Sholihat\" serta komitmen \"Belajar • Mengaji • Mengamalkan\", kami berikhtiar mendampingi para santri agar mendalam pemahaman agamanya, kokoh aqidah Ahlussunnah wal Jama'ah an-Nahdliyyah, luhur budi pekertinya, mandiri, dan berjiwa khidmah kepada umat.\n\nSemoga kehadiran website resmi ini dapat menjadi jembatan informasi, silaturrahim, dan syiar keberkahan ilmu bagi santri, wali santri, dan kaum muslimin sekalian.\n\nWassalamu’alaikum Warahmatullahi Wabarakatuh.",
            ],
            [
                'bagian' => 'sejarah',
                'judul' => 'Sejarah Berdirinya Pondok Pesantren',
                'isi' => "Pondok Pesantren Nadhrotul Ulum resmi berdiri pada tanggal 19 Juli 2024. Pendirian pesantren ini bermula dari komitmen ketulusan santri dalam \"nderek dawuh guru\"—yakni menjalankan amanah dan arahan langsung dari masyaikh guru mulia untuk mewujudkan wadah tholabul 'ilmi yang murni berfokus pada pengkajian kitab kuning (pondok pesantren kitab).\n\nSebagai pondok kitab, sistem kurikulum di Pondok Pesantren Nadhrotul Ulum disusun secara bertahap dan berjenjang, terdiri dari Kelas Miah (kajian dasar gramatika, adab, tarikh, dan hadits) hingga Kelas Alfiyah (kajian mendalam nadhom Alfiyah Ibnu Malik dan Syarah Ibnu 'Aqil). Di samping itu, seluruh santri lintas jenjang mengikuti majelis pengajian sentral Tafsir Jalalain dan Fathul Mu'in yang dibimbing langsung oleh Pengasuh, Dr. Asep Sunarko, M.Pd.I.\n\nDengan memadukan tradisi keilmuan salaf (sorogan, bandongan, mudzakarah), keteladanan riyadhah tirakat, pembacaan Qosidah Burdah, hingga penyaluran potensi santri melalui ajang mingguan 'NU Got Talent', Pondok Pesantren Nadhrotul Ulum terus berikhtiar istiqomah menjaga kemurnian sanad keilmuan para masyaikh dalam mencetak generasi santri yang sholih dan sholihat.",
            ],
            [
                'bagian' => 'visi',
                'judul' => 'Visi Pondok Pesantren',
                'isi' => "Terwujudnya generasi santri yang tafaqquh fiddin melalui pengkajian kitab kuning salafiyah, berakhlakul karimah, berjiwa khidmah, mandiri, serta istiqomah nderek tuntunan masyaikh salafus sholih.",
            ],
            [
                'bagian' => 'misi',
                'judul' => 'Misi Pondok Pesantren',
                'isi' => "1. Menyelenggarakan pendidikan pondok pesantren khusus kajian kitab kuning (turats salafiyah) yang berkesinambungan dan bersanad mu'tabar (Kelas Miah dan Kelas Alfiyah).\n2. Menanamkan adab tholabul 'ilmi, kecintaan kepada masyaikh guru, serta keistiqomahan dalam beribadah dan pembiasaan tirakat.\n3. Membimbing santri menguasai gramatika bahasa Arab (Nahwu Shorof) serta kajian Fiqih, Hadits, Akhlak, dan Tafsir secara mutqin.\n4. Membentuk karakter santri yang mandiri, berilmu amaliah, dan siap berkhidmah untuk agama, umat, dan bangsa.",
            ],
            [
                'bagian' => 'arti_nama',
                'judul' => 'Arti dan Makna Nama Nadhrotul Ulum',
                'isi' => "Nama \"Nadhrotul Ulum\" (نَضْرَةُ العُلُوم) berakar dari dua kata bermakna agung:\n\n1. Nadhrah (نَضْرَة): Mengandung makna kesegaran, keindahan, keceriaan, dan cahaya keberkahan, sebagaimana doa Rasulullah SAW:\n\"Nadh-dharallaahu imra-an sami'a maqoolatii fawa'aaha...\" (Semoga Allah memberikan cahaya kesegaran bagi orang yang mendengar sabdaku lalu memahaminya dan menyampaikannya).\n\n2. Al-'Ulum (العُلُوم): Jamak dari kata 'Ilm', mencerminkan khazanah ilmu-ilmu keislaman yang luas dan bersumber dari wahyu Ilahi, mencakup Fiqih, Nahwu Shorof, Hadits, Tafsir, Aqidah, dan Tasawuf.\n\nFilosofi ini menaruh harapan luhur agar setiap santri yang menuntut ilmu di pesantren ini dianugerahi cahaya pandangan ilmu yang jernih, memancarkan kesejukan akhlak di tengah umat, serta senantiasa meraih keberkahan para masyaikh.",
            ],
            [
                'bagian' => 'fasilitas_kegiatan',
                'judul' => 'Fasilitas Pesantren',
                'isi' => "Fasilitas Pesantren:\n• Masjid Jami' Pesantren sebagai pusat sholat berjamaah 5 waktu, pembacaan Qosidah Burdah, dan pengajian wetonan.\n• Asrama Santri Putra dan Asrama Santri Putri terpisah dengan pendampingan pembina.\n• Majelis Ta'lim dan Ruang Pengajian Kitab Kuning (Kelas Miah & Kelas Alfiyah).\n• Dapur Santri Mandiri untuk melatih khidmah dan piket masak harian.\n• Perpustakaan Maktabah Kitab Kuning dan Ruang Mudzakarah.\n• Lapangan Olahraga Santri dan Pos Kesehatan Pesantren.",
            ],
            [
                'bagian' => 'info_pendaftaran',
                'judul' => 'Informasi Pendaftaran Santri Baru',
                'isi' => "Penerimaan Santri Baru (PSB) Pondok Pesantren Nadhrotul Ulum dibuka untuk calon santri putra dan santri putri yang ingin mendalami ilmu agama di pondok khusus kajian kitab kuning.\n\nAlur Pendaftaran:\n1. Konfirmasi dan pendaftaran awal melalui nomor WhatsApp resmi panitia PSB.\n2. Sowan Pengasuh (Dr. Asep Sunarko, M.Pd.I.) bersama orang tua / wali santri di dalem pesantren untuk tabarrukan dan penyerahan santri.\n3. Mengisi formulir pendaftaran serta menandatangani lembar kesanggupan mematuhi tata tertib pesantren.\n4. Ujian pemetaan awal (kemampuan membaca kitab / pegon & tajwid) guna penempatan Kelas Miah atau Kelas Alfiyah.\n5. Penempatan kamar asrama putra/putri dan mulai mengikuti pengajian kitab.\n\nSyarat Administrasi:\n• Menyerahkan fotokopi Kartu Keluarga (KK) & Akta Kelahiran (2 lembar).\n• Menyerahkan pas foto bersarung/berbusana muslim rapi ukuran 3x4 (3 lembar).\n• Surat keterangan pindah / ijazah jenjang sebelumnya (jika ada).\n• Membawa perlengkapan ibadah, kitab kuning (sesuai kelas), dan pakaian sesuai standar adab pesantren.",
            ],
            [
                'bagian' => 'kontak',
                'judul' => 'Kontak dan Alamat Pesantren',
                'isi' => "Pondok Pesantren Nadhrotul Ulum\nAlamat: [ISI: Alamat Lengkap Pesantren, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, Provinsi]\nLayanan Sowan & Sekretariat: Setiap hari pukul 08.00 - 17.00 WIB (Kecuali waktu sholat fardhu berjamaah).\nHotline Informasi & Konfirmasi Pendaftaran: WhatsApp +6281234567890",
            ],
        ];

        foreach ($data as $item) {
            ProfilPondok::updateOrCreate(['bagian' => $item['bagian']], $item);
        }
    }
}
