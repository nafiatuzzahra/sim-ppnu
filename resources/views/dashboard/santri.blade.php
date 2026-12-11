<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Santri</h1>
                <p class="text-xs text-slate-500 mt-0.5">Ahlan wa Sahlan, {{ $santri->nama }} (NIS: {{ $santri->nis }})</p>
            </div>
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-950 border border-emerald-300 shadow-2xs">
                Santri {{ $santri->jenis_kelamin_lengkap }} • Kamar {{ $santri->kamar ?? '-' }} • Kelas {{ $santri->kelas ?? '-' }}
            </span>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Banner Pengingat & Profil Santri -->
        <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-950 text-white rounded-3xl p-6 sm:p-8 shadow-sm border border-emerald-800 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
            <!-- Ornamen Dekoratif -->
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-amber-500/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="space-y-2 relative">
                <span class="inline-block text-[11px] font-bold text-amber-300 uppercase tracking-widest bg-white/10 px-3 py-0.5 rounded-full border border-white/15">
                    Data Santri Aktif
                </span>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight">{{ $santri->nama }}</h2>
                <div class="flex flex-wrap gap-2 text-xs text-slate-200 pt-1">
                    <span class="bg-emerald-800/90 px-3 py-1 rounded-xl border border-emerald-700/80">NIS: <strong>{{ $santri->nis }}</strong></span>
                    <span class="bg-emerald-800/90 px-3 py-1 rounded-xl border border-emerald-700/80">Kamar: <strong>{{ $santri->kamar ?? '-' }}</strong></span>
                    <span class="bg-emerald-800/90 px-3 py-1 rounded-xl border border-emerald-700/80">Wali: <strong>{{ $santri->nama_wali }}</strong></span>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 relative shrink-0">
                <a href="{{ route('santri.bayar.create') }}" class="px-6 py-3 rounded-2xl font-bold text-emerald-950 bg-amber-400 hover:bg-amber-300 text-xs sm:text-sm shadow-md hover:shadow-lg text-center transition-all duration-200 flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Ajukan Pembayaran Iuran
                </a>
            </div>
        </div>

        <!-- SEKSI UTAMA: JADWAL NGAJI & KAJIAN KITAB RESMI SANTRI -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-6" x-data="{ tab: 'alfiyah', modalPoster: false, posterSrc: '', posterTitle: '' }">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="p-1.5 rounded-lg bg-emerald-100 text-emerald-900 text-sm">📖</span>
                        <h3 class="text-xl font-black text-slate-900">Jadwal Pengajian Kitab Kuning</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-amber-100 text-amber-900 border border-amber-300">
                            Pondok Kitab
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Kurikulum resmi pengajian kitab kuning Pondok Pesantren {{ config('pondok.nama') }}. Diampu langsung oleh Pengasuh Dr. Asep Sunarko, M.Pd.I. & Dewan Asatidz.
                    </p>
                </div>

                <!-- Tombol Switcher Tab Kelas -->
                <div class="flex items-center space-x-2 bg-slate-100 p-1 rounded-2xl self-start sm:self-auto shrink-0">
                    <button type="button" 
                            @click="tab = 'alfiyah'" 
                            :class="tab === 'alfiyah' ? 'bg-emerald-900 text-white shadow-sm' : 'text-slate-700 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center">
                        <span>Kelas Alfiyah</span>
                    </button>
                    <button type="button" 
                            @click="tab = 'miah'" 
                            :class="tab === 'miah' ? 'bg-emerald-900 text-white shadow-sm' : 'text-slate-700 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center">
                        <span>Kelas Miah</span>
                    </button>
                </div>
            </div>

            <!-- Kajian Sentral Pengasuh Semua Kelas (Tafsir Jalalain & Fathul Mu'in) -->
            <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-950 text-white rounded-2xl p-5 border border-emerald-800 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-0.5 rounded-md bg-amber-400 text-emerald-950 font-black text-[10px] uppercase tracking-wider">
                            Kajian Akbar Semua Kelas
                        </span>
                        <span class="text-xs text-emerald-300 font-semibold">• Pengasuh: Dr. Asep Sunarko, M.Pd.I.</span>
                    </div>
                    <h4 class="text-base font-bold text-white">Tafsir Al-Jalalain (Ba'da Shubuh) & Fathul Qorib Al-Mujib / Fathul Mu'in (Ba'da Maghrib)</h4>
                    <p class="text-xs text-slate-300">
                        Wajib diikuti seluruh santri putra dan putri lintas jenjang sebagai bekal tafaqquh fiddin dan pemantapan madzhab Syafi'i.
                    </p>
                </div>
                <div class="flex items-center space-x-2 shrink-0">
                    <button type="button" 
                            @click="modalPoster = true; posterSrc = '{{ asset('images/jadwal/jadwal-alfiyah.jpg') }}'; posterTitle = 'Poster Resmi Jadwal Kelas Alfiyah'"
                            class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/20 transition-all flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Poster Alfiyah
                    </button>
                    <button type="button" 
                            @click="modalPoster = true; posterSrc = '{{ asset('images/jadwal/jadwal-miah.jpg') }}'; posterTitle = 'Poster Resmi Jadwal Kelas Miah'"
                            class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/20 transition-all flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Poster Miah
                    </button>
                </div>
            </div>

            <!-- TAB 1: KELAS ALFIYAH -->
            <div x-show="tab === 'alfiyah'" class="space-y-4">
                <div class="flex items-center justify-between text-xs text-slate-500 pb-1">
                    <span class="font-bold text-emerald-950 flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 mr-2"></span>
                        Jadwal Pengajian Kitab: Alfiyyah Ibnu Malik & Syarah Ibnu 'Aqil (Pengasuh: Dr. Asep Sunarko, M.Pd.I.)
                    </span>
                    <span class="hidden sm:inline font-mono text-[11px] text-amber-800 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                        Hari Ini: {{ $hariIni }}
                    </span>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-emerald-950 text-white text-[11px] uppercase tracking-wider font-extrabold">
                            <tr>
                                <th class="py-3 px-4 w-28">Hari</th>
                                <th class="py-3 px-4">Asar</th>
                                <th class="py-3 px-4">Maghrib</th>
                                <th class="py-3 px-4">Isya</th>
                                <th class="py-3 px-4 hidden md:table-cell">Pengampu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($jadwalAlfiyah as $hari => $j)
                                <tr class="{{ $hari === $hariIni ? 'bg-amber-50/70 font-semibold' : 'hover:bg-slate-50/80' }} transition-colors">
                                    <td class="py-3.5 px-4 font-bold text-slate-900 flex items-center">
                                        @if($hari === $hariIni)
                                            <span class="w-2 h-2 rounded-full bg-amber-500 mr-2 shrink-0"></span>
                                        @endif
                                        <span>{{ $hari }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-lg {{ $j['asar'] === '—' ? 'text-slate-400 bg-slate-100' : 'bg-emerald-100/80 text-emerald-950 font-bold' }}">
                                            {{ $j['asar'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-lg {{ $j['maghrib'] === '—' ? 'text-slate-400 bg-slate-100' : ($j['maghrib'] === 'Burdah' ? 'bg-amber-100 text-amber-900 font-bold' : 'bg-emerald-100/80 text-emerald-950 font-bold') }}">
                                            {{ $j['maghrib'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-lg {{ $j['isya'] === 'NU Got Talent' ? 'bg-purple-100 text-purple-900 font-bold' : 'bg-emerald-100/80 text-emerald-950 font-bold' }}">
                                            {{ $j['isya'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-slate-500 hidden md:table-cell">
                                        {{ $j['pengampu'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-center py-2 border-t border-slate-100">
                    <span class="text-xs font-serif italic text-amber-800 font-bold tracking-widest uppercase">
                        BELAJAR • MENGAJI • MENGAMALKAN
                    </span>
                </div>
            </div>

            <!-- TAB 2: KELAS MIAH -->
            <div x-show="tab === 'miah'" x-cloak class="space-y-4">
                <div class="flex items-center justify-between text-xs text-slate-500 pb-1">
                    <span class="font-bold text-emerald-950 flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 mr-2"></span>
                        Jadwal Pengajian Kitab: Adabut Ta'lim, Jurumiyah, Khulasoh, Lubabul Hadits, Fathul Mu'in, Tajwid
                    </span>
                    <span class="hidden sm:inline font-mono text-[11px] text-amber-800 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                        Hari Ini: {{ $hariIni }}
                    </span>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-emerald-950 text-white text-[11px] uppercase tracking-wider font-extrabold">
                            <tr>
                                <th class="py-3 px-4 w-28">Hari</th>
                                <th class="py-3 px-4">Maghrib</th>
                                <th class="py-3 px-4">Pengampu Maghrib</th>
                                <th class="py-3 px-4">Isya</th>
                                <th class="py-3 px-4">Pengampu Isya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($jadwalMiah as $hari => $j)
                                <tr class="{{ $hari === $hariIni ? 'bg-amber-50/70 font-semibold' : 'hover:bg-slate-50/80' }} transition-colors">
                                    <td class="py-3.5 px-4 font-bold text-slate-900 flex items-center">
                                        @if($hari === $hariIni)
                                            <span class="w-2 h-2 rounded-full bg-amber-500 mr-2 shrink-0"></span>
                                        @endif
                                        <span>{{ $hari }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-lg {{ $j['maghrib'] === 'Burdah' ? 'bg-amber-100 text-amber-900 font-bold' : ($j['maghrib'] === 'Tirakat' ? 'bg-teal-100 text-teal-900 font-bold' : 'bg-emerald-100/80 text-emerald-950 font-bold') }}">
                                            {{ $j['maghrib'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-slate-600">
                                        {{ $j['pengampu_maghrib'] }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 rounded-lg {{ $j['isya'] === 'NU Got Talent' ? 'bg-purple-100 text-purple-900 font-bold' : ($j['isya'] === 'Tirakat' ? 'bg-teal-100 text-teal-900 font-bold' : 'bg-emerald-100/80 text-emerald-950 font-bold') }}">
                                            {{ $j['isya'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-slate-600">
                                        {{ $j['pengampu_isya'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-center py-2 border-t border-slate-100">
                    <span class="text-xs font-serif italic text-amber-800 font-bold tracking-widest uppercase">
                        BELAJAR • MENGAJI • MENGAMALKAN
                    </span>
                </div>
            </div>

            <!-- MODAL PREVIEW POSTER JADWAL -->
            <div x-show="modalPoster" 
                 x-cloak
                 @keydown.escape.window="modalPoster = false"
                 class="fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
                <div class="relative bg-slate-900 rounded-3xl max-w-2xl w-full border border-slate-700 shadow-2xl overflow-hidden"
                     @click.away="modalPoster = false">
                    <div class="flex items-center justify-between p-4 bg-slate-950 border-b border-slate-800">
                        <h4 class="text-sm font-bold text-white" x-text="posterTitle"></h4>
                        <button type="button" @click="modalPoster = false" class="text-slate-400 hover:text-white">✕</button>
                    </div>
                    <div class="p-4 bg-black/60 flex items-center justify-center max-h-[75vh] overflow-auto">
                        <img :src="posterSrc" :alt="posterTitle" class="max-h-[70vh] w-auto max-w-full rounded-xl object-contain">
                    </div>
                    <div class="p-3 bg-slate-950 border-t border-slate-800 flex justify-end">
                        <a :href="posterSrc" target="_blank" download class="px-4 py-2 bg-emerald-800 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl">
                            Unduh Poster
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pesan Nasihat Tholabul 'Ilmi -->
            <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center space-x-3">
                    <span class="text-xl">✨</span>
                    <div>
                        <p class="font-bold text-amber-950 font-serif italic text-sm">
                            &ldquo;Man salaka thariqan yaltamisu fiihi 'ilman, sahhallallahu lahu bihi thariqan ilal jannah&rdquo;
                        </p>
                        <p class="text-amber-800 text-[11px] mt-0.5">
                            Barangsiapa menempuh jalan untuk menuntut ilmu, maka Allah akan memudahkan baginya jalan menuju surga. (HR. Muslim)
                        </p>
                    </div>
                </div>
                <span class="text-[11px] text-amber-900 font-bold bg-amber-200/80 px-3 py-1 rounded-xl shrink-0 self-start sm:self-auto">
                    Nderek Masyaikh
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Riwayat Pembayaran Santri -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Riwayat Pembayaran Anda</h3>
                        <p class="text-xs text-slate-400">Status verifikasi iuran bulanan dan harian</p>
                    </div>
                    <a href="{{ route('santri.bayar.create') }}" class="text-xs font-bold text-emerald-800 hover:underline">
                        + Ajukan Iuran &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($riwayatPembayaran as $p)
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                            <div>
                                <span class="font-bold text-slate-800 block">{{ $p->jenisIuran->nama }}</span>
                                <span class="text-xs text-slate-500">
                                    Periode: {{ $p->periode_mulai->format('d/m/Y') }} s/d {{ $p->periode_selesai->format('d/m/Y') }}
                                </span>
                                @if($p->status === 'ditolak' && $p->alasan_tolak)
                                    <span class="text-xs text-red-600 block mt-1 font-semibold">Alasan ditolak: {{ $p->alasan_tolak }}</span>
                                @endif
                            </div>
                            <div class="flex items-center space-x-3 text-right">
                                <span class="font-bold text-slate-900 block">{{ $p->jumlah_format }}</span>
                                <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold uppercase
                                    {{ $p->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}
                                    {{ $p->status === 'menunggu' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                    {{ $p->status === 'ditolak' ? 'bg-red-100 text-red-800 border border-red-200' : '' }}">
                                    {{ $p->status }}
                                </span>
                                @if($p->status === 'menunggu')
                                    @php
                                        $waTujuan = $p->jenisIuran->penyetuju === 'bendahara' 
                                            ? config('pondok.wa_bendahara') 
                                            : config('pondok.wa_admin');
                                        $pesanWa = "Assalamu'alaikum, saya {$santri->nama} (NIS: {$santri->nis}) mengajukan pembayaran {$p->jenisIuran->nama} periode {$p->periode_mulai->format('d/m/Y')} s/d {$p->periode_selesai->format('d/m/Y')} sejumlah {$p->jumlah_format}. Mohon diverifikasi.";
                                    @endphp
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waTujuan) }}?text={{ urlencode($pesanWa) }}"
                                       target="_blank"
                                       class="px-2.5 py-1 rounded-xl bg-emerald-100 text-emerald-900 hover:bg-emerald-200 text-xs font-bold border border-emerald-200 shadow-2xs transition-colors flex items-center"
                                       title="Kirim Bukti via WhatsApp">
                                        📲 Kirim WA
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-slate-400">Belum ada catatan riwayat pembayaran.</p>
                    @endforelse
                </div>
            </div>

            <!-- Jadwal Piket Santri Ini -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Jadwal Piket Masak Anda</h3>
                        <p class="text-xs text-slate-400">Tugas khidmah dapur santri</p>
                    </div>
                    <span class="text-xs text-slate-400">Urut Tanggal</span>
                </div>

                <div class="space-y-3">
                    @forelse($jadwalPiket as $jp)
                        <div class="p-4 rounded-2xl border {{ $jp->isHariIni() ? 'bg-amber-50/90 border-amber-300 ring-2 ring-amber-400/50 shadow-sm' : 'bg-slate-50 border-slate-200' }} flex items-start justify-between">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-slate-900 text-sm">{{ $jp->tanggal->translatedFormat('l, d F Y') }}</span>
                                    @if($jp->isHariIni())
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-500 text-emerald-950 animate-pulse">
                                            HARI INI!
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $jp->keterangan }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-slate-400">Belum ada jadwal piket yang ditugaskan kepada Anda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
