<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas & Ejaan Nama Pondok Pesantren
    |--------------------------------------------------------------------------
    | Disimpan di satu variabel config agar mudah diganti jika diperlukan.
    */
    'nama' => env('PONDOK_NAMA', 'Nadhrotul Ulum'),
    'nama_lengkap' => env('PONDOK_NAMA_LENGKAP', 'Pondok Pesantren Nadhrotul Ulum'),
    'tagline' => env('PONDOK_TAGLINE', 'Nderek Masyaikh Nyetak Sholihin Sholihat'),
    'pengasuh_nama' => env('PONDOK_PENGASUH', 'Kyai Dr. Asep Sunarko, M.Pd.I'),
    'tanggal_berdiri' => env('PONDOK_TANGGAL_BERDIRI', '19 Juli 2024'),
    'fokus' => 'Khusus Pengkajian Kitab Kuning Salaf (Pondok Kitab)',
    'semboyan_ngaji' => 'BELAJAR • MENGAJI • MENGAMALKAN',

    /*
    |--------------------------------------------------------------------------
    | Kontak & Media Pondok
    |--------------------------------------------------------------------------
    | Nomor WhatsApp disarankan diawali kode negara tanpa tanda plus (misal: 628xxx)
    | agar link wa.me dapat langsung terhubung.
    */
    'alamat' => env('PONDOK_ALAMAT', 'Mekarsari Rt 05/ Rw 13, Kalibeber, Mojotengah, Wonosobo, Jawa tengah'),
    'email' => env('PONDOK_EMAIL', 'info@nadhrotululum.ponpes.id'),
    'wa_utama' => env('PONDOK_WA_UTAMA', '6285746882072'),
    'wa_admin' => env('PONDOK_WA_ADMIN', '6281578914055'),
    'wa_bendahara' => env('PONDOK_WA_BENDAHARA', '6281215704603'),

    /*
    |--------------------------------------------------------------------------
    | Galeri & Dokumentasi Kegiatan
    |--------------------------------------------------------------------------
    | Tautan Google Drive atau cloud storage untuk melihat arsip dokumentasi kegiatan.
    */
    'gdrive_dokumentasi' => env('PONDOK_GDRIVE_DOKUMENTASI', 'https://drive.google.com/drive/folders/[ISI:ID_Folder_Dokumentasi_Google_Drive]'),

    /*
    |--------------------------------------------------------------------------
    | Peta & Lokasi
    |--------------------------------------------------------------------------
    */
    'maps_embed_url' => env('PONDOK_MAPS_EMBED_URL', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.000000000000!2d110.000000!3d-7.000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNTQnMTIuNCJT!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid'),
    'maps_link' => env('PONDOK_MAPS_LINK', 'https://maps.google.com/?q=[ISI: Koordinat/Lokasi Pondok]'),

    /*
    |--------------------------------------------------------------------------
    | Tema & Tampilan
    |--------------------------------------------------------------------------
    */
    'warna_tema' => [
        'primary' => '#14532d', // Hijau tua netral pesantren (emerald/green-900)
        'primary_hover' => '#166534',
        'accent' => '#b45309', // Aksen tembaga/emas dari logo
    ],
];
