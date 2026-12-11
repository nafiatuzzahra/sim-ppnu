<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            @php $indexRoute = $isPengasuh ? route('pengasuh.programs.index') : route('admin.programs.index'); @endphp
            <a href="{{ $indexRoute }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Tambah Program Pondok Baru</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            @php $storeRoute = $isPengasuh ? route('pengasuh.programs.store') : route('admin.programs.store'); @endphp
            <form method="POST" action="{{ $storeRoute }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Program</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Pengajian Kitab Ihya' Ulumiddin" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                    @error('nama') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Deskripsi & Tujuan Program</label>
                    <textarea name="deskripsi" rows="5" required placeholder="Jelaskan kurikulum, waktu pelaksanaan, dan tujuan program..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 leading-relaxed">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="aktif" id="aktif" value="1" {{ old('aktif', '1') ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-800 focus:ring-emerald-700">
                    <label for="aktif" class="text-xs font-semibold text-slate-700">Program Aktif (Tampil di Halaman Publik)</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ $indexRoute }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm">
                        Simpan Program
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

