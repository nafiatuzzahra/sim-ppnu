<!-- Seksi Galeri & Dokumentasi Kegiatan -->
<section id="galeri" class="py-24 bg-white border-t border-slate-200/80 relative overflow-hidden" x-data="{ modalOpen: false, modalImg: '', modalTitle: '', modalDesc: '' }">
    <!-- Ornamen Latar Halus -->
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-50 rounded-full blur-3xl opacity-70 pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-amber-50 rounded-full blur-3xl opacity-70 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-200 mb-3">
                    📸 Galeri dan Dokumentasi
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight">
                    Potret Kegiatan Santri
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-2xl leading-relaxed">
                    Dokumentasi nyata kegiatan tholabul 'ilmi, sowan kebersamaan dengan Pengasuh Dr. Asep Sunarko, M.Pd.I., rihlah ruhiyyah, serta jadwal resmi pengajian kitab Pondok Pesantren {{ config('pondok.nama') }}.
                </p>
            </div>

            <!-- Tombol CTA Google Drive Resmi -->
            <div class="shrink-0">
                <a href="{{ config('pondok.gdrive_dokumentasi') }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="inline-flex items-center px-5 py-3 rounded-2xl bg-emerald-900 hover:bg-emerald-950 text-white font-bold text-xs sm:text-sm shadow-md hover:shadow-lg transition-all duration-200 group">
                    <svg class="w-5 h-5 mr-2.5 text-amber-400 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7.71 3.5L1.15 15l3.43 6 6.55-11.5M9.73 15L6.3 21h13.12l3.43-6M22.85 15l-6.55-11.5H9.72L16.28 15"/>
                    </svg>
                    <span>Buka Arsip Foto di Google Drive</span>
                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

        <!-- Grid Dokumentasi Foto Kegiatan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            
            <!-- 1. Foto Bersama Pengasuh Dr. Asep Sunarko, M.Pd.I. -->
            <div class="bg-gradient-to-b from-slate-50 to-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between group">
                <div>
                    <div class="h-56 rounded-2xl overflow-hidden relative cursor-pointer group-hover:shadow-md transition-all"
                         @click="modalOpen = true; modalImg = '{{ asset('images/galeri/bersama-pengasuh.jpg') }}'; modalTitle = 'Foto Bersama Pengasuh Dr. Asep Sunarko, M.Pd.I.'; modalDesc = 'Momen penuh berkah para santriwan dan santriwati berbusana muslim putih dan bersarung rapi bersama Pengasuh Pondok Pesantren Nadhrotul Ulum, Dr. Asep Sunarko, M.Pd.I.'">
                        <img src="{{ asset('images/galeri/bersama-pengasuh.jpg') }}" 
                             alt="Bersama Pengasuh Dr. Asep Sunarko, M.Pd.I." 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-white font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                Klik untuk memperbesar foto
                            </span>
                        </div>
                        <span class="absolute top-3 left-3 text-[11px] font-bold bg-emerald-900/80 text-amber-300 backdrop-blur-md px-3 py-1 rounded-full border border-emerald-700/50">
                            Upacara HSN
                        </span>
                    </div>
                    <div class="mt-5 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Kategori: HSN</span>
                            <span class="font-semibold text-emerald-800">Dalem Pesantren</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-emerald-900 transition-colors">
                            Peringatan Hari Santri Nasional 
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            Momen kebersamaan santriwan dan santriwati dengan seragam putih dan sarung rapi melaksanakan upacara HSN
                        </p>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-emerald-800">Santri Putra & Putri</span>
                    <span class="text-xs text-slate-400">Dokumentasi Utama</span>
                </div>
            </div>

            <!-- 2. Rihlah Ruhiyyah di Pondok Pesantren An-Nur 2 -->
            <div class="bg-gradient-to-b from-slate-50 to-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between group">
                <div>
                    <div class="h-56 rounded-2xl overflow-hidden relative cursor-pointer group-hover:shadow-md transition-all"
                         @click="modalOpen = true; modalImg = '{{ asset('images/galeri/ziarah-annur2.jpg') }}'; modalTitle = 'Rihlah & Sowan di Ponpes An-Nur 2'; modalDesc = 'Agenda sowan dan rihlah silaturrahim santri Pondok Pesantren Nadhrotul Ulum bersama Pengasuh Dr. Asep Sunarko, M.Pd.I. di gerbang utama Pondok Pesantren An-Nur 2 Bululawang, Malang.'">
                        <img src="{{ asset('images/galeri/ziarah-annur2.jpg') }}" 
                             alt="Rihlah Santri di Ponpes An-Nur 2" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-white font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                Klik untuk memperbesar foto
                            </span>
                        </div>
                        <span class="absolute top-3 left-3 text-[11px] font-bold bg-amber-900/80 text-amber-200 backdrop-blur-md px-3 py-1 rounded-full border border-amber-700/50">
                            Rihlah & Sowan
                        </span>
                    </div>
                    <div class="mt-5 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Kategori: Tabarrukan & Rihlah</span>
                            <span class="font-semibold text-amber-800">Ponpes An-Nur 2 Malang</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-emerald-900 transition-colors">
                            Rihlah Santri di Pondok Pesantren An-Nur 2
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            Silaturrahim dan tabarrukan santri didampingi langsung oleh Pengasuh Dr. Asep Sunarko, M.Pd.I. di Pondok Pesantren An-Nur 2 Bululawang.
                        </p>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-amber-800">Tabarrukan Masyaikh</span>
                    <span class="text-xs text-slate-400">Dokumentasi Rihlah</span>
                </div>
            </div>

            <!-- 3. Kebersamaan Santri di Gedung Asrama -->
            <div class="bg-gradient-to-b from-slate-50 to-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between group">
                <div>
                    <div class="h-56 rounded-2xl overflow-hidden relative cursor-pointer group-hover:shadow-md transition-all"
                         @click="modalOpen = true; modalImg = '{{ asset('images/galeri/santri-asrama.jpg') }}'; modalTitle = 'Kebersamaan Santri di Asrama'; modalDesc = 'Potret keceriaan dan kekeluargaan santri putra dan santri putri di depan teras asrama Pondok Pesantren Nadhrotul Ulum.'">
                        <img src="{{ asset('images/galeri/santri-asrama.jpg') }}" 
                             alt="Kebersamaan Santri di Asrama" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-white font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                Klik untuk memperbesar foto
                            </span>
                        </div>
                        <span class="absolute top-3 left-3 text-[11px] font-bold bg-teal-900/80 text-teal-200 backdrop-blur-md px-3 py-1 rounded-full border border-teal-700/50">
                            Tabligh
                        </span>
                    </div>
                    <div class="mt-5 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Kategori: Hari Bahasa</span>
                            <span class="font-semibold text-teal-800">Halaman Asrama</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-emerald-900 transition-colors">
                            Takallam Bi Lughoti 'arobiyyah Mughroman
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            Penutupan hari bahasa selama 30 hari yang diikuti oleh para santri dan siswa siswi MA Ma'arif Cilongok
                        </p>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-teal-800">Penguatan bahasa arab</span>
                    <span class="text-xs text-slate-400">Dokumentasi Kegiatan</span>
                </div>
            </div>

            <!-- 4. Halaqah & Pertemuan Santri di Aula -->
            <div class="bg-gradient-to-b from-slate-50 to-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between group">
                <div>
                    <div class="h-56 rounded-2xl overflow-hidden relative cursor-pointer group-hover:shadow-md transition-all"
                         @click="modalOpen = true; modalImg = '{{ asset('images/galeri/pertemuan-santri.jpg') }}'; modalTitle = 'Halaqah Santri di Aula Pesantren'; modalDesc = 'Dokumentasi pertemuan santri bersama Pengasuh Dr. Asep Sunarko, M.Pd.I. dan dewan asatidz dalam sesi pengarahan tata tertib dan tholabul ilmi di aula berlantai karpet.'">
                        <img src="{{ asset('images/galeri/pertemuan-santri.jpg') }}" 
                             alt="Halaqah Santri di Aula" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-white font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                Klik untuk memperbesar foto
                            </span>
                        </div>
                        <span class="absolute top-3 left-3 text-[11px] font-bold bg-slate-900/80 text-amber-300 backdrop-blur-md px-3 py-1 rounded-full border border-slate-700/50">
                            Haflah
                        </span>
                    </div>
                    <div class="mt-5 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Kategori: Haflah</span>
                            <span class="font-semibold text-slate-700">Fillah</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-emerald-900 transition-colors">
                            Haflah Alfiyah Ibnu Malik dan Alala
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            Haflah kitab alfiyah yang diikuti oleh santri angkatan pertama serta haflah nadhom alala oleh santri baru
                        </p>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-800">Haflah</span>
                    <span class="text-xs text-slate-400">Dokumentasi Aula</span>
                </div>
            </div>

            <!-- 5. Infografis Jadwal Pengajian Kelas Alfiyah -->
            <div class="bg-gradient-to-b from-slate-50 to-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between group">
                <div>
                    <div class="h-56 rounded-2xl overflow-hidden relative cursor-pointer group-hover:shadow-md transition-all bg-emerald-950/10 flex items-center justify-center p-2"
                         @click="modalOpen = true; modalImg = '{{ asset('images/jadwal/jadwal-alfiyah.jpg') }}'; modalTitle = 'Jadwal Ngaji Kelas Alfiyah'; modalDesc = 'Jadwal resmi pengajian kitab kuning Kelas Alfiyah: Alfiyyah Ibnu Malik, Syarah Ibnu Aqil, Burdah, dan NU Got Talent. Semboyan: Belajar • Mengaji • Mengamalkan.'">
                        <img src="{{ asset('images/jadwal/jadwal-alfiyah.jpg') }}" 
                             alt="Jadwal Ngaji Kelas Alfiyah" 
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-white font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                Klik untuk memperbesar jadwal
                            </span>
                        </div>
                        <span class="absolute top-3 left-3 text-[11px] font-bold bg-emerald-900/90 text-amber-300 backdrop-blur-md px-3 py-1 rounded-full border border-emerald-700/50">
                            Jadwal Resmi
                        </span>
                    </div>
                    <div class="mt-5 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Kategori: Kurikulum Kitab</span>
                            <span class="font-semibold text-emerald-800">Kelas Alfiyah</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-emerald-900 transition-colors">
                            Jadwal Ngaji Kelas Alfiyah
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            Jadwal harian Asar, Maghrib, dan Isya mengkaji bait-bait Alfiyyah Ibnu Malik & Syarah Ibnu 'Aqil langsung bersama Pengasuh Dr. Asep Sunarko, M.Pd.I.
                        </p>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-emerald-800">Senin s/d Minggu</span>
                    <span class="text-xs text-slate-400">Poster Resmi</span>
                </div>
            </div>

            <!-- 6. Infografis Jadwal Pengajian Kelas Miah -->
            <div class="bg-gradient-to-b from-slate-50 to-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between group">
                <div>
                    <div class="h-56 rounded-2xl overflow-hidden relative cursor-pointer group-hover:shadow-md transition-all bg-emerald-950/10 flex items-center justify-center p-2"
                         @click="modalOpen = true; modalImg = '{{ asset('images/jadwal/jadwal-miah.jpg') }}'; modalTitle = 'Jadwal Ngaji Kelas Miah'; modalDesc = 'Jadwal resmi pengajian kitab kuning Kelas Miah: Adabut Ta\'lim, Jurumiyah, Khulasoh, Lubabul Hadits, Fathul Mu\'in, Ayyuhal Walad, Al-Qur\'an + Tajwid, Burdah, NU Got Talent, dan Tirakat. Semboyan: Belajar • Mengaji • Mengamalkan.'">
                        <img src="{{ asset('images/jadwal/jadwal-miah.jpg') }}" 
                             alt="Jadwal Ngaji Kelas Miah" 
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-white font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                Klik untuk memperbesar jadwal
                            </span>
                        </div>
                        <span class="absolute top-3 left-3 text-[11px] font-bold bg-emerald-900/90 text-amber-300 backdrop-blur-md px-3 py-1 rounded-full border border-emerald-700/50">
                            Jadwal Resmi
                        </span>
                    </div>
                    <div class="mt-5 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>Kategori: Kurikulum Kitab</span>
                            <span class="font-semibold text-emerald-800">Kelas Miah</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-emerald-900 transition-colors">
                            Jadwal Ngaji Kelas Miah
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            Jadwal harian Maghrib dan Isya mengkaji Adabut Ta'lim, Jurumiyah, Khulasoh, Lubabul Hadits, Fathul Mu'in, Ayyuhal Walad, dan Tajwid Al-Qur'an.
                        </p>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-emerald-800">Senin s/d Minggu</span>
                    <span class="text-xs text-slate-400">Poster Resmi</span>
                </div>
            </div>

        </div>

        <!-- Banner Unduh Seluruh Dokumentasi -->
        <div class="mt-12 bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-950 text-white rounded-3xl p-6 sm:p-8 border border-emerald-800 shadow-md flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center shrink-0 border border-white/20">
                    <svg class="w-7 h-7 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7.71 3.5L1.15 15l3.43 6 6.55-11.5M9.73 15L6.3 21h13.12l3.43-6M22.85 15l-6.55-11.5H9.72L16.28 15"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-base sm:text-lg text-white">Ingin Melihat Koleksi Foto & Video Lengkap?</h3>
                    <p class="text-xs sm:text-sm text-slate-300 mt-0.5">Seluruh album dokumentasi resolusi tinggi tersimpan rapi di Google Drive Pesantren.</p>
                </div>
            </div>
            <a href="{{ config('pondok.gdrive_dokumentasi') }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="px-6 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold text-xs sm:text-sm shadow-md transition-all whitespace-nowrap">
                Akses Folder Google Drive &rarr;
            </a>
        </div>
    </div>

    <!-- MODAL / LIGHTBOX VIEW FOTO DOKUMENTASI -->
    <div x-show="modalOpen" 
         x-cloak
         @keydown.escape.window="modalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="relative bg-slate-900 rounded-3xl max-w-4xl w-full border border-slate-700 shadow-2xl overflow-hidden"
             @click.away="modalOpen = false">
            <!-- Header Modal -->
            <div class="flex items-center justify-between p-4 sm:px-6 bg-slate-950/80 border-b border-slate-800">
                <div>
                    <h4 class="text-base sm:text-lg font-bold text-white" x-text="modalTitle"></h4>
                    <span class="text-xs text-amber-400">Pondok Pesantren {{ config('pondok.nama') }}</span>
                </div>
                <button type="button" 
                        @click="modalOpen = false" 
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Konten Gambar -->
            <div class="p-3 sm:p-4 bg-black/60 flex items-center justify-center max-h-[72vh] overflow-auto">
                <img :src="modalImg" :alt="modalTitle" class="max-h-[68vh] w-auto max-w-full rounded-xl object-contain shadow-2xl">
            </div>

            <!-- Footer Keterangan -->
            <div class="p-4 sm:px-6 bg-slate-950/90 border-t border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <p class="text-slate-300 leading-relaxed max-w-2xl" x-text="modalDesc"></p>
                <a :href="modalImg" target="_blank" download class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-white font-semibold self-start sm:self-auto shrink-0 transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Buka Ukuran Asli
                </a>
            </div>
        </div>
    </div>
</section>
