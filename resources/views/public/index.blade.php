@extends('layouts.public')

@section('title', config('pondok.nama_lengkap') . ' - Beranda')

@section('content')
    <!-- 1. Hero Section -->
    @include('public.partials.hero')

    <!-- 2. Sambutan Pengasuh -->
    @include('public.partials.sambutan')

    <!-- 3. Profil: Sejarah, Visi, Misi, Arti Nama -->
    @include('public.partials.profil')

    <!-- 4. Pengasuh dan Asatidz -->
    @include('public.partials.asatidz')

    <!-- 5. Program Pesantren -->
    @include('public.partials.program')

    <!-- 6. Fasilitas Pesantren -->
    {{-- @include('public.partials.fasilitas-kegiatan') --}}

    <!-- 7. Galeri dan Dokumentasi Kegiatan Santri -->
    @include('public.partials.galeri')

    <!-- 8. Cuplikan Berita Terbaru -->
    @if(isset($beritaTerbaru) && $beritaTerbaru->count() > 0)
        <section class="py-20 bg-slate-50 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <span class="text-sm font-bold uppercase tracking-widest text-amber-700">Warta Pesantren</span>
                        <h2 class="text-3xl font-extrabold text-emerald-950 tracking-tight">Kabar & Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center text-sm font-bold text-emerald-800 hover:text-emerald-950">
                        Lihat Semua Berita &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($beritaTerbaru as $b)
                        <article class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                            <div>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ $b->tanggal->translatedFormat('d F Y') }}
                                </span>
                                <h3 class="font-bold text-slate-900 text-lg mt-2 mb-3 line-clamp-2 hover:text-emerald-800">
                                    <a href="{{ route('berita.detail', $b->slug) }}">
                                        {{ $b->judul }}
                                    </a>
                                </h3>
                                <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $b->ringkasan ?: Str::limit(strip_tags($b->isi), 120) }}
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100">
                                <a href="{{ route('berita.detail', $b->slug) }}" class="text-xs font-bold text-emerald-800 hover:underline">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 8. Kontak dan Peta -->
    @include('public.partials.kontak-peta')
@endsection

