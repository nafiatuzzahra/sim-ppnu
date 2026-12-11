<section id="profil" class="py-24 bg-slate-50 border-t border-slate-200 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        
        <!-- Header Section -->
        <div class="text-center max-w-3xl mx-auto space-y-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest text-amber-800 bg-amber-100 border border-amber-200">
                Mengenal Lebih Dekat
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-emerald-950 tracking-tight">
                Profil & Falsafah Pesantren
            </h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Fondasi nilai luhur, sejarah perjuangan, dan visi dakwah Pondok Pesantren {{ config('pondok.nama') }}.
            </p>
        </div>

        <!-- Sejarah Card -->
        <div id="sejarah" class="bg-white rounded-3xl p-8 sm:p-12 shadow-sm border border-slate-200/90 hover:border-emerald-300 transition-colors">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-900 flex items-center justify-center font-bold text-xl border border-amber-200 shadow-2xs">
                    📜
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-900">
                        {{ $profil['sejarah']->judul ?? 'Sejarah Berdirinya Pondok Pesantren' }}
                    </h3>
                    <p class="text-xs text-slate-400">Tonggak perjuangan dan perkembangan pesantren</p>
                </div>
            </div>
            <x-mobile-expandable-text id="sejarah-text" class="rounded-2xl border border-slate-200/70 bg-slate-50/60 p-6 text-sm leading-relaxed text-slate-700 sm:p-8 sm:text-base whitespace-pre-line">
                @if(isset($profil['sejarah']) && !str_starts_with($profil['sejarah']->isi, '[ISI:'))
                    {{ $profil['sejarah']->isi }}
                @else
Pondok Pesantren Nadhrotul Ulum resmi berdiri pada tanggal 19 Juli 2024. Pendirian pesantren ini berlandaskan niat suci dalam "nderek dawuh guru"—menunaikan amanah serta arahan langsung masyaikh guru mulia untuk mendirikan wadah tholabul 'ilmi yang murni berfokus pada pengkajian kitab kuning (pondok pesantren kitab).

