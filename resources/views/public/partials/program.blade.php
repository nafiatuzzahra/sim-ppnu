<section id="program" class="py-20 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-3xl mx-auto space-y-3">
            <span class="text-sm font-bold uppercase tracking-widest text-amber-700">Kurikulum & Pembinaan</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-emerald-950 tracking-tight">
                Program Unggulan Pesantren
            </h2>
            <p class="text-slate-600">
                Pendidikan berkesinambungan menggabungkan tradisi salaf dan pembiasaan akhlak santri.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($programs as $index => $prog)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-900 flex items-center justify-center font-bold text-lg mb-4">
                            0{{ $index + 1 }}
                        </div>
                        <h3 class="font-bold text-slate-900 text-lg mb-2">
                            {{ $prog->nama }}
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $prog->deskripsi }}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs text-emerald-800 font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                        Program Aktif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-slate-500">
                    Belum ada program yang diaktifkan.
                </div>
            @endforelse
        </div>
    </div>
</section>

