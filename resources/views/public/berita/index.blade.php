@extends('layouts.public')

@section('title', 'Warta & Berita - ' . config('pondok.nama_lengkap'))

@section('content')
<div class="bg-gradient-to-b from-emerald-950 to-emerald-900 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-widest text-amber-300 font-bold">Informasi & Kegiatan</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-1">Warta & Berita Pesantren</h1>
        <p class="text-slate-200 mt-2 text-sm sm:text-base max-w-2xl">
            Informasi terkini seputar kegiatan belajar, kajian kitab, agenda kebersihan, dan kabar dari Pondok Pesantren {{ config('pondok.nama') }}.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Form Pencarian -->
    <div class="mb-10 max-w-xl">
        <form method="GET" action="{{ route('berita.index') }}" class="flex flex-col gap-2 sm:flex-row">
            <input type="text" 
                   name="q" 
                   value="{{ request('q') }}" 
                   placeholder="Cari berita atau pengumuman..." 
                   class="w-full min-w-0 flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-700">
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-emerald-900 sm:flex-none">
                    Cari
                </button>
                @if(request('q'))
                    <a href="{{ route('berita.index') }}" class="flex flex-1 items-center justify-center rounded-xl bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-300 sm:flex-none">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Grid Berita -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($beritas as $b)
            <article class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <span class="text-xs text-slate-400 font-medium">
                        {{ $b->tanggal->translatedFormat('d F Y') }}
                    </span>
                    <h2 class="font-bold text-slate-900 text-lg mt-2 mb-3 line-clamp-2 hover:text-emerald-800">
                        <a href="{{ route('berita.detail', $b->slug) }}">
                            {{ $b->judul }}
                        </a>
                    </h2>
                    <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">
                        {{ $b->ringkasan ?: Str::limit(strip_tags($b->isi), 140) }}
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('berita.detail', $b->slug) }}" class="text-xs font-bold text-emerald-800 hover:underline">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full py-16 text-center text-slate-500 bg-white rounded-2xl border border-slate-200">
                <p class="text-base font-semibold">Tidak ada berita yang ditemukan.</p>
                <p class="text-sm mt-1">Coba kata kunci lain atau periksa kembali nanti.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $beritas->links() }}
    </div>
</div>
@endsection

