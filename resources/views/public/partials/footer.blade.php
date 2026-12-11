<footer class="bg-emerald-950 text-slate-300 border-t border-emerald-900 pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-emerald-900">
            <!-- Brand -->
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-2xl bg-white p-1.5 flex items-center justify-center border border-slate-200 shadow-sm">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ config('pondok.nama') }}" class="w-full h-full object-contain" onerror="this.style.display='none'">
                    </div>
                    <div>
                        <span class="block text-xs uppercase text-amber-400 font-bold tracking-wider">Pondok Pesantren</span>
                        <span class="text-lg font-black text-white">{{ config('pondok.nama') }}</span>
                    </div>
                </div>
                <p class="text-xs italic text-amber-200 font-serif">
                    &ldquo;{{ config('pondok.tagline') }}&rdquo;
                </p>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Mencetak generasi santri putra dan santri putri yang unggul, berakhlakul karimah, berwawasan luas, serta istiqomah nderek masyaikh salafus sholih.
                </p>
            </div>

            <!-- Navigasi Cepat -->
            <div>
                <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4 pb-1 border-b border-emerald-900">Navigasi Halaman</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('beranda') }}#beranda" class="hover:text-amber-400 transition-colors">Beranda Utama</a></li>
                    <li><a href="{{ route('beranda') }}#sambutan" class="hover:text-amber-400 transition-colors">Sambutan Pengasuh</a></li>
                    <li><a href="{{ route('beranda') }}#profil" class="hover:text-amber-400 transition-colors">Profil, Sejarah, & Visi Misi</a></li>
                    <li><a href="{{ route('beranda') }}#program" class="hover:text-amber-400 transition-colors">Program & Kurikulum</a></li>
                    <li><a href="{{ route('beranda') }}#galeri" class="hover:text-amber-400 transition-colors text-amber-300 font-semibold">📸 Galeri Kegiatan Santri</a></li>
                    <li><a href="{{ config('pondok.gdrive_dokumentasi') }}" target="_blank" rel="noopener noreferrer" class="hover:text-amber-400 transition-colors text-emerald-400 font-semibold">📁 Google Drive Dokumentasi &rarr;</a></li>
                </ul>
            </div>

            <!-- Layanan Publik & Santri -->
            <div>
                <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4 pb-1 border-b border-emerald-900">Layanan & Informasi</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('pendaftaran') }}" class="hover:text-amber-400 transition-colors font-bold text-amber-300">Pendaftaran Santri Baru</a></li>
                    <li><a href="{{ route('berita.index') }}" class="hover:text-amber-400 transition-colors">Warta & Kabar Pesantren</a></li>
                    <li><a href="{{ route('beranda') }}#kontak" class="hover:text-amber-400 transition-colors">Lokasi & Kontak Sekretariat</a></li>
                    <li class="pt-2">
                        <a href="{{ route('login') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white font-bold text-xs transition-colors border border-emerald-800">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            Portal Sistem (Login)
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kontak Singkat -->
            <div>
                <h4 class="text-xs font-bold text-white uppercase tracking-wider mb-4 pb-1 border-b border-emerald-900">Hubungi Sekretariat</h4>
                <div class="space-y-2.5 text-xs text-slate-400">
                    <p class="leading-relaxed">{{ config('pondok.alamat') }}</p>
                    <p class="pt-1"><span class="text-slate-200 font-semibold">WhatsApp:</span> +{{ config('pondok.wa_utama') }}</p>
                    <p><span class="text-slate-200 font-semibold">Email:</span> {{ config('pondok.email') }}</p>
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>
                &copy; {{ date('Y') }} {{ config('pondok.nama_lengkap') }}. Hak Cipta Dilindungi.
            </p>
            <p class="text-slate-400 font-medium">
                Sistem Informasi Pondok Pesantren
            </p>
        </div>
    </div>
</footer>