Sebagai pondok kitab, sistem kurikulum di Pondok Pesantren Nadhrotul Ulum disusun secara bertahap dan berjenjang, terdiri dari Kelas Miah (kajian dasar gramatika, adab, tarikh, hadits, dan tasawuf) hingga Kelas Alfiyah (kajian mendalam nadhom Alfiyah Ibnu Malik dan Syarah Ibnu 'Aqil). Di samping itu, seluruh santri lintas jenjang mengikuti majelis pengajian sentral Tafsir Jalalain dan Fathul Mu'in yang dibimbing langsung oleh Pengasuh, Dr. Asep Sunarko, M.Pd.I.

Dengan memadukan tradisi keilmuan salaf (sorogan, bandongan, mudzakarah), keteladanan riyadhah tirakat, pembacaan Qosidah Burdah, hingga penyaluran potensi santri melalui ajang mingguan 'NU Got Talent', Pondok Pesantren Nadhrotul Ulum terus berikhtiar istiqomah menjaga kemurnian sanad keilmuan para masyaikh dalam mencetak generasi santri yang sholih dan sholihat.
                @endif
            </x-mobile-expandable-text>
        </div>

        <!-- Visi & Misi Grid -->
        <div id="visi-misi" class="space-y-6">
            <div class="border-b border-slate-200/80 pb-3">
                <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-900">Landasan Nilai</span>
                <h3 class="text-2xl font-black text-slate-900">Visi dan Misi Pesantren</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Visi -->
                <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-sm border border-emerald-900/10 flex flex-col justify-between hover:border-emerald-500 transition-colors">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-900">Visi Utama</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-black text-emerald-950">
                            {{ $profil['visi']->judul ?? 'Visi Pondok Pesantren' }}
                        </h3>
                        <div class="text-slate-700 leading-relaxed text-sm sm:text-base bg-emerald-50/40 p-6 rounded-2xl border border-emerald-100">
                            @if(isset($profil['visi']) && !str_starts_with($profil['visi']->isi, '[ISI:'))
                                {{ $profil['visi']->isi }}
                            @else
Terwujudnya generasi santri yang berakhlakul karimah, berilmu amaliah, beramal ilmiah, unggul dalam pengkajian kitab kuning salafiyah, mandiri, serta istiqomah nderek tuntunan masyaikh salafus sholih.
                            @endif
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center text-xs text-emerald-800 font-semibold">
                        <svg class="w-4 h-4 mr-1.5 text-emerald-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Arah dan Cita-Cita Luhur Pesantren
                    </div>
                </div>

                <!-- Misi -->
                <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-sm border border-amber-900/10 flex flex-col justify-between hover:border-amber-500 transition-colors">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                            <span class="text-xs font-extrabold uppercase tracking-widest text-amber-900">Misi Dakwah</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-black text-slate-900">
                            {{ $profil['misi']->judul ?? 'Misi Pondok Pesantren' }}
                        </h3>
                        <x-mobile-expandable-text id="misi-text" class="rounded-2xl border border-amber-100 bg-amber-50/40 p-6 text-sm leading-relaxed text-slate-700 sm:text-base whitespace-pre-line">
                            @if(isset($profil['misi']) && !str_starts_with($profil['misi']->isi, '[ISI:'))
                                {{ $profil['misi']->isi }}
                            @else
1. Menyelenggarakan pendidikan pesantren salafiyah berbasis kajian kitab turats (kitab kuning) yang berkesinambungan dan bersanad mu'tabar.
2. Menanamkan adab, akhlaqul karimah, keteladanan ibadah, dan kecintaan kepada Al-Qur'an serta Sunnah Rasulullah SAW.
3. Membentuk karakter santri yang mandiri, disiplin, bertanggung jawab, dan memiliki jiwa khidmah kepada agama dan masyarakat.
4. Menjalin sinergi erat antara pesantren, wali santri, dan masyarakat dalam mencetak generasi sholih dan sholihat.
                            @endif
                        </x-mobile-expandable-text>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center text-xs text-amber-800 font-semibold">
                        <svg class="w-4 h-4 mr-1.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Langkah Strategis Pembinaan Santri
                    </div>
                </div>
            </div>
        </div>

        <!-- Arti Nama Nadhrotul Ulum -->
        <div id="arti-nama" class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-950 text-white rounded-3xl p-8 sm:p-12 shadow-xl border border-emerald-800 relative overflow-hidden">
            <!-- Ornamen Cahaya Lembut -->
            <div class="absolute -right-16 -top-16 w-72 h-72 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center relative z-10">
                <div class="lg:col-span-4 text-center lg:text-left space-y-3">
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-[11px] font-bold uppercase tracking-widest text-amber-300">
                        Makna &amp; Filosofi
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-black text-white leading-snug">
                        {{ $profil['arti_nama']->judul ?? 'Arti dan Makna Nama Nadhrotul Ulum' }}
                    </h3>
                    <div class="text-4xl sm:text-5xl font-serif text-amber-400 py-3 tracking-wide leading-relaxed">
                        نَضْرَةُ العُلُوم
                    </div>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Cahaya Kesegaran Khazanah Ilmu-Ilmu Agama
                    </p>
                </div>

                <div class="lg:col-span-8 rounded-2xl border border-white/15 bg-white/10 p-6 sm:p-8 backdrop-blur-md shadow-inner">
                    <x-mobile-expandable-text id="arti-nama-text" button-class="text-amber-300 hover:text-amber-200" class="text-sm sm:text-base leading-relaxed text-slate-100 whitespace-pre-line">
                        @if(isset($profil['arti_nama']) && !str_starts_with($profil['arti_nama']->isi, '[ISI:'))
                            {{ $profil['arti_nama']->isi }}
                        @else
Nama "Nadhrotul Ulum" (نَضْرَةُ العُلُوم) berakar dari dua kata bermakna agung:

1. Nadhrah (نَضْرَة): Mengandung makna kesegaran, keindahan, keceriaan, dan cahaya keberkahan, sebagaimana doa Rasulullah SAW: "Nadh-dharallaahu imra-an sami'a maqoolatii fawa'aaha..." (Semoga Allah memberikan cahaya kesegaran bagi orang yang mendengar sabdaku lalu memahaminya dan menyampaikannya).

2. Al-'Ulum (العُلُوم): Jamak dari kata 'Ilm', mencerminkan khazanah ilmu-ilmu keislaman yang luas dan bersumber dari wahyu Ilahi, mencakup Fiqih, Nahwu Shorof, Hadits, Tafsir, Aqidah, dan Tasawuf.

Filosofi ini menaruh harapan luhur agar setiap santri yang menuntut ilmu di pesantren ini dianugerahi cahaya pandangan ilmu yang jernih, memancarkan kesejukan akhlak di tengah umat, serta senantiasa meraih keberkahan para masyaikh.
                        @endif
                    </x-mobile-expandable-text>
                </div>
            </div>
        </div>

    </div>
</section>
