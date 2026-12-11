<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Kelola Jenis Iuran Pesantren</h1>
                <p class="text-xs text-slate-500 mt-0.5">Admin mengelola jenis iuran, nominal, satuan (rupiah/kg), periode, dan pihak penyetuju.</p>
            </div>
            <a href="{{ route('admin.jenis-iurans.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                + Tambah Jenis Iuran
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($jenisIurans as $iuran)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $iuran->penyetuju === 'bendahara' ? 'bg-blue-100 text-blue-900' : 'bg-purple-100 text-purple-900' }}">
                                Penyetuju: {{ $iuran->penyetuju }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $iuran->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $iuran->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-lg mb-1">{{ $iuran->nama }}</h3>
                        <p class="text-2xl font-extrabold text-emerald-900 mb-2">{{ $iuran->nominal_format }}</p>
                        <div class="space-y-1 text-xs text-slate-500">
                            <p><span class="font-semibold text-slate-700">Periode:</span> {{ ucfirst($iuran->periode) }}</p>
                            <p><span class="font-semibold text-slate-700">Satuan:</span> {{ ucfirst($iuran->satuan) }}</p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <a href="{{ route('admin.jenis-iurans.edit', $iuran) }}" class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 hover:bg-emerald-100 font-bold text-xs">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.jenis-iurans.destroy', $iuran) }}" class="inline" onsubmit="return confirm('Hapus jenis iuran {{ $iuran->nama }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-semibold text-xs">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>

