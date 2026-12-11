<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Pemantauan Profil & Teks Website Pondok</h1>
            <p class="text-xs text-slate-500 mt-0.5">Mode Khusus Pengasuh: Hanya Memantau konten profil, sambutan, visi, misi, dan pendaftaran.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-5 h-5 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-xs text-amber-900">
                    <strong>Mode Pemantauan:</strong> Perubahan data master dan profil website dilakukan oleh Administrator. Anda dapat meninjau teks yang aktif di bawah ini.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($bagianList as $item)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-900 border border-amber-200">
                                Bagian: {{ $item->bagian }}
                            </span>
                            @if($item->updater)
                                <span class="text-[10px] text-slate-400">Pembaruan oleh: {{ $item->updater->name }}</span>
                            @endif
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mb-2">{{ $item->judul }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $item->isi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
