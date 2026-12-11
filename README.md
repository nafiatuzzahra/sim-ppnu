# Sistem Informasi Pondok Pesantren Nadhrotul Ulum (PPNU)

Sistem Informasi Web Terpadu untuk **Pondok Pesantren Nadhrotul Ulum**, melayani profil publik pesantren, manajemen data santri putra & putri, kurikulum & program pondok, dewan asatidz, publikasi warta, jadwal pengajian kitab, jadwal piket masak dapur, serta alur pembayaran iuran terintegrasi konfirmasi WhatsApp dan ekspor laporan keuangan (Excel & PDF).

Aplikasi dibangun menggunakan **Laravel 13**, **Tailwind CSS via Vite**, **Blade**, dan **MySQL**.

---

## 📌 DAFTAR ISI
1. [Panduan: Cara Mengubah Tulisan / Konten untuk Tamu (Pengunjung)](#-panduan-cara-mengubah-tulisan--konten-untuk-tamu-pengunjung)
2. [Cara Mengubah Identitas, Kontak WA, & Tautan Google Drive](#-cara-mengubah-identitas-kontak-wa--tautan-google-drive)
3. [Cara Mengganti Logo Pondok](#-cara-mengganti-logo-pondok)
4. [Cara Mengganti Badge Beranda, Foto Pengasuh, Foto Asatidz, & Galeri Kegiatan](#-cara-mengganti-badge-beranda-foto-pengasuh-foto-asatidz--galeri-kegiatan)
5. [Akun Login Contoh (Bawaan Seeder)](#-akun-login-contoh-bawaan-seeder)
6. [Hak Akses & Alur Kerja Setiap Peran](#-hak-akses--alur-kerja-setiap-peran)
7. [Langkah Menjalankan Aplikasi di Komputer Lokal](#-langkah-menjalankan-aplikasi-di-komputer-lokal)
8. [Struktur Folder & Berkas Penting](#-struktur-folder--berkas-penting)
9. [Pengujian Otomatis (Testing)](#-pengujian-otomatis-testing)

---

## 📖 PANDUAN: Cara Mengubah Tulisan / Konten untuk Tamu (Pengunjung)

Semua halaman depan (`/`) yang dilihat oleh pengunjung/tamu dirancang dinamis dan mudah diperbarui tanpa harus merusak tata letak desain. Ada **2 cara** untuk mengubah tulisan tamu:

### CARA 1: Melalui Dashboard Web Admin (Tanpa Perlu Koding / Sangat Direkomendasikan) 🌟

Cara termudah dan paling aman adalah masuk ke panel admin:

1. Buka peramban (browser) dan tuju alamat: `http://localhost:8000/login`
2. Masuk menggunakan akun **Administrator**:
   - **Email**: `admin@nadhrotululum.ponpes.id`
   - **Password**: `password`
3. Pada bilah navigasi atas, klik menu **Profil Pondok** (atau akses langsung: `http://localhost:8000/admin/profil`).
4. Anda akan melihat kartu-kartu bagian profil website. Klik tombol **"Sunting Bagian →"** pada teks yang ingin diubah:

| Nama Bagian | Lokasi Tampilan di Halaman Tamu | Yang Dapat Diubah |
|---|---|---|
| **sambutan** | Seksi *"Sambutan Pengasuh Pondok"* | Kata sambutan resmi pengasuh kepada wali santri dan masyarakat. |
| **sejarah** | Seksi *"Profil & Sejarah"* (Tab Sejarah) | Sejarah pendirian, tokoh muassis/perintis, dan perkembangan pesantren. |
| **visi** | Seksi *"Visi dan Misi"* | Rumusan visi masa depan pesantren. |
| **misi** | Seksi *"Visi dan Misi"* | Poin-poin langkah misi dakwah dan pendidikan santri. |
| **arti_nama** | Seksi *"Arti Nama Nadhrotul Ulum"* | Filosofi dan makna mendalam nama pesantren. |
| **fasilitas_kegiatan** | Seksi *"Fasilitas & Jadwal Santri"* | Daftar gedung, sarana ibadah/asrama, dan rutinitas harian santri. |
| **info_pendaftaran** | Halaman khusus `/pendaftaran` & tombol daftar | Syarat santri baru, alur sowan, berkas yang wajib dibawa, narahubung. |
| **kontak** | Seksi *"Kontak & Lokasi"* paling bawah | Jam operasional sowan wali santri dan nomor sekretariat. |

5. Ubah teks sesuai kebutuhan, lalu klik **"Simpan Perubahan"**. Teks di halaman depan pengunjung langsung berganti seketika!

---

#### Mengubah Program, Dewan Asatidz, dan Berita untuk Tamu:
Selain 8 bagian profil di atas, data lain di halaman tamu dikelola dari menu admin masing-masing:
- **Program Pesantren**: Menu **Program** (`/admin/programs`) → Tambah, edit nama/deskripsi, atau aktifkan/nonaktifkan program.
- **Dewan Asatidz**: Menu **Asatidz** (`/admin/asatidz`) → Tambah ustadz/ustadzah, bidang keilmuan, dan kontak.
- **Warta & Berita**: Menu **Berita** (`/admin/beritas`) → Tulis artikel berita baru, edit ringkasan, isi, dan tanggal publikasi.

---

### CARA 2: Melalui File Template Kode Blade Langsung

Jika Anda ingin mengubah susunan layout, menambahkan tombol khusus, atau mengganti teks statis langsung pada kode sumber, berkas-berkasnya tersimpan rapi di folder `resources/views/public/partials/`:

```text
resources/views/public/
├── index.blade.php                       <- Berkas utama yang menyatukan seluruh seksi halaman tamu
├── pendaftaran.blade.php                 <- Halaman mandiri Informasi Pendaftaran Santri Baru (/pendaftaran)
├── berita/
│   ├── index.blade.php                   <- Daftar seluruh berita pesantren (/berita)
│   └── detail.blade.php                  <- Halaman baca detail artikel berita (/berita/{slug})
└── partials/                             <- Komponen potongan tampilan halaman tamu:
    ├── navbar.blade.php                  <- Menu navigasi atas tamu (logo, link anchor, tombol login)
    ├── hero.blade.php                    <- Bagian paling atas (Nama pondok, slogan, tombol WhatsApp)
    ├── sambutan.blade.php                <- Tampilan kutipan kata sambutan pengasuh
    ├── profil.blade.php                  <- Tampilan Sejarah, Visi, Misi, dan Arti Nama
    ├── asatidz.blade.php                 <- Daftar kartu dewan asatidz
    ├── program.blade.php                 <- Daftar kartu program pendidikan pesantren
    ├── fasilitas-kegiatan.blade.php      <- Seksi fasilitas dan jadwal kegiatan santri
    ├── galeri.blade.php                  <- Seksi dokumentasi foto & tautan Google Drive kegiatan
    ├── kontak-peta.blade.php             <- Alamat, nomor WhatsApp, dan embed Google Maps
    └── footer.blade.php                  <- Catatan kaki paling bawah website
```

---

## ⚙️ Cara Mengubah Identitas, Kontak WA, & Tautan Google Drive

Pengaturan global seperti ejaan nama pondok, nomor WhatsApp penyetuju, alamat, dan Google Drive disimpan di file **`config/pondok.php`** dan dapat diubah secara praktis lewat file **`.env`** di folder utama aplikasi:

Buka file `.env`, lalu cari/tambahkan baris variabel berikut:

```dotenv
# Identitas Resmi Pesantren
PONDOK_NAMA="Nadhrotul Ulum"
PONDOK_NAMA_LENGKAP="Pondok Pesantren Nadhrotul Ulum"
PONDOK_TAGLINE="Nderek Masyaikh Nyetak Sholihin Sholihat"
PONDOK_PENGASUH="Kyai Dr. Asep Sunarko, M.Pd.I"
PONDOK_TANGGAL_BERDIRI="19 Juli 2024"

# Kontak & Alamat
PONDOK_ALAMAT="Jl. Pesantren No. xx, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, Provinsi"
PONDOK_EMAIL="info@nadhrotululum.ponpes.id"

# Nomor WhatsApp Resmi (Gunakan kode negara tanpa tanda +, contoh: 6281234567890)
PONDOK_WA_UTAMA="628xxxxxxxxxx"      # Nomor WA umum / tombol chat di beranda
PONDOK_WA_ADMIN="628xxxxxxxxxx"      # Penyetuju iuran Masak & Beras
PONDOK_WA_BENDAHARA="628xxxxxxxxxx"  # Penyetuju iuran SPP & Sampah

# Galeri & Dokumentasi Kegiatan
PONDOK_GDRIVE_DOKUMENTASI="https://drive.google.com/drive/folders/ID_FOLDER_GOOGLE_DRIVE_ANDA"

# Peta Google Maps
PONDOK_MAPS_EMBED_URL="https://www.google.com/maps/embed?pb=..."
PONDOK_MAPS_LINK="https://maps.google.com/?q=Koordinat_Atau_Nama_Pondok"
```

> **Catatan:** Setelah mengedit file `.env`, disarankan menjalankan perintah `php artisan config:clear` agar konfigurasi baru langsung terbaca.

---

## 🖼️ Cara Mengganti Logo Pondok

1. Siapkan file gambar logo pesantren Anda (disarankan format **PNG** dengan latar belakang transparan atau putih bersih).
2. Beri nama file gambar tersebut: **`logo.png`**.
3. Simpan dan gantikan file yang ada di:
   ```text
   public/images/logo.png
   ```
4. Logo ini otomatis tampil serentak di:
   - Bilah navigasi atas (Navbar Tamu & Dashboard)
   - Bagian Hero depan
   - Footer website
   - Pratinjau Dokumen Cetak / Laporan Keuangan PDF
   - Favicon browser (tab peramban)

---

## 📸 Cara Mengganti Badge Beranda, Foto Pengasuh, Foto Asatidz, & Galeri Kegiatan

### 1. Mengganti Teks `Santri Putra & Santri Putri • Khusus Pondok Kitab Salafiyah`
Teks lencana (*badge*) di bagian paling atas halaman utama berada di file **`resources/views/public/partials/hero.blade.php`** pada **baris 16–19**:

```blade
<div class="inline-flex items-center px-4 py-1.5 rounded-full bg-emerald-800/80 border border-emerald-700 text-amber-300 text-xs sm:text-sm font-bold tracking-wide shadow-inner">
    <span class="w-2 h-2 rounded-full bg-amber-400 mr-2 animate-pulse"></span>
    Santri Putra & Santri Putri • Khusus Pondok Kitab Salafiyah
</div>
```

- Ubah langsung teks pada baris 18 tersebut, lalu simpan.
- Jika perubahan belum tampil di browser, jalankan `php artisan view:clear`.

---

### 2. Mengganti Foto Pengasuh
Foto pengasuh digunakan di dua tempat sekaligus: seksi **Sambutan Pengasuh** (`resources/views/public/partials/sambutan.blade.php`) dan kartu pengasuh di **Pengasuh dan Dewan Asatidz** (`resources/views/public/partials/asatidz.blade.php`). Keduanya membaca file yang sama:

```text
public/images/pengasuh.jpg
```

**Langkah mengganti:**
1. Siapkan foto baru (disarankan rasio kotak `1:1` dan format `.jpg`).
2. Simpan / timpa file `public/images/pengasuh.jpg` dengan nama file yang persis sama.
3. Tekan **`Ctrl + F5`** di browser agar cache gambar diperbarui.

---

### 3. Mengganti / Menambahkan Foto Dewan Asatidz
Template `resources/views/public/partials/asatidz.blade.php` sekarang **otomatis mendeteksi foto** di folder `public/images/asatidz/` (mendukung format `.jpg`, `.jpeg`, `.png`, atau `.webp`). Anda cukup menaruh foto sesuai nama panggilannya tanpa perlu mengedit kode lagi:

| Nama Asatidz | Lokasi & Nama File Foto (pilih salah satu ekstensi `.jpg` / `.jpeg` / `.png` / `.webp`) |
|---|---|
| Kyai Dr. Asep Sunarko, M.Pd.I | `public/images/pengasuh.jpg` |
| Nyai Sofhaturrohmah, S.Pd | `public/images/asatidz/sofhaturrohmah.jpg` *(atau `nyai.jpg`)* |
| Rendi Setiyawan | `public/images/asatidz/rendi.jpeg` |
| Umar Said Assegaf | `public/images/asatidz/umar.jpg` |
| Siti Nurul Anjani Safitri | `public/images/asatidz/anjani.jpg` |
| Nadia Nurul Aini | `public/images/asatidz/nadia.jpeg` |
| Latifah Munawaroh | `public/images/asatidz/latifah.jpeg` |
| Dwi Ayu Siti Masitoh | `public/images/asatidz/ayu.jpeg` |

- Jika suatu foto belum ada di folder tersebut, sistem otomatis menampilkan 2 huruf inisial nama.
- Jika ingin mengganti foto yang sudah ada, cukup timpa file di folder `public/images/asatidz/` dengan nama file yang sama lalu tekan **`Ctrl + F5`** di browser.
- Jika suatu saat menambah asatidz baru di **Dashboard Admin (`/admin/asatidz`)**, Anda tinggal menambahkan nama panggilan & path fotonya ke array `$avatarAliases` di `resources/views/public/partials/asatidz.blade.php`.

*(Untuk mengganti **nama, daftar kitab ajaran, atau kontak** Dewan Asatidz tanpa menyentuh kode, cukup masuk ke **Dashboard Admin → Menu Asatidz** (`/admin/asatidz`).)*

---

### 4. Mengganti Potret Kegiatan Santri Beserta Keterangannya
Daftar kartu galeri kegiatan beserta teks keterangannya berada di **`resources/views/public/partials/galeri.blade.php`**.

- **Folder penyimpanan foto galeri & poster jadwal:**
  ```text
  public/images/galeri/
  ├── bersama-pengasuh.jpg
  ├── ziarah-annur2.jpg
  ├── santri-asrama.jpg
  └── pertemuan-santri.jpg

  public/images/jadwal/
  ├── jadwal-alfiyah.jpg
  └── jadwal-miah.jpg
  ```

- **Jika hanya mengganti foto (keterangan tetap):** simpan foto baru ke `public/images/galeri/` dengan menimpa nama file yang sama, lalu tekan `Ctrl + F5` di browser.
- **Jika mengganti foto sekaligus judul & keterangan di tiap kartu:** buka `resources/views/public/partials/galeri.blade.php`, cari blok kartu yang ingin diubah (mulai baris 40 ke bawah), dan perbarui **5 bagian** berikut agar foto thumbnail, pop-up perbesaran (*lightbox*), dan keterangannya sinkron:
  1. `modalImg = '{{ asset('images/galeri/nama-file-baru.jpg') }}'` → foto saat diklik/diperbesar.
  2. `modalTitle = '...'` dan `modalDesc = '...'` → judul dan penjelasan lengkap di jendela pop-up.
  3. `<img src="{{ asset('images/galeri/nama-file-baru.jpg') }}" alt="...">` → gambar thumbnail di halaman utama.
  4. Lencana di pojok foto, baris `Kategori: ...`, dan nama lokasi.
  5. Judul kartu (`<h3>`), paragraf ringkas (`<p>`), dan label footer di bagian bawah kartu.

- **Mengubah link Google Drive Arsip Foto:** ubah variabel `PONDOK_GDRIVE_DOKUMENTASI` di file `.env` (atau `config/pondok.php`), lalu jalankan `php artisan config:clear`.

---

## 🔑 Akun Login Contoh (Bawaan Seeder)

Semua akun di bawah menggunakan kata sandi (password) default: **`password`**

| Peran (Role) | Alamat Email | Kata Sandi | Halaman Utama | Wewenang & Hak Akses |
|---|---|---|---|---|
| **Administrator** | `admin@nadhrotululum.ponpes.id` | `password` | `/admin/dashboard` | **Pengelola Penuh:** Kelola santri, asatidz, berita, program, profil pondok, jadwal piket; verifikasi iuran masak & beras; catat tunai; kelola akun pengguna; ekspor laporan. |
| **Pengasuh** | `pengasuh@nadhrotululum.ponpes.id` | `password` | `/pengasuh/dashboard` | **Hanya Memantau (Read-Only):** Memantau teks profil website, memantau kurikulum program, dan melihat/ekspor rekapitulasi pembayaran santri. |
| **Bendahara** | `bendahara@nadhrotululum.ponpes.id` | `password` | `/bendahara/dashboard` | **Keuangan Syahriyah:** Verifikasi pembayaran iuran SPP dan sampah; catat bayar tunai; pantau rekap dan daftar tunggakan bulanan. |
| **Santri Putra** | `ahmad@santri.ponpes.id` | `password` | `/santri/dashboard` | Pengajuan iuran, kirim bukti bayar otomatis via WhatsApp, pantau status pembayaran, melihat jadwal piket masak, dan melihat jadwal ngaji harian. |
| **Santri Putri** | `fatimah@santri.ponpes.id` | `password` | `/santri/dashboard` | Fitur serupa santri putra (khusus santri putri). |

---

## 🛡️ Hak Akses & Alur Kerja Setiap Peran

### 1. Perlindungan Akses & Keamanan
- Registrasi mandiri oleh pengunjung dinonaktifkan (`/register` otomatis dialihkan ke login). Akun pengguna hanya dapat dibuat oleh **Admin**.
- Pengamanan berbasis middleware peran `EnsureUserHasRole`. Jika santri mencoba mengakses area admin atau bendahara, sistem langsung menolak dengan status **`403 Forbidden`**.
- Pengasuh dibatasi sebagai pemantau (*read-only*), sedangkan fungsi penambahan/pengubahan data master dipegang oleh Admin.

### 2. Alur Pengajuan & Verifikasi Pembayaran Iuran
```
[Santri Mengajukan Iuran di Dashboard]
                  │
                  ▼
[Sistem Menghitung Nominal Otomatis (misal: Uang Masak = hari x nominal)]
                  │
                  ▼
[Status Awal: 'menunggu']
                  │
                  ▼
[Tombol Otomatis: "Kirim Bukti via WhatsApp" -> membuka wa.me pengurus dengan pesan terformat]
                  │
        ┌─────────┴─────────┐
        ▼                   ▼
 [Iuran SPP & Sampah]   [Iuran Masak & Beras]
        │                   │
        ▼                   ▼
 [Verifikasi Bendahara]  [Verifikasi Admin]
        │                   │
        └─────────┬─────────┘
                  │
         (Setujui / Tolak Alasan)
                  │
                  ▼
  [Status: 'disetujui' (Lunas) / 'ditolak' (Bisa diajukan ulang)]
                  │
                  ▼
[Masuk Rekapitulasi Pembayaran -> Dapat di-Export ke Excel (.csv) & Cetak PDF]
```

### 3. Fitur Ekspor Rekap Pembayaran & Daftar Tunggakan
- **Export Excel (`.csv`)**: Menggunakan format UTF-8 BOM sehingga langsung terbaca rapi dengan kolom No, NIS, Nama Santri, Jenis Kelamin, Kamar, Iuran, Periode, Nominal, Satuan, dan Verifikator di Microsoft Excel.
- **Cetak / Simpan PDF**: Menampilkan layout laporan formal landscape A4 lengkap dengan Kop Resmi Pesantren, ringkasan total uang tunai (Rp) & beras (kg), serta kolom tanda tangan pengesahan pimpinan.
- **Daftar Tunggakan**: Menampilkan daftar santri aktif yang belum melunasi iuran wajib pada bulan berjalan.

### 4. Jadwal Pengajian Kitab & Piket Masak di Dashboard Santri
- **Jadwal Ngaji Resmi (Kelas Alfiyah & Kelas Miah)**: Menampilkan tab kurikulum pengajian kitab kuning (Alfiyah, Ibnu Aqil, Adabut Ta'lim, Jurumiyah, Khulasoh, Lubabul Hadits, Fathul Mu'in, Ayuhal Walad, Al-Qur'an + Tajwid, Burdah, Tirakat, NU Got Talent) serta kajian akbar sentral **Tafsir Jalalain & Fathul Mu'in** bersama Pengasuh, lengkap dengan pratinjau/unduh poster jadwal resmi.
- **Jadwal Piket Masak**: Diurutkan berdasarkan tanggal dengan penanda badge berkedip **"HARI INI!"** jika santri sedang bertugas memasak di dapur pondok.

---

## 💻 Langkah Menjalankan Aplikasi di Komputer Lokal

### Prasyarat Perangkat Lunak:
- **PHP** versi 8.2 atau 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `gd`, `openssl`, `curl`)
- **Composer** (versi 2.x)
- **Node.js** (versi 18.x atau lebih baru) & **NPM**
- **MySQL / MariaDB** (misalnya melalui XAMPP atau MySQL Service port 3306)

### Langkah Pemasangan:

1. **Buka Terminal / PowerShell** di dalam folder proyek:
   ```powershell
   cd c:\Users\iflah\ppnu
   ```

2. **Pasang Dependensi PHP (Composer)**:
   ```powershell
   composer install
   ```

3. **Pasang Dependensi Frontend (NPM)**:
   ```powershell
   npm install
   ```

4. **Konfigurasi Lingkungan (`.env`)**:
   Salin file contoh konfigurasi jika belum ada:
   ```powershell
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan pengaturan koneksi database di `.env` sesuai dengan MySQL lokal Anda:
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ppnu_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan Migrasi Tabel & Seeder Database**:
   ```powershell
   php artisan migrate:fresh --seed
   ```

6. **Kompilasi Aset Frontend (Tailwind CSS via Vite)**:
   ```powershell
   # Untuk produksi (siap pakai):
   npm run build

   # Atau untuk mode pengembang (real-time hot-reload):
   npm run dev
   ```

7. **Jalankan Web Server Lokal**:
   ```powershell
   php artisan serve
   ```

8. **Buka di Browser**:
   Kunjungi URL: **`http://127.0.0.1:8000`**

---

## 📁 Struktur Folder & Berkas Penting

```text
ppnu/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                  # UserController, SantriController, AsatidzController,
│   │   │   │                           # BeritaController, ProfilPondokController, JadwalPiketController, JenisIuranController
│   │   │   ├── Pengasuh/              # ProfilPondokController (read-only)
│   │   │   ├── Santri/                 # PembayaranSantriController, SantriPiketController
│   │   │   ├── DashboardController.php # Pengatur alur dashboard 4 peran
│   │   │   ├── PublicController.php    # Halaman tamu (beranda, berita, pendaftaran)
│   │   │   ├── RekapPembayaranController.php # Rekapitulasi & Ekspor Excel/PDF
│   │   │   └── VerifikasiPembayaranController.php
│   │   ├── Middleware/
│   │   │   └── EnsureUserHasRole.php   # Pemeriksaan peran pengguna (role:admin,pengasuh,bendahara,santri)
│   │   └── Requests/                   # Validasi FormRequest terisolasi
│   └── Models/                         # User, Santri, Asatidz, Berita, Program, ProfilPondok, JadwalPiket, JenisIuran, Pembayaran
├── config/
│   └── pondok.php                      # Variabel pusat nama pondok, kontak WA, maps, gdrive galeri, warna tema
├── database/
│   ├── migrations/                     # 11 berkas skema migrasi tabel MySQL
│   └── seeders/                        # Data awal akun per peran, profil placeholder, jenis iuran
├── public/
│   └── images/
│       ├── logo.png                    # File logo resmi pondok pesantren (latar belakang putih)
│       ├── pengasuh.jpg                # Foto profil pengasuh pondok
│       ├── galeri/                     # Foto dokumentasi potret kegiatan santri
│       └── jadwal/                     # Poster jadwal resmi Kelas Alfiyah & Kelas Miah
├── resources/
│   ├── css/app.css                     # Konfigurasi Tailwind CSS
│   └── views/
│       ├── public/                     # Seluruh template halaman depan untuk tamu
│       ├── admin/                      # Template pengelolaan administrator
│       ├── pengasuh/                   # Template pemantauan pengasuh
│       ├── santri/                     # Template santri (pengajuan bayar, riwayat, piket)
│       ├── pembayaran/                 # Template rekap pembayaran & cetak dokumen PDF
│       └── layouts/                    # Layout navigation & app wrapper
└── tests/
    └── Feature/                        # 47 Unit & Feature automated tests
```

---

## 🧪 Pengujian Otomatis (Testing)

Aplikasi telah dilengkapi pengujian otomatis *feature testing* dengan cakupan menyeluruh:
- Pembatasan hak akses setiap peran (admin, pengasuh, bendahara, santri)
- Larangan registrasi publik mandiri
- Alur pengajuan iuran santri dan perhitungan otomatis hari x nominal
- Isolasi wewenang verifikasi (bendahara dilarang menyetujui masak/beras; admin dilarang menyetujui SPP/sampah)
- Fungsi unduh ekspor Excel (.csv) dan render laporan PDF
- Validasi rendering galeri tamu dan jadwal ngaji santri

Untuk menjalankan seluruh tes:
```powershell
php artisan test
```
*Hasil status pengujian: **47 passed (100% Lulus)**.*

---

## 📞 Bantuan & Pemeliharaan
Jika memerlukan penyesuaian fungsional lebih lanjut, silakan merujuk pada dokumentasi resmi [Laravel Documentation](https://laravel.com/docs).
Semoga sistem informasi ini membawa keberkahan dan kemudahan bagi segenap santri, pengurus, dan Masyaikh Pondok Pesantren Nadhrotul Ulum.
