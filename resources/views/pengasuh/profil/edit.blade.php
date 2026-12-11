<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('pengasuh.profil.index') }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Sunting Bagian: {{ $profil->judul }}</h1>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                <strong>Catatan Pengasuh:</strong> Perubahan yang disimpan di halaman ini akan langsung diperbarui pada halaman utama profil pondok pesantren yang dapat dibaca oleh masyarakat dan wali santri.
            </div>

            <form method="POST" action="{{ route('pengasuh.profil.update', $profil) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Judul Tampilan</label>
                    <input type="text" name="judul" value="{{ old('judul', $profil->judul) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                    @error('judul') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Isi Lengkap Teks</label>
                    <textarea name="isi" rows="12" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 leading-relaxed">{{ old('isi', $profil->isi) }}</textarea>
                    @error('isi') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('pengasuh.profil.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm">
                        Simpan Pembaruan Teks
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

