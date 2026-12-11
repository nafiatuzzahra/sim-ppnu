<section id="fasilitas" class="py-24 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest text-emerald-900 bg-emerald-100 border border-emerald-200">
                Lingkungan & Keseharian
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-emerald-950 tracking-tight">
                {{ $profil['fasilitas_kegiatan']->judul ?? 'Fasilitas Pesantren' }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Mendukung kenyamanan tholabul 'ilmi, ibadah berjamaah, dan kemandirian santri putra dan santri putri.
            </p>
        </div>

        <!-- Grid 6 Fasilitas Utama -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-slate-50 hover:bg-emerald-50/60 p-5 rounded-2xl border border-slate-200/80 text-center transition-colors">
                <span class="text-3xl block mb-2">🕌</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900">Masjid Jami'</h4>
                <p class="text-[11px] text-slate-500 mt-1">Pusat Sholat Berjamaah & Wetonan</p>
            </div>
            <div class="bg-slate-50 hover:bg-emerald-50/60 p-5 rounded-2xl border border-slate-200/80 text-center transition-colors">
                <span class="text-3xl block mb-2">🏢</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900">Asrama Santri</h4>
                <p class="text-[11px] text-slate-500 mt-1">Putra & Putri Terpisah Asri</p>
            </div>
            <div class="bg-slate-50 hover:bg-emerald-50/60 p-5 rounded-2xl border border-slate-200/80 text-center transition-colors">
                <span class="text-3xl block mb-2">🏫</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900">Majelis Kitab</h4>
                <p class="text-[11px] text-slate-500 mt-1">Ruang Kelas Miah & Alfiyah</p>
            </div>
            <div class="bg-slate-50 hover:bg-emerald-50/60 p-5 rounded-2xl border border-slate-200/80 text-center transition-colors">
                <span class="text-3xl block mb-2">🍳</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900">Dapur Mandiri</h4>
                <p class="text-[11px] text-slate-500 mt-1">Piket Masak & Khidmah Makan</p>
            </div>
            <div class="bg-slate-50 hover:bg-emerald-50/60 p-5 rounded-2xl border border-slate-200/80 text-center transition-colors">
                <span class="text-3xl block mb-2">📚</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900">Perpustakaan</h4>
                <p class="text-[11px] text-slate-500 mt-1">Maktabah Kitab Kuning & Turats</p>
            </div>
            <div class="bg-slate-50 hover:bg-emerald-50/60 p-5 rounded-2xl border border-slate-200/80 text-center transition-colors">
                <span class="text-3xl block mb-2">⚽</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900">Area Olahraga</h4>
                <p class="text-[11px] text-slate-500 mt-1">Kebugaran & Ro'an Bersih</p>
            </div>
        </div>

    </div>
</section>
