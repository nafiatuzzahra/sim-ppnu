<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Kelola Akun Pengguna</h1>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pengguna dengan peran Admin, Pengasuh, Bendahara, dan Santri.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                + Tambah Pengguna Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Filter & Search -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-3 items-center justify-between">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2 w-full sm:w-auto items-center">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, nomor HP..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700 w-full sm:w-64">
                
                <select name="role" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                    <option value="">Semua Peran</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="pengasuh" {{ request('role') === 'pengasuh' ? 'selected' : '' }}>Pengasuh</option>
                    <option value="bendahara" {{ request('role') === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                    <option value="santri" {{ request('role') === 'santri' ? 'selected' : '' }}>Santri</option>
                </select>

                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">
                    Filter
                </button>
                @if(request('q') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">
                        Reset
                    </a>
                @endif
            </form>
            <span class="text-xs text-slate-500">Total: {{ $users->total() }} akun</span>
        </div>

        <!-- Tabel Pengguna -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-left">
                            <th class="py-3.5 px-4">Nama & Email</th>
                            <th class="py-3.5 px-4">Peran</th>
                            <th class="py-3.5 px-4">Profil Santri Terkait</th>
                            <th class="py-3.5 px-4">Kontak HP</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($users as $u)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-900 block text-sm">{{ $u->name }}</span>
                                    <span class="text-slate-500">{{ $u->email }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[10px]
                                        {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-900' : '' }}
                                        {{ $u->role === 'pengasuh' ? 'bg-amber-100 text-amber-900' : '' }}
                                        {{ $u->role === 'bendahara' ? 'bg-blue-100 text-blue-900' : '' }}
                                        {{ $u->role === 'santri' ? 'bg-emerald-100 text-emerald-900' : '' }}">
                                        {{ $u->role }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($u->santri)
                                        <span class="font-semibold text-emerald-900">{{ $u->santri->nama }}</span>
                                        <span class="text-[11px] text-slate-400 block">NIS: {{ $u->santri->nis }} ({{ $u->santri->jenis_kelamin_lengkap }})</span>
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">{{ $u->no_hp ?? '-' }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $u->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $u->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right space-x-2">
                                    <a href="{{ route('admin.users.edit', $u) }}" class="text-emerald-700 hover:text-emerald-900 font-bold">
                                        Edit / Reset Sandi
                                    </a>
                                    @if(auth()->id() !== $u->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus akun {{ $u->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold ml-2">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada pengguna yang sesuai kriteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

