<?php

namespace App\Http\Controllers;

use App\Models\Asatidz;
use App\Models\Berita;
use App\Models\ProfilPondok;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Halaman Utama Profil Pondok Pesantren (One-page dengan Menu Anchor)
     */
    public function index(): View
    {
        $profil = ProfilPondok::all()->keyBy('bagian');
        $programs = Program::where('aktif', true)->get();
        $asatidz = Asatidz::all();
        $beritaTerbaru = Berita::orderByDesc('tanggal')->take(3)->get();

        return view('public.index', compact('profil', 'programs', 'asatidz', 'beritaTerbaru'));
    }

    /**
     * Halaman Publik: Daftar Berita
     */
    public function berita(Request $request): View
    {
        $query = Berita::orderByDesc('tanggal');

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($w) use ($q) {
                $w->where('judul', 'like', "%{$q}%")
                  ->orWhere('isi', 'like', "%{$q}%");
            });
        }

        $beritas = $query->paginate(9)->withQueryString();

        return view('public.berita.index', compact('beritas'));
    }

    /**
     * Halaman Publik: Detail Berita
     */
    public function detailBerita(string $slug): View
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        $beritaLainnya = Berita::where('id', '!=', $berita->id)->orderByDesc('tanggal')->take(4)->get();

        return view('public.berita.show', compact('berita', 'beritaLainnya'));
    }

    /**
     * Halaman Publik: Info Pendaftaran
     */
    public function pendaftaran(): View
    {
        $pendaftaran = ProfilPondok::where('bagian', 'info_pendaftaran')->first();
        $kontak = ProfilPondok::where('bagian', 'kontak')->first();

        return view('public.pendaftaran', compact('pendaftaran', 'kontak'));
    }
}

