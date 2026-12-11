<nav x-data="{ open: false }" class="bg-white border-b border-emerald-950/10 shadow-sm sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center shadow-sm border border-slate-200 group-hover:border-emerald-600 transition-colors">
                            <img src="{{ asset('images/logo.png') }}" alt="{{ config('pondok.nama') }}" class="w-full h-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <span style="display:none;" class="text-emerald-900 font-bold text-sm">NU</span>
                        </div>
                        <div class="hidden sm:flex flex-col">
                            <span class="text-[10px] uppercase tracking-wider font-extrabold text-amber-700 leading-none">Ponpes</span>
                            <span class="text-base font-black text-emerald-950 leading-tight group-hover:text-emerald-800 transition-colors">{{ config('pondok.nama') }}</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links berdasarkan Peran -->
                <div class="hidden lg:flex items-center space-x-1 sm:ms-8">
                    <!-- Link Dashboard Utama -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('*dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if(Auth::user()->isAdmin())
                        <!-- Dropdown 1: Data Santri & Asatidz -->
                        <x-dropdown align="left" width="56">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border-b-2 {{ request()->routeIs('admin.santris.*', 'admin.asatidz.*', 'admin.jadwal-piket.*') ? 'border-emerald-700 text-emerald-950 font-bold' : 'border-transparent text-slate-600 hover:text-emerald-900' }} text-xs font-semibold rounded-md transition-colors">
                                    <span>👥 Kesiswaan & Asatidz</span>
                                    <svg class="ms-1 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('admin.santris.index')" :active="request()->routeIs('admin.santris.*')">
                                    <span class="font-bold">Data Santri</span>
                                    <span class="block text-[11px] text-slate-400">Putra, Putri, Kamar & Kelas</span>
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.asatidz.index')" :active="request()->routeIs('admin.asatidz.*')">
                                    <span class="font-bold">Dewan Asatidz</span>
                                    <span class="block text-[11px] text-slate-400">Tenaga Pendidik & Bidang</span>
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.jadwal-piket.index')" :active="request()->routeIs('admin.jadwal-piket.*')">
                                    <span class="font-bold">Jadwal Piket Masak</span>
                                    <span class="block text-[11px] text-slate-400">Pembagian Tugas Dapur</span>
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>

                        <!-- Dropdown 2: Akademik & Website -->
                        <x-dropdown align="left" width="56">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border-b-2 {{ request()->routeIs('admin.profil.*', 'admin.programs.*', 'admin.beritas.*') ? 'border-emerald-700 text-emerald-950 font-bold' : 'border-transparent text-slate-600 hover:text-emerald-900' }} text-xs font-semibold rounded-md transition-colors">
                                    <span>🏛️ Profil & Program</span>
                                    <svg class="ms-1 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('admin.profil.index')" :active="request()->routeIs('admin.profil.*')">
                                    <span class="font-bold">Profil Website Pondok</span>
                                    <span class="block text-[11px] text-slate-400">Sambutan, Sejarah, Visi, Pendaftaran</span>
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.programs.index')" :active="request()->routeIs('admin.programs.*')">
                                    <span class="font-bold">Kurikulum & Program</span>
                                    <span class="block text-[11px] text-slate-400">Pengajian, Tahfidz, Pembinaan</span>
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.beritas.index')" :active="request()->routeIs('admin.beritas.*')">
                                    <span class="font-bold">Warta Berita Pesantren</span>
                                    <span class="block text-[11px] text-slate-400">Publikasi Artikel & Kabar</span>
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>

                        <!-- Dropdown 3: Keuangan & Iuran -->
                        <x-dropdown align="left" width="56">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border-b-2 {{ request()->routeIs('admin.jenis-iurans.*', 'admin.verifikasi.*', 'admin.tunai.*', 'admin.rekap.*') ? 'border-emerald-700 text-emerald-950 font-bold' : 'border-transparent text-slate-600 hover:text-emerald-900' }} text-xs font-semibold rounded-md transition-colors">
                                    <span>⚖️ Keuangan & Iuran</span>
                                    <svg class="ms-1 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('admin.verifikasi.index')" :active="request()->routeIs('admin.verifikasi.*')">
                                    <span class="font-bold">Verifikasi Masak & Beras</span>
                                    <span class="block text-[11px] text-slate-400">Persetujuan Pengajuan Santri</span>
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.tunai.create')" :active="request()->routeIs('admin.tunai.*')">
                                    <span class="font-bold">Catat Pembayaran Tunai</span>
                                    <span class="block text-[11px] text-slate-400">Entri Langsung Masak/Beras</span>
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.rekap.index')" :active="request()->routeIs('admin.rekap.*')">
                                    <span class="font-bold">Rekap & Ekspor Laporan</span>
                                    <span class="block text-[11px] text-slate-400">Tunggakan, Excel & Cetak PDF</span>
                                </x-dropdown-link>
                                <div class="border-t border-slate-100 my-1"></div>
                                <x-dropdown-link :href="route('admin.jenis-iurans.index')" :active="request()->routeIs('admin.jenis-iurans.*')">
                                    <span class="font-bold text-slate-700">Master Jenis Iuran</span>
                                    <span class="block text-[11px] text-slate-400">Nominal, Satuan & Penyetuju</span>
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>

                        <!-- Menu Tunggal: Pengguna -->
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            🔑 Pengguna
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->isPengasuh())
                        <x-nav-link :href="route('pengasuh.profil.index')" :active="request()->routeIs('pengasuh.profil.*')">
                            🏛️ Pantau Profil
                        </x-nav-link>
                        <x-nav-link :href="route('pengasuh.programs.index')" :active="request()->routeIs('pengasuh.programs.*')">
                            📖 Pantau Program
                        </x-nav-link>
                        <x-nav-link :href="route('pengasuh.rekap.index')" :active="request()->routeIs('pengasuh.rekap.*')">
                            📊 Rekap & Ekspor Laporan
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->isBendahara())
                        <x-nav-link :href="route('bendahara.verifikasi.index')" :active="request()->routeIs('bendahara.verifikasi.*')">
                            ⚖️ Verifikasi SPP & Sampah
                        </x-nav-link>
                        <x-nav-link :href="route('bendahara.tunai.create')" :active="request()->routeIs('bendahara.tunai.*')">
                            💵 Catat Tunai
                        </x-nav-link>
                        <x-nav-link :href="route('bendahara.rekap.index')" :active="request()->routeIs('bendahara.rekap.*')">
                            📊 Rekap & Tunggakan
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->isSantri())
                        <x-nav-link :href="route('santri.bayar.create')" :active="request()->routeIs('santri.bayar.*')">
                            💳 Ajukan Iuran
                        </x-nav-link>
                        <x-nav-link :href="route('santri.riwayat')" :active="request()->routeIs('santri.riwayat')">
                            📜 Riwayat Bayar
                        </x-nav-link>
                        <x-nav-link :href="route('santri.piket')" :active="request()->routeIs('santri.piket')">
                            🍳 Jadwal Piket
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings & Profile Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">
                <a href="{{ route('beranda') }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:text-emerald-950 px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors flex items-center shadow-2xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Lihat Web Publik
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-slate-200 text-xs leading-4 font-bold rounded-xl text-slate-800 bg-white hover:text-emerald-900 hover:bg-slate-50 focus:outline-none transition shadow-2xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1.5">
                                <svg class="fill-current h-3.5 w-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Peran Aktif</p>
                            <p class="text-xs font-bold text-emerald-900 capitalize">{{ Auth::user()->role }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 font-bold">
                                Keluar (Logout)
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button for Mobile -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:text-emerald-900 hover:bg-slate-100 focus:outline-none transition border border-slate-200">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu for Mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden border-t border-slate-200 bg-white">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <div class="py-2 flex items-center justify-between border-b border-slate-100 mb-2">
                <span class="text-xs font-semibold text-slate-500">Peran Anda:</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-900">
                    {{ Auth::user()->role }}
                </span>
            </div>

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('*dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if(Auth::user()->isAdmin())
                <div class="pt-2 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kesiswaan & Asatidz</div>
                <x-responsive-nav-link :href="route('admin.santris.index')" :active="request()->routeIs('admin.santris.*')">👥 Data Santri</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.asatidz.index')" :active="request()->routeIs('admin.asatidz.*')">🎓 Dewan Asatidz</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.jadwal-piket.index')" :active="request()->routeIs('admin.jadwal-piket.*')">📅 Jadwal Piket Masak</x-responsive-nav-link>

                <div class="pt-3 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Profil & Program</div>
                <x-responsive-nav-link :href="route('admin.profil.index')" :active="request()->routeIs('admin.profil.*')">🏛️ Profil Website Pondok</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.programs.index')" :active="request()->routeIs('admin.programs.*')">📖 Kurikulum & Program</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.beritas.index')" :active="request()->routeIs('admin.beritas.*')">📰 Warta Berita</x-responsive-nav-link>

                <div class="pt-3 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Keuangan & Iuran</div>
                <x-responsive-nav-link :href="route('admin.verifikasi.index')" :active="request()->routeIs('admin.verifikasi.*')">⚖️ Verifikasi Masak & Beras</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.tunai.create')" :active="request()->routeIs('admin.tunai.*')">💵 Catat Tunai</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.rekap.index')" :active="request()->routeIs('admin.rekap.*')">📊 Rekap & Ekspor Laporan</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.jenis-iurans.index')" :active="request()->routeIs('admin.jenis-iurans.*')">⚙️ Master Jenis Iuran</x-responsive-nav-link>

                <div class="pt-3 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sistem</div>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">🔑 Kelola Akun Pengguna</x-responsive-nav-link>
            @endif

            @if(Auth::user()->isPengasuh())
                <x-responsive-nav-link :href="route('pengasuh.profil.index')" :active="request()->routeIs('pengasuh.profil.*')">🏛️ Pantau Profil</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pengasuh.programs.index')" :active="request()->routeIs('pengasuh.programs.*')">📖 Pantau Program</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pengasuh.rekap.index')" :active="request()->routeIs('pengasuh.rekap.*')">📊 Rekap & Ekspor Laporan</x-responsive-nav-link>
            @endif

            @if(Auth::user()->isBendahara())
                <x-responsive-nav-link :href="route('bendahara.verifikasi.index')" :active="request()->routeIs('bendahara.verifikasi.*')">⚖️ Verifikasi SPP & Sampah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('bendahara.tunai.create')" :active="request()->routeIs('bendahara.tunai.*')">💵 Catat Pembayaran Tunai</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('bendahara.rekap.index')" :active="request()->routeIs('bendahara.rekap.*')">📊 Rekapitulasi & Tunggakan</x-responsive-nav-link>
            @endif

            @if(Auth::user()->isSantri())
                <x-responsive-nav-link :href="route('santri.bayar.create')" :active="request()->routeIs('santri.bayar.*')">💳 Ajukan Pembayaran</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('santri.riwayat')" :active="request()->routeIs('santri.riwayat')">📜 Riwayat Bayar</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('santri.piket')" :active="request()->routeIs('santri.piket')">🍳 Jadwal Piket Masak</x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-slate-200 px-4">
            <div class="mb-2">
                <div class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil Akun
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('beranda')" target="_blank">
                    Lihat Web Publik
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 font-bold">
                        Keluar (Logout)
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
