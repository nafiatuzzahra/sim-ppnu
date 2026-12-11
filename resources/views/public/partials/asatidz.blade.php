<section id="asatidz" class="border-t border-slate-200 bg-white py-20">
    <div class="mx-auto max-w-7xl space-y-10 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl space-y-3 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-amber-700">Masyayikh & Pendidik</span>
            <h2 class="text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl">
                Pengasuh dan Dewan Asatidz
            </h2>
            <p class="text-slate-600">
                Para pendidik yang membimbing santri dengan ketulusan ilmu dan uswah hasanah.
            </p>
        </div>

        @php
            $avatarAliases = [
                'Asep Sunarko' => ['images/pengasuh', 'images/asatidz/asep'],
                'Sofhaturrohmah' => ['images/asatidz/sofhaturrohmah-profile', 'images/asatidz/sofhaturrohmah', 'images/asatidz/nyai'],
                'Rendi' => ['images/asatidz/rendi'],
                'Umar Said' => ['images/asatidz/umar'],
                'Anjani' => ['images/asatidz/anjani'],
                'Nadia' => ['images/asatidz/nadia'],
                'Latifah' => ['images/asatidz/latifah'],
                'Dwi Ayu' => ['images/asatidz/ayu', 'images/asatidz/dwi-ayu'],
            ];
            $extensions = ['jpg', 'jpeg', 'png', 'webp'];
        @endphp

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @forelse($asatidz as $guru)
                @php
                    $fotoUrl = null;
                    foreach ($avatarAliases as $kataKunci => $basePaths) {
                        if (! str_contains(strtolower($guru->nama), strtolower($kataKunci))) {
                            continue;
                        }
                        foreach ($basePaths as $basePath) {
                            foreach ($extensions as $ext) {
                                $relativePath = "{$basePath}.{$ext}";
                                if (file_exists(public_path($relativePath))) {
                                    $fotoUrl = asset($relativePath);
                                    break 3;
                                }
                            }
                        }
                    }
                @endphp
                <article class="flex gap-4 rounded-2xl border border-slate-200/90 bg-slate-50/70 p-5 transition-colors hover:border-emerald-300 hover:bg-emerald-50/40">
                    @if($fotoUrl)
                        <img src="{{ $fotoUrl }}" alt="{{ $guru->nama }}" class="h-14 w-14 shrink-0 rounded-full border-2 border-emerald-700 object-cover object-center shadow-xs">
                    @else
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-emerald-200 bg-emerald-100/80 text-sm font-extrabold text-emerald-900">
                            {{ strtoupper(substr($guru->nama, 0, 2)) }}
                        </div>
                    @endif

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <h3 class="font-bold leading-snug text-slate-900">
                                {{ $guru->nama }}
                            </h3>
                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-amber-800">
                                @if(str_starts_with($guru->nama, 'Kyai'))
                                    Pengasuh
                                @elseif(str_starts_with($guru->nama, 'Nyai'))
                                    Ibu Nyai
                                @else
                                    {{ $guru->kontak === 'Dewan Asatidzah' ? 'Asatidzah' : 'Asatidz' }}
                                @endif
                            </span>
                        </div>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            {{ $guru->bidang }}
                        </p>
                        @if($guru->kontak)
                            <p class="mt-2 text-xs font-medium text-slate-400">
                                {{ $guru->kontak }}
                            </p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full py-8 text-center text-slate-500">
                    Belum ada data asatidz yang dimasukkan.
                </div>
            @endforelse
        </div>
    </div>
</section>
