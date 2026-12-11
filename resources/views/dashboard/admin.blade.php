<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Administrator</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola penuh profil website, program pesantren, master santri, asatidz, berita, iuran, serta verifikasi masak & beras.</p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-900 border border-purple-200">
                    Administrator (Pengelola Penuh)
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Statistik Master Data -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Total Santri</span>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalSantri }}</p>
                <span class="text-[11px] text-slate-500">{{ $totalSantriPutra }} Putra • {{ $totalSantriPutri }} Putri</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Dewan Asatidz</span>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalAsatidz }}</p>
                <span class="text-[11px] text-emerald-700 font-semibold">Tercatat</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Warta Berita</span>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalBerita }}</p>
                <span class="text-[11px] text-slate-500">Publikasi</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Program Pondok</span>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalProgram }}</p>
                <span class="text-[11px] text-emerald-700 font-semibold">Kurikulum</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Piket Hari Ini</span>
                <p class="text-3xl font-extrabold text-emerald-800 mt-1">{{ $piketHariIni->count() }}</p>
                <span class="text-[11px] text-slate-500">Santri Bertugas</span>
            </div>
            <div class="bg-amber-50 p-5 rounded-2xl border border-amber-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-amber-900">Perlu Verifikasi</span>
                <p class="text-3xl font-extrabold text-amber-900 mt-1">{{ $menungguVerifikasi }}</p>
                <span class="text-[11px] text-amber-700 font-semibold">Masak & Beras</span>
            </div>
        </div>

        <!-- PENGELOLAAN KONTEN & PROFIL PONDOK (Peralihan Hak Kelola dari Pengasuh ke Admin) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-emerald-200/80 shadow-sm flex flex-col justify-between hover:border-emerald-500 transition-colors">
                <div>
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="p-1.5 rounded-lg bg-emerald-100 text-emerald-900 text-base">🏛️</span>
                        <h3 class="font-bold text-slate-900 text-lg">Profil dan Sambutan Website Pondok</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Kelola dan sunting teks resmi sambutan pengasuh, visi, misi, filosofi arti nama, sejarah pondok, fasilitas kegiatan, dan petunjuk pendaftaran santri baru yang tampil di website profil utama.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">{{ $totalProfil ?? 8 }} Bagian Konten</span>
                    <a href="{{ route('admin.profil.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors shadow-sm">
                        Kelola Profil Pondok &rarr;
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-emerald-200/80 shadow-sm flex flex-col justify-between hover:border-emerald-500 transition-colors">
                <div>
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="p-1.5 rounded-lg bg-emerald-100 text-emerald-900 text-base">📖</span>
                        <h3 class="font-bold text-slate-900 text-lg">Kurikulum dan Program Pondok</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Kelola program pengajian kitab kuning, tahfidzul quran, dan pembinaan santri. Anda dapat menambah, mengubah nama/deskripsi, atau mengaktifkan program baru kapan pun tanpa edit kode.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">{{ $totalProgram }} Program Aktif</span>
                    <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors shadow-sm">
                        Kelola Program Pondok &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Verifikasi & Pengajuan Masak/Beras -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-bold text-slate-900">Pengajuan Iuran (Masak & Beras)</h2>
                    <a href="{{ route('admin.verifikasi.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($pembayaranTerbaru as $p)
                        <div class="py-3 flex items-center justify-between text-sm">
                            <div>
                                <span class="font-bold text-slate-800 block">{{ $p->santri->nama }} ({{ $p->santri->jenis_kelamin_lengkap }})</span>
                                <span class="text-xs text-slate-500">{{ $p->jenisIuran->nama }} • {{ $p->periode_mulai->format('d/m/Y') }} s/d {{ $p->periode_selesai->format('d/m/Y') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-slate-900 block">{{ $p->jumlah_format }}</span>
                                <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold uppercase
                                    {{ $p->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $p->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $p->status === 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $p->status }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-slate-400 text-center">Belum ada pengajuan pembayaran terbaru.</p>
                    @endforelse
                </div>
            </div>

            <!-- Santri Piket Hari Ini -->
            <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-lg font-bold text-slate-900">Jadwal Piket Hari Ini</h2>
                    <a href="{{ route('admin.jadwal-piket.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">
                        Kelola Jadwal &rarr;
                    </a>
                </div>

                <div class="space-y-2">
                    @forelse($piketHariIni as $piket)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-slate-800 block text-sm">{{ $piket->santri->nama }}</span>
                                <span class="text-slate-500">{{ $piket->keterangan }}</span>
                            </div>
                            <span class="px-2 py-1 rounded bg-emerald-100 text-emerald-900 font-bold uppercase">
                                {{ $piket->santri->jenis_kelamin_lengkap }}
                            </span>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-slate-400 text-center">Tidak ada jadwal piket yang dicatat untuk hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Menu Pintas Akses Admin -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Akses Cepat Pengelolaan</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <a href="{{ route('admin.profil.index') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-200 text-center transition-colors">
                    <span class="block text-2xl mb-1">🏛️</span>
                    <span class="text-xs font-bold text-slate-800">Profil Pondok</span>
                </a>
                <a href="{{ route('admin.programs.index') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-200 text-center transition-colors">
                    <span class="block text-2xl mb-1">📖</span>
                    <span class="text-xs font-bold text-slate-800">Program</span>
                </a>
                <a href="{{ route('admin.santris.index') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-200 text-center transition-colors">
                    <span class="block text-2xl mb-1">👥</span>
                    <span class="text-xs font-bold text-slate-800">Data Santri</span>
                </a>
                <a href="{{ route('admin.jadwal-piket.index') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-200 text-center transition-colors">
                    <span class="block text-2xl mb-1">📅</span>
                    <span class="text-xs font-bold text-slate-800">Jadwal Piket</span>
                </a>
                <a href="{{ route('admin.verifikasi.index') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-200 text-center transition-colors">
                    <span class="block text-2xl mb-1">⚖️</span>
                    <span class="text-xs font-bold text-slate-800">Verifikasi Iuran</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-200 text-center transition-colors">
                    <span class="block text-2xl mb-1">🔑</span>
                    <span class="text-xs font-bold text-slate-800">Kelola Pengguna</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
