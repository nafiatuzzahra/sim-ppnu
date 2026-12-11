<section id="sambutan" class="py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-950 text-white rounded-3xl p-8 sm:p-14 border border-emerald-800 shadow-xl relative overflow-hidden">
            <!-- Ornamen Dekoratif Islami -->
            <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-700/20 rounded-bl-full pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center relative z-10">
                <!-- Foto / Avatar Pengasuh -->
                <div class="lg:col-span-4 text-center space-y-4">
                    <div class="relative inline-block">
                        <div class="w-44 h-44 sm:w-52 sm:h-52 mx-auto rounded-3xl bg-gradient-to-br from-white/10 to-white/5 border-2 border-amber-400/50 p-2 shadow-2xl backdrop-blur-sm flex items-center justify-center overflow-hidden">
                            @if(file_exists(public_path('images/pengasuh.jpeg')))
                                <img src="{{ asset('images/pengasuh.jpeg') }}" 
                                     alt="Pengasuh {{ config('pondok.pengasuh_nama', 'Dr. Asep Sunarko, M.Pd.I.') }}" 
                                     class="w-full h-full object-cover rounded-2xl shadow-inner">
                            @else
                                <div class="w-full h-full rounded-2xl bg-emerald-900/60 border border-emerald-700 flex flex-col items-center justify-center text-center p-4">
                                    <span class="text-4xl sm:text-5xl mb-2">🕌</span>
                                    <span class="text-[10px] uppercase tracking-widest text-amber-300 font-extrabold">Khadimul Ma'had</span>
                                </div>
                            @endif
                        </div>
                        <span class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-amber-400 text-emerald-950 flex items-center justify-center text-xs font-black shadow">
                            ✓
                        </span>
                    </div>

                    <div>
                        <h3 class="text-xl font-black text-white">
                            {{ config('pondok.pengasuh_nama', 'Dr. Asep Sunarko, M.Pd.I.') }}
                        </h3>
                        <p class="text-xs font-semibold text-amber-300 mt-0.5">Pengasuh Pondok Pesantren</p>
                        <p class="text-[11px] text-slate-300 mt-1">Pondok Pesantren {{ config('pondok.nama') }}</p>
                    </div>
                </div>

                <!-- Teks Sambutan Pengasuh -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="flex items-center space-x-2">
                        <span class="px-3.5 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-extrabold uppercase tracking-wider">
                            Kalam Pengasuh
                        </span>
                        <span class="text-xs text-emerald-300">• Tholabul 'Ilmi & Khidmah</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-white leading-snug">
                        {{ $profil['sambutan']->judul ?? 'Sambutan Pengasuh Pondok Pesantren' }}
                    </h2>

                    <!-- Kotak Kutipan Sambutan -->
                    <div class="bg-white/10 backdrop-blur-md p-6 sm:p-8 rounded-3xl border border-white/15 text-slate-100 leading-relaxed text-sm sm:text-base space-y-4 shadow-inner">
                        <div class="text-2xl text-amber-400 font-serif leading-none">&ldquo;</div>
                        <x-mobile-expandable-text id="sambutan-text" button-class="text-amber-300 hover:text-amber-200" class="whitespace-pre-line text-slate-200 leading-relaxed">
                            @if(isset($profil['sambutan']) && !str_starts_with($profil['sambutan']->isi, '[ISI:'))
                                {{ $profil['sambutan']->isi }}
                            @else
Assalamu’alaikum Warahmatullahi Wabarakatuh.

Alhamdulillah wa syukrulillah, puji syukur kehadirat Allah SWT yang senantiasa melimpahkan taufiq, inayah, dan hidayah-Nya kepada kita semua. Sholawat serta salam semoga senantiasa tercurahkan kepada baginda Nabi Agung Muhammad SAW, beserta keluarga, sahabat, dan para pengikutnya hingga akhir zaman.

Pondok Pesantren Nadhrotul Ulum didirikan semata-mata karena "nderek dawuh guru" (menjalankan amanah dan titah mulia masyaikh guru) pada tanggal 19 Juli 2024. Pesantren ini hadir dan berfokus murni sebagai *pondok pesantren kitab*—sebuah kawah candradimuka tafaqquh fiddin yang secara istiqomah mengaji, mendalami, dan mengamalkan khazanah kitab-kitab turats salafiyah (kitab kuning).

Sesuai semboyan kami: "Nderek Masyaikh Nyetak Sholihin Sholihat" serta komitmen "Belajar • Mengaji • Mengamalkan", kami berikhtiar mendampingi para santri agar mendalam pemahaman agamanya, kokoh aqidah Ahlussunnah wal Jama'ah an-Nahdliyyah, luhur budi pekertinya, mandiri, dan berjiwa khidmah kepada umat.

Semoga kehadiran website resmi ini dapat menjadi jembatan informasi, silaturrahim, dan syiar keberkahan ilmu bagi para santri, wali santri, dan segenap kaum muslimin.

Wassalamu’alaikum Warahmatullahi Wabarakatuh.
                            @endif
                        </x-mobile-expandable-text>
                        <div class="text-right text-xs text-amber-300 font-serif italic pt-2">
                            &mdash; {{ config('pondok.pengasuh_nama', 'Pengasuh Pondok Pesantren Nadhrotul Ulum') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
