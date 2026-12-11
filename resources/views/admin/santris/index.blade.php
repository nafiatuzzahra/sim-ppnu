<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Data Santri</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola data santri putra dan santri putri Pondok Pesantren {{ config('pondok.nama') }}.</p>
            </div>
            <a href="{{ route('admin.santris.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                + Tambah Santri Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Filter dan Pencarian -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <form method="GET" action="{{ route('admin.santris.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Cari Santri / Wali / NIS</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                        <option value="">Semua (Putra & Putri)</option>
                        <option value="L" {{ request('jenis_kelamin') === 'L' ? 'selected' : '' }}>Santri Putra (L)</option>
                        <option value="P" {{ request('jenis_kelamin') === 'P' ? 'selected' : '' }}>Santri Putri (P)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Kamar Asrama</label>
                    <input type="text" name="kamar" value="{{ request('kamar') }}" placeholder="Nama kamar..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Status Santri</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="alumni" {{ request('status') === 'alumni' ? 'selected' : '' }}>Alumni</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition-colors">
                        Terapkan
                    </button>
                    @if(request()->hasAny(['q', 'jenis_kelamin', 'kamar', 'status']))
                        <a href="{{ route('admin.santris.index') }}" class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Santri -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-left">
                            <th class="py-3.5 px-4">NIS</th>
                            <th class="py-3.5 px-4">Nama Lengkap</th>
                            <th class="py-3.5 px-4">Putra/Putri</th>
                            <th class="py-3.5 px-4">Kamar & Kelas</th>
                            <th class="py-3.5 px-4">Nama Wali</th>
                            <th class="py-3.5 px-4">Akun Login</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($santris as $s)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-900">{{ $s->nis }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 text-sm">{{ $s->nama }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $s->jenis_kelamin === 'L' ? 'bg-blue-100 text-blue-900' : 'bg-pink-100 text-pink-900' }}">
                                        {{ $s->jenis_kelamin_lengkap }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="block font-medium text-slate-800">{{ $s->kamar }}</span>
                                    <span class="text-[11px] text-slate-400">Kelas: {{ $s->kelas }}</span>
                                </td>
                                <td class="py-3.5 px-4">{{ $s->nama_wali }}</td>
                                <td class="py-3.5 px-4">
                                    @if($s->user)
                                        <span class="text-emerald-700 font-semibold block">{{ $s->user->email }}</span>
                                        <span class="text-[10px] text-slate-400">Tersambung</span>
                                    @else
                                        <span class="text-amber-700 text-xs italic">Belum dibuatkan</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $s->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ ucfirst($s->status) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right space-x-2">
                                    <a href="{{ route('admin.santris.edit', $s) }}" class="text-emerald-700 hover:text-emerald-900 font-bold">Edit</a>
                                    <form method="POST" action="{{ route('admin.santris.destroy', $s) }}" class="inline" onsubmit="return confirm('Hapus data santri {{ $s->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold ml-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-400">Tidak ada data santri yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $santris->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

