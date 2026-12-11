<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.asatidz.index') }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Tambah Asatidz Baru</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <form method="POST" action="{{ route('admin.asatidz.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap & Gelar</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Ustadz Ahmad, Lc. / [ISI: Nama Asatidz]" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                    @error('nama') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Bidang / Kitab Pengajaran</label>
                    <input type="text" name="bidang" value="{{ old('bidang') }}" required placeholder="Contoh: Fiqih Fathul Qorib & Akhlaq" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                    @error('bidang') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kontak Narahubung (Opsional)</label>
                    <input type="text" name="kontak" value="{{ old('kontak') }}" placeholder="Contoh: 08123456789" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                    @error('kontak') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.asatidz.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm">
                        Simpan Asatidz
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

