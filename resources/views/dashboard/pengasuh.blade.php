<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Pengasuh</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pantau perkembangan santri, profil pesantren, kurikulum program, dan rekapitulasi iuran.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200">
                Pengasuh Pesantren (Pemantau)
            </span>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Total Santri</span>
                <p class="text-3xl font-extrabold text-emerald-950 mt-1">{{ $totalSantri }}</p>
                <span class="text-xs text-slate-500">{{ $totalSantriPutra }} Putra • {{ $totalSantriPutri }} Putri</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Program Aktif</span>
                <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalProgram }}</p>
                <span class="text-xs text-emerald-700 font-semibold">Kurikulum Berjalan</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Total Iuran Tunai/Rupiah</span>
                <p class="text-2xl font-extrabold text-emerald-800 mt-1">Rp {{ number_format($totalDisetujuiRupiah, 0, ',', '.') }}</p>
                <span class="text-xs text-slate-500">Lunas Disetujui</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-xs uppercase font-bold text-slate-400">Total Iuran Beras</span>
                <p class="text-3xl font-extrabold text-amber-800 mt-1">{{ (float) $totalDisetujuiBerasKg }} kg</p>
                <span class="text-xs text-slate-500">Tercatat Dapur</span>
            </div>
        </div>

        <!-- Menu Pengasuh (Pemantauan) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-lg mb-2">Profil & Sambutan Pondok</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Pantau sambutan resmi, visi, misi, filosofi nama, sejarah, dan informasi pendaftaran santri baru yang tampil di website profil utama.
                    </p>
                </div>
                <a href="{{ route('pengasuh.profil.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors">
                    Pantau Profil Pondok &rarr;
                </a>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-lg mb-2">Kurikulum & Program Pondok</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Pantau daftar program pengajian, tahfidz, dan pembinaan santri yang tengah aktif berjalan di pesantren.
                    </p>
                </div>
                <a href="{{ route('pengasuh.programs.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 transition-colors">
                    Pantau Program &rarr;
                </a>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-lg mb-2">Rekapitulasi Iuran</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Pantau penerimaan SPP, sampah, masak, dan beras per periode, dengan filter santri serta fitur unduh laporan Excel dan PDF.
                    </p>
                </div>
                <a href="{{ route('pengasuh.rekap.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold text-emerald-900 bg-emerald-100 hover:bg-emerald-200 transition-colors">
                    Buka Rekap Pembayaran &rarr;
                </a>
            </div>
        </div>

        <!-- Tabel Pembayaran Terkini -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-900 text-base mb-4">Catatan Pembayaran Terakhir Disetujui</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold uppercase text-left">
                            <th class="py-3 px-4">Santri</th>
                            <th class="py-3 px-4">Jenis Iuran</th>
                            <th class="py-3 px-4">Periode</th>
                            <th class="py-3 px-4">Jumlah</th>
                            <th class="py-3 px-4">Verifikator</th>
                            <th class="py-3 px-4">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($pembayaranTerbaru as $pb)
                            <tr>
                                <td class="py-3 px-4 font-bold text-slate-900">{{ $pb->santri->nama }}</td>
                                <td class="py-3 px-4">{{ $pb->jenisIuran->nama }}</td>
                                <td class="py-3 px-4">{{ $pb->periode_mulai->format('d/m/Y') }}</td>
                                <td class="py-3 px-4 font-semibold">
                                    {{ $pb->jenisIuran->satuan === 'rupiah' ? 'Rp ' . number_format($pb->jumlah, 0, ',', '.') : (float) $pb->jumlah . ' kg' }}
                                </td>
                                <td class="py-3 px-4 text-slate-500">{{ $pb->verifikator->name ?? '-' }}</td>
                                <td class="py-3 px-4 text-slate-400">{{ $pb->diverifikasi_pada ? $pb->diverifikasi_pada->diffForHumans() : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">Belum ada transaksi disetujui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
