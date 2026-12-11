@extends('layouts.public')

@section('title', $berita->judul . ' - ' . config('pondok.nama'))

@section('content')
<div class="bg-slate-100 py-6 border-b border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <nav class="flex text-xs text-slate-500 space-x-2">
            <a href="{{ route('beranda') }}" class="hover:text-emerald-900">Beranda</a>
            <span>/</span>
            <a href="{{ route('berita.index') }}" class="hover:text-emerald-900">Warta Berita</a>
            <span>/</span>
            <span class="text-slate-800 font-medium truncate">{{ $berita->judul }}</span>
        </nav>
    </div>
</div>

<article class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
    <header class="space-y-4 mb-8">
        <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 text-xs font-bold">
            Warta Resmi Pesantren
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
            {{ $berita->judul }}
        </h1>
        <div class="flex items-center text-xs text-slate-500 space-x-4 border-b border-slate-200 pb-4">
            <span class="flex items-center">
                <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                {{ $berita->tanggal->translatedFormat('l, d F Y') }}
            </span>
            <span>•</span>
            <span>Oleh: Pengurus Pondok</span>
        </div>
    </header>

    @if($berita->ringkasan)
        <div class="p-4 sm:p-6 mb-8 rounded-2xl bg-amber-50/70 border-l-4 border-amber-600 text-slate-800 font-medium text-base sm:text-lg italic">
            {{ $berita->ringkasan }}
        </div>
    @endif

    <div class="prose max-w-none text-slate-800 leading-relaxed text-base sm:text-lg whitespace-pre-line space-y-4">
        {{ $berita->isi }}
    </div>

    <div class="mt-12 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <a href="{{ route('berita.index') }}" class="inline-flex items-center text-sm font-semibold text-emerald-800 hover:text-emerald-950">
            &larr; Kembali ke Daftar Berita
        </a>
        <a href="https://wa.me/?text={{ urlencode($berita->judul . ' ' . url()->current()) }}" target="_blank" class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold transition-colors">
            Bagikan ke WhatsApp
        </a>
    </div>
</article>

@if(isset($beritaLainnya) && $beritaLainnya->count() > 0)
    <aside class="bg-slate-50 border-t border-slate-200 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <h3 class="text-xl font-bold text-slate-900 mb-6">Warta Pesantren Lainnya</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($beritaLainnya as $bl)
                    <a href="{{ route('berita.detail', $bl->slug) }}" class="p-4 bg-white rounded-xl border border-slate-200 hover:border-emerald-700 transition-colors block">
                        <span class="text-xs text-slate-400 block">{{ $bl->tanggal->translatedFormat('d M Y') }}</span>
                        <span class="text-sm font-bold text-slate-800 line-clamp-2 mt-1">{{ $bl->judul }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </aside>
@endif
@endsection

