<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">
                    {{ $isPengasuh ? 'Pemantauan Program Pesantren' : 'Kelola Program Pesantren' }}
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isPengasuh ? 'Mode Pengasuh: Memantau daftar kurikulum & program yang aktif di pondok.' : 'Program pondok dapat diubah kapan pun tanpa edit kode.' }}
                </p>
            </div>
            @if(! $isPengasuh && auth()->user()->isAdmin())
                <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold text-xs hover:bg-emerald-900 shadow-sm transition-colors">
                    + Tambah Program Baru
                </a>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if($isPengasuh)
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-center space-x-3">
                <svg class="w-5 h-5 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-xs text-amber-900">
                    <strong>Mode Pemantauan:</strong> Sebagai Pengasuh, Anda dapat memantau seluruh program pesantren. Pengelolaan program dikelola oleh Administrator.
                </p>
            </div>
        @endif

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($programs as $prog)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $prog->aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $prog->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span class="text-xs text-slate-400">ID #{{ $prog->id }}</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mb-2">{{ $prog->nama }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $prog->deskripsi }}</p>
                    </div>

                    @if(! $isPengasuh && auth()->user()->isAdmin())
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.programs.edit', $prog) }}" class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 hover:bg-emerald-100 font-bold text-xs">
                                Edit Program
                            </a>
                            <form method="POST" action="{{ route('admin.programs.destroy', $prog) }}" class="inline" onsubmit="return confirm('Hapus program {{ $prog->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-semibold text-xs">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                    Belum ada program pesantren.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
