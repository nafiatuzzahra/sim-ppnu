<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.profil.index') }}" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Sunting Profil: {{ $profil->judul }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kode bagian sistem: <code class="font-bold text-emerald-800">{{ $profil->bagian }}</code></p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <form method="POST" action="{{ route('admin.profil.update', $profil) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="judul" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Judul Tampilan Bagian</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $profil->judul) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700">
                    @error('judul') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="isi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Isi Konten / Deskripsi</label>
                    <p class="text-[11px] text-slate-400 mb-2">Gunakan format baris baru untuk memisahkan paragraf atau poin.</p>
                    <textarea id="isi" name="isi" rows="12" required
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-700 focus:border-emerald-700 leading-relaxed">{{ old('isi', $profil->isi) }}</textarea>
                    @error('isi') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.profil.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

