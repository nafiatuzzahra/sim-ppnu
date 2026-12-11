<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Jadwal Piket Masak Anda</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar giliran tugas masak santri berurutan berdasarkan tanggal.</p>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tugas Piket Dapur: {{ $santri->nama }}</h2>
                    <span class="text-xs text-slate-500">Santri {{ $santri->jenis_kelamin_lengkap }} • Kamar {{ $santri->kamar }}</span>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900">
                    {{ $jadwalPikets->total() }} Penugasan
                </span>
            </div>

            <div class="divide-y divide-slate-100 text-sm">
                @forelse($jadwalPikets as $jp)
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $jp->isHariIni() ? 'bg-amber-50/80 border-l-4 border-amber-500' : '' }}">
                        <div class="space-y-1">
                            <div class="flex items-center space-x-2">
                                <span class="font-bold text-slate-900">{{ $jp->tanggal->translatedFormat('l, d F Y') }}</span>
                                @if($jp->isHariIni())
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-amber-400 text-emerald-950 animate-pulse">
                                        TUGAS HARI INI
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600">{{ $jp->keterangan }}</p>
                        </div>
                        <div class="text-xs text-slate-400">
                            {{ $jp->tanggal->isFuture() ? $jp->tanggal->diffForHumans() : ($jp->isHariIni() ? 'Hari ini' : 'Selesai') }}
                        </div>
                    </div>
                @empty
                    <p class="py-12 text-center text-xs text-slate-400">Belum ada penugasan piket masak untuk Anda.</p>
                @endforelse
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $jadwalPikets->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

