<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.jenis-iurans.index') }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Ubah Jenis Iuran: {{ $jenisIuran->nama }}</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <form method="POST" action="{{ route('admin.jenis-iurans.update', $jenisIuran) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Jenis Iuran</label>
                    <input type="text" name="nama" value="{{ old('nama', $jenisIuran->nama) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                    @error('nama') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nomor / Besaran Nominal</label>
                        <input type="number" step="0.01" name="nominal" value="{{ old('nominal', (float) $jenisIuran->nominal) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                        @error('nominal') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Satuan</label>
                        <select name="satuan" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                            <option value="rupiah" {{ old('satuan', $jenisIuran->satuan) === 'rupiah' ? 'selected' : '' }}>Rupiah (Rp)</option>
                            <option value="kg" {{ old('satuan', $jenisIuran->satuan) === 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Periode Pembayaran</label>
                        <select name="periode" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                            <option value="bulanan" {{ old('periode', $jenisIuran->periode) === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="harian" {{ old('periode', $jenisIuran->periode) === 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="2mingguan" {{ old('periode', $jenisIuran->periode) === '2mingguan' ? 'selected' : '' }}>Setiap 2 Minggu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Pihak Penyetuju / Verifikator</label>
                        <select name="penyetuju" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                            <option value="bendahara" {{ old('penyetuju', $jenisIuran->penyetuju) === 'bendahara' ? 'selected' : '' }}>Bendahara (SPP & Sampah)</option>
                            <option value="admin" {{ old('penyetuju', $jenisIuran->penyetuju) === 'admin' ? 'selected' : '' }}>Administrator (Masak & Beras)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="aktif" id="aktif" value="1" {{ old('aktif', $jenisIuran->aktif) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-800 focus:ring-emerald-700">
                    <label for="aktif" class="text-xs font-semibold text-slate-700">Iuran Aktif</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.jenis-iurans.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

