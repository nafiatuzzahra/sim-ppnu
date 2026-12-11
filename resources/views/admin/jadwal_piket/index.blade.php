<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Jadwal Piket Masak Santri</h1>
                <p class="text-xs text-slate-500 mt-0.5">Admin membuat dan mengubah jadwal piket. Santri melihat jadwal tugas di dashboard.</p>
            </div>
            <a href="{{ route('admin.jadwal-piket.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                + Tambah Jadwal Piket
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Filter Form -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-3 items-center justify-between">
            <form method="GET" action="{{ route('admin.jadwal-piket.index') }}" class="flex flex-wrap gap-2 w-full sm:w-auto items-center">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700">

                <select name="santri_id" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700 max-w-xs">
                    <option value="">Semua Santri</option>
                    @foreach($santris as $s)
                        <option value="{{ $s->id }}" {{ request('santri_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->jenis_kelamin_lengkap }})
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">Filter</button>
                @if(request('tanggal') || request('santri_id'))
                    <a href="{{ route('admin.jadwal-piket.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-semibold flex items-center">Reset</a>
                @endif
            </form>
            <span class="text-xs text-slate-500">Total: {{ $jadwalPikets->total() }} jadwal</span>
        </div>

        <!-- Tabel Jadwal Piket -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-left">
                            <th class="py-3.5 px-4">Tanggal</th>
                            <th class="py-3.5 px-4">Santri Bertugas</th>
                            <th class="py-3.5 px-4">Putra/Putri & Kamar</th>
                            <th class="py-3.5 px-4">Keterangan Tugas</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($jadwalPikets as $jp)
                            <tr class="hover:bg-slate-50/60 {{ $jp->isHariIni() ? 'bg-amber-50/70 font-semibold' : '' }}">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="block font-bold text-slate-900">{{ $jp->tanggal->translatedFormat('l, d M Y') }}</span>
                                    @if($jp->isHariIni())
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-amber-400 text-emerald-950">
                                            HARI INI
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 text-sm">{{ $jp->santri->nama }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="block font-semibold text-emerald-900">{{ $jp->santri->jenis_kelamin_lengkap }}</span>
                                    <span class="text-slate-400 text-[11px]">{{ $jp->santri->kamar }}</span>
                                </td>
                                <td class="py-3.5 px-4 max-w-sm">{{ $jp->keterangan }}</td>
                                <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.jadwal-piket.edit', $jp) }}" class="text-emerald-700 hover:text-emerald-900 font-bold">Edit</a>
                                    <form method="POST" action="{{ route('admin.jadwal-piket.destroy', $jp) }}" class="inline" onsubmit="return confirm('Hapus jadwal piket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold ml-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">Belum ada jadwal piket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $jadwalPikets->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

