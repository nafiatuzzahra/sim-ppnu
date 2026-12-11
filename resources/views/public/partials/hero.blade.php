<section id="beranda" class="relative overflow-hidden bg-gradient-to-b from-emerald-950 via-emerald-900 to-emerald-950 text-white py-20 lg:py-28">
    <!-- Background Islamic geometric decorative motif -->
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0,0 L100,0 L100,100 L0,100 Z" fill="none" stroke="currentColor" stroke-width="0.5" stroke-dasharray="2,2"/>
        </svg>
    </div>

    <!-- Soft Glow -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-700/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-emerald-800/80 border border-emerald-700 text-amber-300 text-xs sm:text-sm font-bold tracking-wide shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-amber-400 mr-2 animate-pulse"></span>
                    Santri Putra & Santri Putri • Khusus Pondok Kitab Salafiyah
                </div>
                
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight">
                    {{ config('pondok.nama_lengkap', 'Pondok Pesantren Nadhrotul Ulum') }}
                </h1>
                
                <p class="text-xl sm:text-2xl font-serif italic text-amber-300">
                    &ldquo;{{ config('pondok.tagline', 'Nderek Masyaikh Nyetak Sholihin Sholihat') }}&rdquo;
                </p>
                
                <p class="text-slate-200 text-sm sm:text-base max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Mewadahi tholabul 'ilmi santri putra dan santri putri berlandaskan prinsip <em class="text-amber-300 font-medium">"nderek dawuh guru"</em>. Fokus murni sebagai pondok pesantren kitab mengkaji khazanah turats muktabarah secara berjenjang (Kelas Miah & Kelas Alfiyah) serta kajian sentral Tafsir Jalalain dan Fathul Mu'in oleh Pengasuh {{ config('pondok.pengasuh_nama') }}.
                </p>

                <!-- Ringkasan Statistik Berkah -->
                <div class="grid grid-cols-3 gap-3 pt-2 max-w-lg mx-auto lg:mx-0 text-center">
                    <div class="bg-white/10 backdrop-blur-md p-3 rounded-2xl border border-white/15">
                        <span class="block text-base sm:text-lg font-black text-amber-300">19 Juli 2024</span>
                        <span class="text-[10px] sm:text-xs text-slate-300">Nderek Dawuh Guru</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md p-3 rounded-2xl border border-white/15">
                        <span class="block text-base sm:text-lg font-black text-amber-300">Pondok Kitab</span>
                        <span class="text-[10px] sm:text-xs text-slate-300">Kajian Turats Salaf</span>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md p-3 rounded-2xl border border-white/15">
                        <span class="block text-base sm:text-lg font-black text-amber-300">Miah & Alfiyah</span>
                        <span class="text-[10px] sm:text-xs text-slate-300">Kurikulum Berjenjang</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                    <!-- WhatsApp Button -->
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('pondok.wa_utama', '6281234567890')) }}?text={{ urlencode('Assalamu\'alaikum Pengurus Pondok Pesantren ' . config('pondok.nama') . ', saya ingin bertanya informasi pondok.') }}"
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-bold text-emerald-950 bg-amber-400 hover:bg-amber-300 shadow-lg shadow-amber-400/20 transition-all duration-200 transform hover:-translate-y-0.5 text-xs sm:text-sm">
                        <svg class="w-5 h-5 mr-2.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                    
                    <a href="#profil" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-semibold text-white bg-emerald-800/80 hover:bg-emerald-700/80 border border-emerald-600 transition-colors text-xs sm:text-sm">
                        Jelajahi Profil Pondok
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Logo Large Card with White Background -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-72 h-72 sm:w-88 sm:h-88 rounded-3xl p-6 bg-white shadow-2xl border-4 border-amber-500/40 flex flex-col items-center justify-center text-center group">
                    <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-2xl bg-white p-2 flex items-center justify-center mb-2">
                        <img src="{{ asset('images/logo.png') }}" 
                             alt="{{ config('pondok.nama') }}" 
                             class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-300"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <span style="display:none;" class="text-emerald-950 font-black text-3xl">PPNU</span>
                    </div>
                    <div class="border-t border-slate-100 pt-3 w-full">
                        <span class="block text-xs uppercase tracking-wider font-extrabold text-emerald-950">
                            {{ config('pondok.nama_lengkap') }}
                        </span>
                        <span class="text-[11px] text-amber-700 font-semibold block mt-0.5">
                            Nderek Masyaikh Nyetak Sholihin Sholihat
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
