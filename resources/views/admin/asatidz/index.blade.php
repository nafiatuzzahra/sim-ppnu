<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Dewan Asatidz & Masyayikh</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola data para pengajar dan pembina santri Pondok Pesantren {{ config('pondok.nama') }}.</p>
            </div>
            <a href="{{ route('admin.asatidz.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                + Tambah Asatidz Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <form method="GET" action="{{ route('admin.asatidz.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau bidang..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-emerald-700 w-64">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">Cari</button>
                @if(request('q'))
                    <a href="{{ route('admin.asatidz.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-semibold flex items-center">Reset</a>
                @endif
            </form>
            <span class="text-xs text-slate-500">Total: {{ $asatidz->total() }} ustadz/ustadzah</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-left">
                            <th class="py-3.5 px-4">Nama Lengkap</th>
                            <th class="py-3.5 px-4">Bidang / Kitab Kajian</th>
                            <th class="py-3.5 px-4">Kontak</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($asatidz as $guru)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4 font-bold text-slate-900 text-sm">{{ $guru->nama }}</td>
                                <td class="py-3.5 px-4 text-emerald-800 font-medium">{{ $guru->bidang }}</td>
                                <td class="py-3.5 px-4">{{ $guru->kontak ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-right space-x-2">
                                    <a href="{{ route('admin.asatidz.edit', $guru) }}" class="text-emerald-700 hover:text-emerald-900 font-bold">Edit</a>
                                    <form method="POST" action="{{ route('admin.asatidz.destroy', $guru) }}" class="inline" onsubmit="return confirm('Hapus data asatidz {{ $guru->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold ml-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">Belum ada data asatidz.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $asatidz->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

