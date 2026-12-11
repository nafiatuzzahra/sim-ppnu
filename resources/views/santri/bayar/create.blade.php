<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('santri.dashboard') }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Ajukan Pembayaran Iuran</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950">
                <strong>Alur Pembayaran:</strong> Pilih jenis iuran dan periode pembayaran. Setelah mengirim pengajuan, Anda akan diarahkan ke tombol <strong>"Kirim Bukti via WhatsApp"</strong> untuk konfirmasi bukti bayar langsung ke nomor pengurus.
            </div>

            <form method="POST" action="{{ route('santri.bayar.store') }}" class="space-y-5" id="form-pembayaran">
                @csrf

                <!-- Pilih Jenis Iuran -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Pilih Jenis Iuran</label>
                    <select name="jenis_iuran_id" id="jenis_iuran_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700" onchange="updateFormIuran()">
                        <option value="">-- Pilih Jenis Iuran --</option>
                        @foreach($jenisIurans as $ji)
                            <option value="{{ $ji->id }}" 
                                    data-nominal="{{ (float) $ji->nominal }}"
                                    data-satuan="{{ $ji->satuan }}"
                                    data-periode="{{ $ji->periode }}"
                                    data-penyetuju="{{ $ji->penyetuju }}"
                                    {{ old('jenis_iuran_id') == $ji->id ? 'selected' : '' }}>
                                {{ $ji->nama }} ({{ $ji->nominal_format }} - {{ ucfirst($ji->periode) }})
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_iuran_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Rentang Periode -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1" id="label-mulai">Periode Mulai</label>
                        <input type="date" name="periode_mulai" id="periode_mulai" value="{{ old('periode_mulai', now()->toDateString()) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700" onchange="hitungTotal()">
                        @error('periode_mulai') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1" id="label-selesai">Periode Selesai</label>
                        <input type="date" name="periode_selesai" id="periode_selesai" value="{{ old('periode_selesai', now()->toDateString()) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700" onchange="hitungTotal()">
                        @error('periode_selesai') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Box Estimasi Jumlah yang Harus Dibayar -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs uppercase font-bold text-slate-500 block">Total Jumlah Pembayaran</span>
                        <span class="text-xs text-slate-400" id="keterangan-hitung">Pilih jenis iuran & tanggal</span>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-extrabold text-emerald-900" id="display-total">-</span>
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan" rows="2" placeholder="Contoh: Titip lewat ustadz / transfer bank..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">{{ old('catatan') }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('santri.dashboard') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-md transition-all">
                        Kirim Pengajuan Iuran &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function updateFormIuran() {
            const select = document.getElementById('jenis_iuran_id');
            const selectedOpt = select.options[select.selectedIndex];
            
            if (!selectedOpt || !selectedOpt.dataset.periode) {
                hitungTotal();
                return;
            }

            const periode = selectedOpt.dataset.periode;
            const mulaiInput = document.getElementById('periode_mulai');
            const selesaiInput = document.getElementById('periode_selesai');

            const now = new Date();
            const y = now.getFullYear();
            const m = String(now.getMonth() + 1).padStart(2, '0');

            if (periode === 'bulanan') {
                // Set default awal dan akhir bulan berjalan
                const lastDay = new Date(y, now.getMonth() + 1, 0).getDate();
                mulaiInput.value = `${y}-${m}-01`;
                selesaiInput.value = `${y}-${m}-${lastDay}`;
            } else if (periode === '2mingguan') {
                // Set default 14 hari
                mulaiInput.value = `${y}-${m}-${String(now.getDate()).padStart(2, '0')}`;
                const next2w = new Date(now.getTime() + 13 * 24 * 60 * 60 * 1000);
                const nextY = next2w.getFullYear();
                const nextM = String(next2w.getMonth() + 1).padStart(2, '0');
                const nextD = String(next2w.getDate()).padStart(2, '0');
                selesaiInput.value = `${nextY}-${nextM}-${nextD}`;
            }

            hitungTotal();
        }

        function hitungTotal() {
            const select = document.getElementById('jenis_iuran_id');
            const selectedOpt = select.options[select.selectedIndex];
            const displayTotal = document.getElementById('display-total');
            const ketHitung = document.getElementById('keterangan-hitung');

            if (!selectedOpt || !selectedOpt.value) {
                displayTotal.innerText = '-';
                ketHitung.innerText = 'Pilih jenis iuran & tanggal';
                return;
            }

            const nominal = parseFloat(selectedOpt.dataset.nominal);
            const satuan = selectedOpt.dataset.satuan;
            const periode = selectedOpt.dataset.periode;

            const tglMulai = new Date(document.getElementById('periode_mulai').value);
            const tglSelesai = new Date(document.getElementById('periode_selesai').value);

            if (periode === 'harian') {
                // Iuran Masak Harian: hari x nominal
                if (tglSelesai >= tglMulai) {
                    const diffTime = Math.abs(tglSelesai - tglMulai);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // inclusive
                    const total = diffDays * nominal;
                    displayTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
                    ketHitung.innerText = `${diffDays} hari x Rp ${nominal.toLocaleString('id-ID')}`;
                } else {
                    displayTotal.innerText = 'Rp 0';
                    ketHitung.innerText = 'Tanggal akhir harus sama atau setelah tanggal mulai';
                }
            } else {
                if (satuan === 'kg') {
                    displayTotal.innerText = nominal + ' kg';
                    ketHitung.innerText = 'Iuran Beras per 2 Minggu';
                } else {
                    displayTotal.innerText = 'Rp ' + nominal.toLocaleString('id-ID');
                    ketHitung.innerText = `Iuran ${periode}`;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateFormIuran();
        });
    </script>
    @endpush
</x-app-layout>

