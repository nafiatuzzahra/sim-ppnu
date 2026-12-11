<section id="kontak" class="py-20 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-3xl mx-auto space-y-3">
            <span class="text-sm font-bold uppercase tracking-widest text-amber-700">Hubungi Kami</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight">
                Kontak & Lokasi Pondok
            </h2>
            <p class="text-slate-600">
                Silakan menghubungi sekretariat atau berkunjung langsung ke Pondok Pesantren {{ config('pondok.nama') }}.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <!-- Informasi Kontak -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-8 shadow-sm border border-slate-200 flex flex-col justify-between space-y-6">
                <div class="space-y-6">
                    <h3 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-3">
                        Sekretariat Pesantren
                    </h3>

                    <!-- Alamat -->
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-900 flex-shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-xs uppercase font-bold text-slate-400">Alamat Lengkap</span>
                            <p class="text-sm text-slate-700 mt-0.5 leading-relaxed">
                                {{ config('pondok.alamat') }}
                            </p>
                        </div>
                    </div>

                    <!-- WhatsApp Utama -->
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-900 flex-shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-xs uppercase font-bold text-slate-400">WhatsApp Resmi</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('pondok.wa_utama')) }}" 
                               target="_blank" 
                               class="break-words text-sm font-semibold text-emerald-800 hover:text-emerald-950">
                                +{{ config('pondok.wa_utama') }}
                            </a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 flex-shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-xs uppercase font-bold text-slate-400">Email Sekretariat</span>
                            <p class="mt-0.5 break-words text-sm text-slate-700">
                                {{ config('pondok.email') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('pondok.wa_utama')) }}?text={{ urlencode('Assalamu\'alaikum, saya ingin bertanya tentang Pondok Pesantren ' . config('pondok.nama')) }}"
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center px-4 py-3 rounded-xl font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors shadow-sm">
                        Kirim Pesan WhatsApp Sekarang
                    </a>
                </div>
            </div>

            <!-- Google Maps Embed -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-4 sm:p-6 shadow-sm border border-slate-200 flex flex-col">
                <div class="w-full h-80 sm:h-96 rounded-2xl overflow-hidden border border-slate-200">
                    <iframe src="{{ config('pondok.maps_embed_url') }}" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi {{ config('pondok.nama_lengkap') }}">
                    </iframe>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                    <span>*Lokasi dapat dibuka langsung di aplikasi Google Maps</span>
                    <a href="{{ config('pondok.maps_link') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-emerald-800 hover:underline">
                        Buka di Google Maps &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

