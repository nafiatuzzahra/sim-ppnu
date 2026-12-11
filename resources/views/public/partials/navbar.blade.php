<header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-emerald-950/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo & Name -->
            <a href="{{ route('beranda') }}" class="flex items-center space-x-3 group">
                <div class="w-12 h-12 rounded-2xl bg-white p-1.5 flex items-center justify-center shadow-md border border-slate-200/90 overflow-hidden group-hover:border-emerald-600 transition-colors">
                    <img src="{{ asset('images/logo.png') }}" 
                         alt="Logo {{ config('pondok.nama') }}" 
                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-200"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span style="display:none;" class="text-emerald-900 font-bold text-lg">NU</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[11px] uppercase tracking-widest font-extrabold text-amber-700 leading-none">Pondok Pesantren</span>
                    <span class="text-xl font-black tracking-tight text-emerald-950 group-hover:text-emerald-800 transition-colors mt-0.5">
                        {{ config('pondok.nama') }}
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden xl:flex items-center space-x-1 text-xs font-semibold text-slate-700">
                <a href="{{ route('beranda') }}#beranda" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors">Beranda</a>
                <a href="{{ route('beranda') }}#sambutan" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors">Sambutan</a>
                <a href="{{ route('beranda') }}#profil" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors">Profil</a>
                <a href="{{ route('beranda') }}#asatidz" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors">Asatidz</a>
                <a href="{{ route('beranda') }}#program" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors">Program</a>
                <a href="{{ route('beranda') }}#fasilitas" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors">Fasilitas</a>
                <a href="{{ route('beranda') }}#galeri" class="px-3 py-2 rounded-xl text-emerald-900 font-bold hover:bg-emerald-50/80 transition-colors flex items-center">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                    Galeri
                </a>
                <a href="{{ route('berita.index') }}" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors {{ request()->routeIs('berita.*') ? 'text-emerald-900 font-bold bg-emerald-100/60' : '' }}">Berita</a>
                <a href="{{ route('pendaftaran') }}" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors {{ request()->routeIs('pendaftaran') ? 'text-emerald-900 font-bold bg-emerald-100/60' : '' }}">Pendaftaran</a>
                <a href="{{ route('beranda') }}#kontak" class="px-3 py-2 rounded-xl hover:text-emerald-900 hover:bg-emerald-50/80 transition-colors">Kontak</a>
            </nav>

            <!-- Action Button: Login / Dashboard -->
            <div class="hidden sm:flex items-center space-x-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2.5 text-xs font-bold text-white bg-emerald-900 hover:bg-emerald-950 rounded-xl shadow-sm hover:shadow transition-all">
                        <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2.5 text-xs font-bold text-emerald-950 bg-amber-100 hover:bg-amber-200 border border-amber-300/80 rounded-xl shadow-sm transition-all">
                        <svg class="w-4 h-4 mr-1.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Portal Santri & Pengurus
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center xl:hidden">
                <button type="button" 
                        @click="mobileOpen = !mobileOpen"
                        class="p-2.5 rounded-xl text-slate-700 hover:text-emerald-950 hover:bg-emerald-50 focus:outline-none transition-colors border border-slate-200"
                        aria-label="Toggle Menu">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="xl:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-1 shadow-lg">
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#beranda" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Beranda</a>
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#sambutan" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Sambutan</a>
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#profil" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Profil & Sejarah</a>
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#asatidz" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Dewan Asatidz</a>
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#program" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Program Pesantren</a>
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#fasilitas" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Fasilitas</a>
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#galeri" class="block px-3 py-2 rounded-xl text-sm font-bold text-emerald-900 bg-emerald-50/80">📸 Galeri Kegiatan Santri</a>
        <a @click="mobileOpen = false" href="{{ route('berita.index') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Warta Berita</a>
        <a @click="mobileOpen = false" href="{{ route('pendaftaran') }}" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Informasi Pendaftaran</a>
        <a @click="mobileOpen = false" href="{{ route('beranda') }}#kontak" class="block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Kontak & Lokasi</a>
        
        <div class="pt-4 border-t border-slate-100">
            @auth
                <a href="{{ route('dashboard') }}" class="block w-full text-center px-4 py-3 rounded-xl font-bold text-xs text-white bg-emerald-900 hover:bg-emerald-950 shadow">Buka Dashboard Anda</a>
            @else
                <a href="{{ route('login') }}" class="block w-full text-center px-4 py-3 rounded-xl font-bold text-xs text-emerald-950 bg-amber-200 hover:bg-amber-300 shadow">Portal Masuk (Login)</a>
            @endauth
        </div>
    </div>
</header>
