<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Kelola Profil Website Pondok</h1>
            <p class="text-xs text-slate-500 mt-0.5">Khusus Administrator: ubah sambutan pengasuh, sejarah, visi misi, arti nama, fasilitas, dan pendaftaran santri baru.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($bagianList as $item)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Bagian: {{ $item->bagian }}
                            </span>
                            @if($item->updater)
                                <span class="text-[10px] text-slate-400">Oleh: {{ $item->updater->name }}</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mb-2">{{ $item->judul }}</h3>
                        <p class="text-xs text-slate-600 line-clamp-4 leading-relaxed whitespace-pre-line">{{ $item->isi }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end">
                        <a href="{{ route('admin.profil.edit', $item) }}" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs shadow-sm transition-colors">
                            Sunting Bagian &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>

