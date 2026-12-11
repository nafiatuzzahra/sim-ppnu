<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-slate-600">&larr; Kembali</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Tambah Pengguna Baru</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 focus:border-emerald-700">
                    @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Email (Login)</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 focus:border-emerald-700">
                        @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nomor WhatsApp / HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 focus:border-emerald-700">
                        @error('no_hp') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Peran (Role)</label>
                        <select name="role" id="role-select" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 focus:border-emerald-700" onchange="toggleSantriSelect(this.value)">
                            <option value="santri" {{ old('role') === 'santri' ? 'selected' : '' }}>Santri</option>
                            <option value="bendahara" {{ old('role') === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                            <option value="pengasuh" {{ old('role') === 'pengasuh' ? 'selected' : '' }}>Pengasuh</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div id="santri-link-box">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Hubungkan ke Data Santri (Opsional)</label>
                        <select name="santri_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 focus:border-emerald-700">
                            <option value="">-- Bukan Santri / Tautkan Nanti --</option>
                            @foreach($santriTersedia as $st)
                                <option value="{{ $st->id }}" {{ old('santri_id') == $st->id ? 'selected' : '' }}>
                                    {{ $st->nama }} (NIS: {{ $st->nis }} - {{ $st->jenis_kelamin_lengkap }})
                                </option>
                            @endforeach
                        </select>
                        @error('santri_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kata Sandi</label>
                        <input type="password" name="password" required minlength="8" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 focus:border-emerald-700">
                        @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" required minlength="8" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-emerald-700 focus:border-emerald-700">
                    </div>
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="aktif" id="aktif" value="1" {{ old('aktif', '1') ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-800 focus:ring-emerald-700">
                    <label for="aktif" class="text-xs font-semibold text-slate-700">Akun Aktif (Dapat Login)</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold shadow-sm">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSantriSelect(role) {
            const box = document.getElementById('santri-link-box');
            if (role === 'santri') {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }
        document.addEventListener('DOMContentLoaded', () => {
            toggleSantriSelect(document.getElementById('role-select').value);
        });
    </script>
</x-app-layout>

