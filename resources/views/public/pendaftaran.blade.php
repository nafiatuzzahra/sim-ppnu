@extends('layouts.public')

@section('title', 'Informasi Pendaftaran Santri Baru - ' . config('pondok.nama_lengkap'))

@section('content')
<div class="bg-gradient-to-b from-emerald-950 via-emerald-900 to-emerald-950 text-white py-20 relative overflow-hidden">
    <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
        <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-amber-400/20 text-amber-300 text-xs font-extrabold uppercase tracking-widest border border-amber-400/30">
            Penerimaan Santri Baru (PSB)
        </span>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight">
            {{ $pendaftaran->judul ?? 'Informasi Pendaftaran Santri Baru' }}
        </h1>
        <p class="text-slate-200 text-sm sm:text-lg max-w-2xl mx-auto leading-relaxed">
            Menyambut calon santri putra dan santri putri yang hendak tholabul 'ilmi, mengkaji kitab kuning salafiyah, dan berkhidmah di Pondok Pesantren {{ config('pondok.nama') }}.
        </p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-12">
    <!-- 1. Alur 5 Langkah Pendaftaran -->
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200 shadow-sm space-y-8">
        <div>
            <span class="text-xs font-bold text-amber-700 uppercase tracking-widest">Tahapan Mudah</span>
            <h2 class="text-2xl font-black text-slate-900 mt-1">Alur Pendaftaran Santri Baru</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Langkah praktis bagi calon santri dan orang tua / wali santri.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 text-center space-y-2">
                <span class="w-8 h-8 rounded-full bg-emerald-900 text-white font-bold text-xs flex items-center justify-center mx-auto">1</span>
                <h4 class="font-bold text-slate-900 text-xs">Konfirmasi WA</h4>
                <p class="text-[11px] text-slate-500">Hubungi panitia via WhatsApp untuk cek kuota asrama.</p>
            </div>
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 text-center space-y-2">
                <span class="w-8 h-8 rounded-full bg-emerald-900 text-white font-bold text-xs flex items-center justify-center mx-auto">2</span>
                <h4 class="font-bold text-slate-900 text-xs">Sowan Pengasuh</h4>
                <p class="text-[11px] text-slate-500">Sowan bersama orang tua/wali ke dalem pengasuh.</p>
            </div>
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 text-center space-y-2">
                <span class="w-8 h-8 rounded-full bg-emerald-900 text-white font-bold text-xs flex items-center justify-center mx-auto">3</span>
                <h4 class="font-bold text-slate-900 text-xs">Isi Formulir</h4>
                <p class="text-[11px] text-slate-500">Mengisi biodata dan kesanggupan tata tertib.</p>
            </div>
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 text-center space-y-2">
                <span class="w-8 h-8 rounded-full bg-emerald-900 text-white font-bold text-xs flex items-center justify-center mx-auto">4</span>
                <h4 class="font-bold text-slate-900 text-xs">Tes Pemetaan</h4>
                <p class="text-[11px] text-slate-500">Pemetaan awal untuk penempatan Kelas Miah & Alfiyah.</p>
            </div>
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 text-center space-y-2">
                <span class="w-8 h-8 rounded-full bg-amber-500 text-emerald-950 font-bold text-xs flex items-center justify-center mx-auto">5</span>
                <h4 class="font-bold text-slate-900 text-xs">Masuk Asrama</h4>
                <p class="text-[11px] text-slate-500">Penempatan kamar dan mulai mengaji kitab.</p>
            </div>
        </div>
    </div>

    <!-- 2. Konten Teks Pendaftaran & Syarat Berkas -->
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200 shadow-sm space-y-6">
        <div class="flex items-center space-x-3 border-b border-slate-100 pb-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-900 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-900">Ketentuan & Syarat Administrasi</h2>
                <span class="text-xs text-slate-500">Panduan resmi panitia penerimaan santri baru</span>
            </div>
        </div>

        <x-mobile-expandable-text id="pendaftaran-content" class="rounded-2xl border border-slate-200/80 bg-slate-50 p-6 text-sm leading-relaxed text-slate-700 sm:p-8 sm:text-base whitespace-pre-line">
            @if(isset($pendaftaran) && !str_starts_with($pendaftaran->isi, '[ISI:'))
                {{ $pendaftaran->isi }}
            @else
Penerimaan Santri Baru (PSB) Pondok Pesantren Nadhrotul Ulum dibuka untuk calon santri putra dan santri putri yang ingin mendalami ilmu agama di pondok khusus kajian kitab kuning.

Alur Pendaftaran:
1. Konfirmasi dan pendaftaran awal melalui nomor WhatsApp resmi panitia PSB.
2. Sowan Pengasuh (Dr. Asep Sunarko, M.Pd.I.) bersama orang tua / wali santri di dalem pesantren untuk tabarrukan dan penyerahan santri.
3. Mengisi formulir pendaftaran serta menandatangani lembar kesanggupan mematuhi tata tertib pesantren.
4. Ujian pemetaan awal (kemampuan membaca kitab / pegon & tajwid) guna penempatan Kelas Miah atau Kelas Alfiyah.
5. Penempatan kamar asrama putra/putri dan mulai mengikuti pengajian kitab.

Syarat Administrasi:
• Menyerahkan fotokopi Kartu Keluarga (KK) & Akta Kelahiran (2 lembar).
• Menyerahkan pas foto bersarung/berbusana muslim rapi ukuran 3x4 (3 lembar).
• Surat keterangan pindah / ijazah jenjang sebelumnya (jika ada).
• Membawa perlengkapan ibadah, kitab kuning (sesuai kelas), dan pakaian sesuai standar adab pesantren.
            @endif
        </x-mobile-expandable-text>
    </div>

    <!-- 3. Kotak Narahubung WhatsApp -->
    <div class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-950 text-white rounded-3xl p-8 sm:p-12 border border-emerald-800 text-center space-y-4 shadow-xl">
        <span class="text-3xl block mb-1">📲</span>
        <h3 class="text-2xl sm:text-3xl font-black text-white">
            Konsultasi & Konfirmasi Pendaftaran Santri Baru
        </h3>
        <p class="text-slate-200 text-xs sm:text-base max-w-xl mx-auto leading-relaxed">
            Untuk informasi mengenai kuota asrama putra dan putri, biaya syahriyah, maupun panduan sowan, silakan hubungi panitia melalui WhatsApp resmi pondok:
        </p>
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('pondok.wa_utama')) }}?text={{ urlencode('Assalamu\'alaikum Panitia PSB ' . config('pondok.nama') . ', saya ingin bertanya informasi pendaftaran santri baru.') }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="inline-flex items-center px-6 py-3.5 rounded-xl font-bold text-emerald-950 bg-amber-400 hover:bg-amber-300 shadow-md transition-all text-xs sm:text-sm">
                Hubungi Panitia via WhatsApp
            </a>
            <a href="{{ route('beranda') }}#kontak" class="inline-flex items-center px-6 py-3.5 rounded-xl font-bold text-white bg-white/10 hover:bg-white/20 border border-white/20 transition-colors text-xs sm:text-sm">
                Lihat Alamat & Lokasi Pesantren
            </a>
        </div>
    </div>
</div>
@endsection
