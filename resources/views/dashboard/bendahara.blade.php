<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Bendahara</h1>
                <p class="text-xs text-slate-500 mt-0.5">Wewenang verifikasi iuran SPP (Syahriyah) dan Sampah, pencatatan tunai, serta rekapitulasi.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-900 border border-blue-200">
                Bendahara Pondok
            </span>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Statistik Bendahara -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-amber-50 p-6 rounded-2xl border border-amber-200 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs uppercase font-bold text-amber-900">Pengajuan Menunggu</span>
                    <p class="text-3xl font-extrabold text-amber-900 mt-1">{{ $menungguVerifikasi }}</p>
                    <span class="text-xs text-amber-700">Khusus SPP & Sampah</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-200 text-amber-900 flex items-center justify-center font-bold text-xl">
                    ⏳
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs uppercase font-bold text-slate-400">SPP Lunas Bulan Ini</span>
                    <p class="text-2xl font-extrabold text-emerald-800 mt-1">Rp {{ number_format($totalSppBulanIni, 0, ',', '.') }}</p>
                    <span class="text-xs text-slate-500">Bulan {{ now()->translatedFormat('F Y') }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-900 flex items-center justify-center font-bold text-xl">
                    💰
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs uppercase font-bold text-slate-400">Iuran Sampah Bulan Ini</span>
                    <p class="text-2xl font-extrabold text-emerald-800 mt-1">Rp {{ number_format($totalSampahBulanIni, 0, ',', '.') }}</p>
                    <span class="text-xs text-slate-500">Bulan {{ now()->translatedFormat('F Y') }}</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-900 flex items-center justify-center font-bold text-xl">
                    🧹
                </div>
            </div>
        </div>

        <!-- Tombol Aksi Cepat Bendahara -->
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('bendahara.verifikasi.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl font-bold text-white bg-emerald-800 hover:bg-emerald-900 text-sm shadow-sm transition-colors">
                Verifikasi Pengajuan SPP & Sampah ({{ $menungguVerifikasi }})
            </a>
            <a href="{{ route('bendahara.tunai.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl font-bold text-emerald-900 bg-emerald-100 hover:bg-emerald-200 text-sm transition-colors">
                + Catat Pembayaran Tunai (Langsung Lunas)
            </a>
            <a href="{{ route('bendahara.rekap.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 text-sm transition-colors">
                Lihat Rekap & Tunggakan SPP/Sampah
            </a>
        </div>

        <!-- Antrean Pengajuan SPP & Sampah Menunggu -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-lg font-bold text-slate-900">Pengajuan SPP & Sampah yang Menunggu</h2>
                <a href="{{ route('bendahara.verifikasi.index') }}" class="text-xs font-bold text-emerald-800 hover:underline">
                    Buka Halaman Verifikasi Lengkap &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($pengajuanMenunggu as $p)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <span class="font-bold text-slate-900 block">{{ $p->santri->nama }} (NIS: {{ $p->santri->nis }})</span>
                            <span class="text-xs text-slate-500">
                                {{ $p->jenisIuran->nama }} • Periode {{ $p->periode_mulai->format('d/m/Y') }} s/d {{ $p->periode_selesai->format('d/m/Y') }} • {{ $p->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="font-extrabold text-emerald-900">{{ $p->jumlah_format }}</span>
                            <a href="{{ route('bendahara.verifikasi.index') }}" class="px-3 py-1.5 rounded-lg bg-emerald-800 text-white font-semibold text-xs hover:bg-emerald-900">
                                Proses
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-400">Tidak ada pengajuan SPP atau sampah yang sedang menunggu.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

