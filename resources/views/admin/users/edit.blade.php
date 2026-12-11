<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Ubah Akun Pengguna: {{ $user->name }}</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 py-8 space-y-8">
        <!-- Form Update Data Pengguna -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Akun & Peran</h2>
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                    @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                        @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nomor WhatsApp / HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                        @error('no_hp') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Peran (Role)</label>
                        <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                            <option value="santri" {{ old('role', $user->role) === 'santri' ? 'selected' : '' }}>Santri</option>
                            <option value="bendahara" {{ old('role', $user->role) === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                            <option value="pengasuh" {{ old('role', $user->role) === 'pengasuh' ? 'selected' : '' }}>Pengasuh</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Tautkan ke Data Santri</label>
                        <select name="santri_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700">
                            <option value="">-- Tidak Ditautkan --</option>
                            @foreach($santriTersedia as $st)
                                <option value="{{ $st->id }}" {{ old('santri_id', $user->santri?->id) == $st->id ? 'selected' : '' }}>
                                    {{ $st->nama }} (NIS: {{ $st->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="aktif" id="aktif" value="1" {{ old('aktif', $user->aktif) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-800 focus:ring-emerald-700">
                    <label for="aktif" class="text-xs font-semibold text-slate-700">Akun Aktif</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Form Reset Kata Sandi Pengguna -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-amber-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-amber-950 border-b border-amber-100 pb-3">Reset Kata Sandi Pengguna</h2>
            <p class="text-xs text-slate-600">Sebagai Administrator, Anda dapat mengganti kata sandi akun ini secara langsung jika santri atau pengurus lupa kata sandi.</p>
            
            <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kata Sandi Baru</label>
                        <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-amber-600">
                        @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Ulangi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" required minlength="8" placeholder="Ketik ulang kata sandi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-amber-600">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-sm transition-colors" onclick="return confirm('Reset kata sandi pengguna ini?')">
                        Reset Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

