<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $title }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    @if(Auth::user()->isBendahara())
                        Khusus Bendahara: verifikasi permohonan iuran SPP (Syahriyah) dan Sampah santri.
                    @else
                        Khusus Admin: verifikasi iuran Masak harian dan Beras 2 mingguan santri.
                    @endif
                </p>
            </div>
            <div class="flex items-center space-x-2">
                @php
                    $tunaiRoute = Auth::user()->isBendahara() ? route('bendahara.tunai.create') : route('admin.tunai.create');
                @endphp
                <a href="{{ $tunaiRoute }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                    + Catat Pembayaran Tunai (Langsung Lunas)
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Filter Bar -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-3 items-center justify-between">
            @php
                $verifIndexRoute = Auth::user()->isBendahara() ? route('bendahara.verifikasi.index') : route('admin.verifikasi.index');
            @endphp
            <form method="GET" action="{{ $verifIndexRoute }}" class="flex flex-wrap gap-2 w-full sm:w-auto items-center">
                <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                    <option value="menunggu" {{ request('status', 'menunggu') === 'menunggu' ? 'selected' : '' }}>Status: Menunggu</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Status: Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Status: Ditolak</option>
                </select>

                <select name="jenis_iuran_id" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                    <option value="">Semua Jenis Iuran Wewenang</option>
                    @foreach($jenisIuranList as $ji)
                        <option value="{{ $ji->id }}" {{ request('jenis_iuran_id') == $ji->id ? 'selected' : '' }}>
                            {{ $ji->nama }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">
                    Filter
                </button>
            </form>
            <span class="text-xs text-slate-500">Total: {{ $pembayarans->total() }} transaksi</span>
        </div>

        <!-- Tabel Verifikasi -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-left">
                            <th class="py-3.5 px-4">Santri</th>
                            <th class="py-3.5 px-4">Jenis Iuran</th>
                            <th class="py-3.5 px-4">Periode</th>
                            <th class="py-3.5 px-4">Jumlah</th>
                            <th class="py-3.5 px-4">Catatan Santri</th>
                            <th class="py-3.5 px-4">Status Saat Ini</th>
                            <th class="py-3.5 px-4 text-right">Keputusan Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($pembayarans as $p)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-900 block text-sm">{{ $p->santri->nama }}</span>
                                    <span class="text-[11px] text-slate-500">NIS: {{ $p->santri->nis }} • {{ $p->santri->jenis_kelamin_lengkap }} ({{ $p->santri->kamar }})</span>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $p->jenisIuran->nama }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    {{ $p->periode_mulai->format('d/m/Y') }} s/d {{ $p->periode_selesai->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4 font-extrabold text-emerald-900 text-sm whitespace-nowrap">
                                    {{ $p->jumlah_format }}
                                </td>
                                <td class="py-3.5 px-4 max-w-xs text-slate-500">
                                    {{ $p->catatan ?: '-' }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                        {{ $p->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ $p->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : '' }}
                                        {{ $p->status === 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    @php
                                        $verifUpdateRoute = Auth::user()->isBendahara() 
                                            ? route('bendahara.verifikasi.update', $p) 
                                            : route('admin.verifikasi.update', $p);
                                    @endphp

                                    @if($p->status === 'menunggu')
                                        <div class="flex items-center justify-end space-x-2">
                                            <!-- Form Setujui -->
                                            <form method="POST" action="{{ $verifUpdateRoute }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="disetujui">
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs shadow-sm" onclick="return confirm('Setujui pembayaran ini?')">
                                                    ✓ Setujui
                                                </button>
                                            </form>

                                            <!-- Form Tolak dengan Dialog Prompt -->
                                            <button type="button" 
                                                    onclick="tolakPembayaran('{{ $p->id }}', '{{ $p->santri->nama }}')"
                                                    class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-800 font-bold text-xs">
                                                ✕ Tolak
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">
                                            {{ $p->status === 'disetujui' ? 'Sudah disetujui' : 'Ditolak: ' . $p->alasan_tolak }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">Tidak ada transaksi yang perlu diverifikasi pada status ini.</td>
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

    <!-- Hidden Form Modal Penolakan -->
    <div id="modal-tolak" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <h3 class="text-base font-bold text-slate-900" id="modal-title">Tolak Pengajuan Pembayaran</h3>
            <form id="form-tolak" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="ditolak">

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alasan Penolakan (Wajib Diisi)</label>
                    <textarea name="alasan_tolak" id="alasan_tolak" required rows="3" placeholder="Contoh: Bukti transfer belum dikirim / nominal kurang / salah periode..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-red-600"></textarea>
                </div>

                <div class="pt-3 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('modal-tolak').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold">
                        Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function tolakPembayaran(pembayaranId, namaSantri) {
            const form = document.getElementById('form-tolak');
            @if(Auth::user()->isBendahara())
                form.action = `/bendahara/verifikasi/${pembayaranId}`;
            @else
                form.action = `/admin/verifikasi/${pembayaranId}`;
            @endif
            document.getElementById('modal-title').innerText = `Tolak Pembayaran: ${namaSantri}`;
            document.getElementById('modal-tolak').classList.remove('hidden');
        }
    </script>
    @endpush
</x-app-layout>

