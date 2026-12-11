<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Pembayaran Iuran</h1>
                <p class="text-xs text-slate-500 mt-0.5">Catatan seluruh pengajuan iuran SPP, sampah, masak, dan beras Anda.</p>
            </div>
            <a href="{{ route('santri.bayar.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                + Ajukan Pembayaran Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-left">
                            <th class="py-3.5 px-4">Tanggal Pengajuan</th>
                            <th class="py-3.5 px-4">Jenis Iuran</th>
                            <th class="py-3.5 px-4">Periode</th>
                            <th class="py-3.5 px-4">Jumlah</th>
                            <th class="py-3.5 px-4">Tipe Bayar</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Keterangan / Verifikator</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($pembayarans as $p)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-500">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 text-sm">{{ $p->jenisIuran->nama }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">{{ $p->periode_mulai->format('d/m/Y') }} s/d {{ $p->periode_selesai->format('d/m/Y') }}</td>
                                <td class="py-3.5 px-4 font-bold text-emerald-900">{{ $p->jumlah_format }}</td>
                                <td class="py-3.5 px-4 uppercase text-[10px] font-semibold text-slate-500">{{ $p->tipe_pembayaran }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                        {{ $p->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ $p->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : '' }}
                                        {{ $p->status === 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 max-w-xs">
                                    @if($p->status === 'ditolak' && $p->alasan_tolak)
                                        <span class="text-red-600 font-semibold block">Ditolak: {{ $p->alasan_tolak }}</span>
                                    @elseif($p->status === 'disetujui')
                                        <span class="text-slate-500 text-[11px] block">Diverifikasi oleh: {{ $p->verifikator?->name ?? 'Pengurus' }}</span>
                                    @else
                                        <span class="text-slate-400 italic">Menunggu konfirmasi penyetuju</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                                    @if($p->status === 'menunggu')
                                        @php
                                            $waTujuan = $p->jenisIuran->penyetuju === 'bendahara' 
                                                ? config('pondok.wa_bendahara') 
                                                : config('pondok.wa_admin');
                                            $pesanWa = "Assalamu'alaikum, saya {$santri->nama} (NIS: {$santri->nis}) mengajukan pembayaran {$p->jenisIuran->nama} periode {$p->periode_mulai->format('d/m/Y')} s/d {$p->periode_selesai->format('d/m/Y')} sejumlah {$p->jumlah_format}. Mohon diverifikasi.";
                                        @endphp
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waTujuan) }}?text={{ urlencode($pesanWa) }}" target="_blank" class="px-2.5 py-1 rounded bg-emerald-100 text-emerald-900 font-bold text-xs hover:bg-emerald-200">
                                            Kirim Bukti WA
                                        </a>
                                    @elseif($p->status === 'ditolak')
                                        <a href="{{ route('santri.bayar.create') }}" class="px-2.5 py-1 rounded bg-amber-500 text-white font-bold text-xs hover:bg-amber-600">
                                            Ajukan Ulang
                                        </a>
                                    @else
                                        <span class="text-emerald-700 font-bold">✓ Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-400">Belum ada catatan riwayat pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $pembayarans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

