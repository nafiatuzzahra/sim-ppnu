<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Rekap Pembayaran & Daftar Tunggakan</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    @if($user->isBendahara())
                        Khusus Bendahara: rekapitulasi iuran SPP dan Sampah.
                    @else
                        Admin & Pengasuh: rekapitulasi seluruh jenis iuran (SPP, Sampah, Masak, Beras).
                    @endif
                </p>
            </div>
            @if($user->isBendahara() || $user->isAdmin())
                @php
                    $catatRoute = $user->isBendahara() ? route('bendahara.tunai.create') : route('admin.tunai.create');
                @endphp
                <a href="{{ $catatRoute }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                    + Catat Pembayaran Tunai
                </a>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8" x-data="{ tab: 'rekap' }">
        <!-- Tab Navigasi -->
        <div class="flex space-x-2 border-b border-slate-200 pb-2">
            <button @click="tab = 'rekap'" 
                    :class="tab === 'rekap' ? 'bg-emerald-800 text-white' : 'bg-white text-slate-700 hover:bg-slate-100'"
                    class="px-5 py-2 rounded-xl text-xs font-bold transition-colors shadow-sm">
                Rekap Pembayaran Lunas
            </button>
            <button @click="tab = 'tunggakan'" 
                    :class="tab === 'tunggakan' ? 'bg-amber-600 text-white' : 'bg-white text-slate-700 hover:bg-slate-100'"
                    class="px-5 py-2 rounded-xl text-xs font-bold transition-colors shadow-sm">
                Daftar Tunggakan Periode Berjalan (Bulan Ini)
            </button>
        </div>

        <!-- 1. TAB REKAPITULASI PEMBAYARAN -->
        <div x-show="tab === 'rekap'" class="space-y-6">
            <!-- Filter Bar & Export Actions -->
            @php
                $rekapRoute = $user->isBendahara() 
                    ? route('bendahara.rekap.index') 
                    : ($user->isPengasuh() ? route('pengasuh.rekap.index') : route('admin.rekap.index'));

                $exportExcelRoute = $user->isBendahara() 
                    ? route('bendahara.rekap.export.excel', request()->query()) 
                    : ($user->isPengasuh() ? route('pengasuh.rekap.export.excel', request()->query()) : route('admin.rekap.export.excel', request()->query()));

                $exportPdfRoute = $user->isBendahara() 
                    ? route('bendahara.rekap.export.pdf', request()->query()) 
                    : ($user->isPengasuh() ? route('pengasuh.rekap.export.pdf', request()->query()) : route('admin.rekap.export.pdf', request()->query()));
            @endphp
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <form method="GET" action="{{ $rekapRoute }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Filter Santri Putra / Putri</label>
                        <select name="jenis_kelamin" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                            <option value="">Semua (Putra & Putri)</option>
                            <option value="L" {{ request('jenis_kelamin') === 'L' ? 'selected' : '' }}>Santri Putra</option>
                            <option value="P" {{ request('jenis_kelamin') === 'P' ? 'selected' : '' }}>Santri Putri</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Jenis Iuran</label>
                        <select name="jenis_iuran_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                            <option value="">Semua Iuran</option>
                            @foreach($jenisIuranFilter as $jif)
                                <option value="{{ $jif->id }}" {{ request('jenis_iuran_id') == $jif->id ? 'selected' : '' }}>
                                    {{ $jif->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Bulan</label>
                        <select name="bulan" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                            <option value="">Semua Bulan</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Tahun</label>
                        <input type="number" name="tahun" value="{{ request('tahun', date('Y')) }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition-colors">
                            Terapkan
                        </button>
                        @if(request()->hasAny(['jenis_kelamin', 'jenis_iuran_id', 'bulan', 'tahun']))
                            <a href="{{ $rekapRoute }}" class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold text-center transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Tombol Export Excel & PDF -->
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs text-slate-500 font-medium">
                        Menampilkan data pembayaran lunas sesuai filter yang dipilih.
                    </span>
                    <div class="flex items-center space-x-2">
                        <a href="{{ $exportExcelRoute }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-emerald-50 border border-emerald-300 hover:bg-emerald-100 text-emerald-900 text-xs font-bold transition-colors shadow-sm">
                            <svg class="w-4 h-4 mr-1.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Export Excel (.csv)
                        </a>
                        <a href="{{ $exportPdfRoute }}" target="_blank" class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-amber-50 border border-amber-300 hover:bg-amber-100 text-amber-900 text-xs font-bold transition-colors shadow-sm">
                            <svg class="w-4 h-4 mr-1.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak / Simpan PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tabel Rekap -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-left">
                                <th class="py-3.5 px-4">Santri</th>
                                <th class="py-3.5 px-4">Jenis Iuran</th>
                                <th class="py-3.5 px-4">Periode</th>
                                <th class="py-3.5 px-4">Jumlah</th>
                                <th class="py-3.5 px-4">Tipe</th>
                                <th class="py-3.5 px-4">Diverifikasi Oleh</th>
                                <th class="py-3.5 px-4">Waktu Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($pembayarans as $p)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-slate-900 block text-sm">{{ $p->santri->nama }}</span>
                                        <span class="text-[11px] text-slate-400">
                                            NIS: {{ $p->santri->nis }} • {{ $p->santri->jenis_kelamin === 'L' ? 'Putra' : 'Putri' }} • Kamar {{ $p->santri->kamar ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-800">
                                        {{ $p->jenisIuran->nama }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        {{ $p->periode_mulai->format('d/m/Y') }}
                                        @if($p->periode_selesai)
                                            - {{ $p->periode_selesai->format('d/m/Y') }}
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-slate-900">
                                        @if($p->jenisIuran->satuan === 'rupiah')
                                            Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                        @else
                                            {{ (float) $p->jumlah }} kg
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $p->catatan && str_contains(strtolower($p->catatan), 'tunai') ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ $p->catatan && str_contains(strtolower($p->catatan), 'tunai') ? 'Tunai' : 'Online / WA' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        {{ $p->verifikator->name ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-500 text-[11px]">
                                        {{ $p->diverifikasi_pada ? $p->diverifikasi_pada->format('d/m/Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        Belum ada riwayat pembayaran yang disetujui sesuai filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($pembayarans->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $pembayarans->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- 2. TAB DAFTAR TUNGGAKAN -->
        <div x-show="tab === 'tunggakan'" class="space-y-6">
            <div class="bg-amber-50 border border-amber-200 p-4 rounded-2xl flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-amber-900">Tunggakan Iuran Periode Bulan Ini ({{ now()->translatedFormat('F Y') }})</h3>
                    <p class="text-xs text-amber-700 mt-0.5">Menampilkan santri aktif yang belum melunasi iuran wajib bulanan pada periode berjalan.</p>
                </div>
                <span class="px-3 py-1 bg-amber-200 text-amber-900 rounded-xl text-xs font-extrabold">
                    {{ now()->translatedFormat('F Y') }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($tunggakanSantri as $iuranId => $data)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
                        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                            <div>
                                <h4 class="font-bold text-slate-900 text-base">{{ $data['iuran']->nama }}</h4>
                                <span class="text-xs font-semibold text-emerald-800">
                                    Tagihan: Rp {{ number_format($data['iuran']->nominal, 0, ',', '.') }} / bulan
                                </span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-red-100 text-red-800 border border-red-200">
                                {{ $data['santris']->count() }} Santri Belum Bayar
                            </span>
                        </div>

                        <div class="p-5 max-h-96 overflow-y-auto divide-y divide-slate-100">
                            @forelse($data['santris'] as $s)
                                <div class="py-2.5 flex items-center justify-between">
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs">{{ $s->nama }}</p>
                                        <p class="text-[10px] text-slate-400">NIS: {{ $s->nis }} • Kamar: {{ $s->kamar ?? '-' }} • Wali: {{ $s->nama_wali }}</p>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $s->jenis_kelamin === 'L' ? 'bg-sky-100 text-sky-800' : 'bg-pink-100 text-pink-800' }}">
                                        {{ $s->jenis_kelamin === 'L' ? 'Putra' : 'Putri' }}
                                    </span>
                                </div>
                            @empty
                                <div class="py-8 text-center text-xs text-emerald-700 font-bold">
                                    Alhamdulillah, semua santri sudah melunasi iuran ini untuk bulan sekarang!
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
