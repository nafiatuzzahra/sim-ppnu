<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            @php
                $backRoute = Auth::user()->isBendahara() ? route('bendahara.dashboard') : route('admin.dashboard');
            @endphp
            <a href="{{ $backRoute }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Catat Pembayaran Langsung (Tunai)</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pembayaran langsung di tempat berstatus <strong>disetujui</strong> (lunas) otomatis.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
            @php
                $storeRoute = Auth::user()->isBendahara() ? route('bendahara.tunai.store') : route('admin.tunai.store');
            @endphp
            <form method="POST" action="{{ $storeRoute }}" class="space-y-5">
                @csrf

                <!-- Pilih Santri -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Pilih Santri yang Membayar</label>
                    <select name="santri_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                        <option value="">-- Pilih Santri --</option>
                        @foreach($santris as $s)
                            <option value="{{ $s->id }}" {{ old('santri_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }} (NIS: {{ $s->nis }} - {{ $s->jenis_kelamin_lengkap }})
                            </option>
                        @endforeach
                    </select>
                    @error('santri_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Pilih Jenis Iuran -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Jenis Iuran (Sesuai Wewenang)</label>
                    <select name="jenis_iuran_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                        <option value="">-- Pilih Jenis Iuran --</option>
                        @foreach($jenisIurans as $ji)
                            <option value="{{ $ji->id }}" {{ old('jenis_iuran_id') == $ji->id ? 'selected' : '' }}>
                                {{ $ji->nama }} ({{ $ji->nominal_format }} - {{ ucfirst($ji->periode) }})
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_iuran_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Periode Mulai & Selesai -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Periode Mulai</label>
                        <input type="date" name="periode_mulai" value="{{ old('periode_mulai', now()->startOfMonth()->toDateString()) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                        @error('periode_mulai') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Periode Selesai</label>
                        <input type="date" name="periode_selesai" value="{{ old('periode_selesai', now()->endOfMonth()->toDateString()) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                        @error('periode_selesai') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Catatan -->
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="catatan" value="{{ old('catatan', 'Pembayaran tunai diterima langsung') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ $backRoute }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm">
                        Simpan Pembayaran Langsung
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

