<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Pembayaran - {{ config('pondok.nama') }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
                font-size: 11pt;
            }
            @page {
                size: A4 landscape;
                margin: 1.5cm;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-4 sm:p-8">

    <!-- Tombol Aksi di Luar Cetak -->
    <div class="no-print max-w-6xl mx-auto mb-6 flex items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center space-x-2">
            <button onclick="window.history.back()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors">
                &larr; Kembali
            </button>
            <span class="text-xs text-slate-500">Pratinjau Dokumen Cetak / Unduh PDF</span>
        </div>
        <div class="flex items-center space-x-3">
            <button onclick="window.print()" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold rounded-xl shadow transition-colors flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak / Simpan sebagai PDF
            </button>
        </div>
    </div>

    <!-- Halaman Kertas Laporan -->
    <div class="max-w-6xl mx-auto bg-white p-8 sm:p-12 shadow-md sm:rounded-2xl border border-slate-200 print:shadow-none print:border-none print:p-0">
        <!-- KOP SURAT RESMI -->
        <div class="flex items-center justify-between border-b-2 border-emerald-950 pb-5 mb-6">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 bg-white p-1 rounded-xl flex items-center justify-center border border-slate-200">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="max-w-full max-h-full object-contain">
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black uppercase tracking-wide text-emerald-950">Pondok Pesantren {{ config('pondok.nama') }}</h1>
                    <p class="text-xs text-slate-600 mt-0.5">{{ config('pondok.alamat') }}</p>
                    <p class="text-[11px] text-slate-500">Kontak Admin: {{ config('pondok.whatsapp_admin') }} | Bendahara: {{ config('pondok.whatsapp_bendahara') }}</p>
                </div>
            </div>
            <div class="text-right text-[11px] text-slate-500">
                <p>Dokumen Laporan Keuangan</p>
                <p class="font-bold text-slate-800">Tanggal: {{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <!-- JUDUL & PARAMETER FILTER -->
        <div class="text-center my-6">
            <h2 class="text-lg font-extrabold uppercase tracking-wider text-slate-900 underline underline-offset-4 decoration-emerald-800">
                Laporan Rekapitulasi Pembayaran Iuran
            </h2>
            <div class="flex flex-wrap justify-center gap-x-4 gap-y-1 text-xs text-slate-600 mt-2">
                <span><strong>Filter Jenis Iuran:</strong> {{ $activeIuran ? $activeIuran->nama : 'Semua Iuran' }}</span>
                <span>•</span>
                <span><strong>Santri:</strong> 
                    @if(request('jenis_kelamin') === 'L') Putra
                    @elseif(request('jenis_kelamin') === 'P') Putri
                    @else Semua (Putra & Putri)
                    @endif
                </span>
                <span>•</span>
                <span><strong>Status:</strong> {{ strtoupper(request('status', 'disetujui (lunas)')) }}</span>
                @if(request('bulan') || request('tahun'))
                    <span>•</span>
                    <span><strong>Periode:</strong> {{ request('bulan') ? \Carbon\Carbon::create(2026, request('bulan'), 1)->translatedFormat('F') : '' }} {{ request('tahun') }}</span>
                @endif
            </div>
        </div>

        <!-- TABEL DATA PEMBAYARAN -->
        <div class="overflow-x-auto mt-6">
            <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 font-bold border-b border-slate-300">
                        <th class="py-2.5 px-2 border-r border-slate-300 text-center w-10">No</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Tgl Verifikasi</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">NIS</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Nama Santri</th>
                        <th class="py-2.5 px-2 border-r border-slate-300 text-center">L/P</th>
                        <th class="py-2.5 px-2 border-r border-slate-300">Kamar</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Jenis Iuran</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Periode</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 text-right">Jumlah / Nominal</th>
                        <th class="py-2.5 px-2 border-r border-slate-300 text-center">Status</th>
                        <th class="py-2.5 px-3">Verifikator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($pembayarans as $index => $item)
                        <tr class="{{ $loop->even ? 'bg-slate-50' : 'bg-white' }}">
                            <td class="py-2 px-2 border-r border-slate-300 text-center">{{ $index + 1 }}</td>
                            <td class="py-2 px-3 border-r border-slate-300 whitespace-nowrap">{{ $item->diverifikasi_pada ? $item->diverifikasi_pada->format('d/m/Y') : '-' }}</td>
                            <td class="py-2 px-3 border-r border-slate-300 font-mono">{{ $item->santri->nis ?? '-' }}</td>
                            <td class="py-2 px-3 border-r border-slate-300 font-bold text-slate-900">{{ $item->santri->nama ?? '-' }}</td>
                            <td class="py-2 px-2 border-r border-slate-300 text-center">{{ $item->santri->jenis_kelamin ?? '-' }}</td>
                            <td class="py-2 px-2 border-r border-slate-300">{{ $item->santri->kamar ?? '-' }}</td>
                            <td class="py-2 px-3 border-r border-slate-300">{{ $item->jenisIuran->nama ?? '-' }}</td>
                            <td class="py-2 px-3 border-r border-slate-300 whitespace-nowrap">
                                {{ $item->periode_mulai ? $item->periode_mulai->format('d/m/y') : '' }}
                                @if($item->periode_selesai) - {{ $item->periode_selesai->format('d/m/y') }} @endif
                            </td>
                            <td class="py-2 px-3 border-r border-slate-300 text-right font-bold">
                                @if(($item->jenisIuran->satuan ?? '') === 'rupiah')
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                @else
                                    {{ (float) $item->jumlah }} kg
                                @endif
                            </td>
                            <td class="py-2 px-2 border-r border-slate-300 text-center uppercase font-bold text-[10px]">
                                {{ $item->status }}
                            </td>
                            <td class="py-2 px-3 text-slate-600 text-[11px]">
                                {{ $item->verifikator->name ?? 'Sistem' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-6 text-center text-slate-400">
                                Tidak ada data pembayaran sesuai kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-emerald-50/50 font-bold border-t-2 border-slate-400 text-slate-900">
                        <td colspan="8" class="py-2.5 px-3 text-right border-r border-slate-300 uppercase tracking-wide">
                            Total Penerimaan Uang Tunai / Syahriyah:
                        </td>
                        <td colspan="3" class="py-2.5 px-3 text-left font-black text-emerald-900">
                            Rp {{ number_format($totalRupiah, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr class="bg-amber-50/50 font-bold border-t border-slate-300 text-slate-900">
                        <td colspan="8" class="py-2.5 px-3 text-right border-r border-slate-300 uppercase tracking-wide">
                            Total Penerimaan Beras:
                        </td>
                        <td colspan="3" class="py-2.5 px-3 text-left font-black text-amber-900">
                            {{ (float) $totalBerasKg }} kg
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TANDA TANGAN PENGESAHAN LAPORAN -->
        <div class="mt-12 pt-6 grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-slate-500 mb-16">Mengetahui,<br><strong class="text-slate-800">Pengasuh Pondok Pesantren</strong></p>
                <p class="font-bold text-slate-900 uppercase underline">[Nama Pengasuh]</p>
                <p class="text-[10px] text-slate-500">Pondok Pesantren {{ config('pondok.nama') }}</p>
            </div>
            <div>
                <p class="text-slate-500 mb-16">Dicetak pada {{ now()->translatedFormat('d F Y') }}<br><strong class="text-slate-800">Bagian Keuangan / Administrasi</strong></p>
                <p class="font-bold text-slate-900 uppercase underline">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-slate-500">Peran: {{ ucfirst(auth()->user()->role) }}</p>
            </div>
        </div>
    </div>

</body>
</html>

