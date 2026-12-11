<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBeritaRequest;
use App\Http\Requests\UpdateBeritaRequest;
use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Berita::orderByDesc('tanggal');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('judul', 'like', "%{$q}%");
        }

        $beritas = $query->paginate(10)->withQueryString();

        return view('admin.beritas.index', compact('beritas'));
    }

    public function create(): View
    {
        return view('admin.beritas.create');
    }

    public function store(StoreBeritaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['judul']) . '-' . Str::random(5);

        $berita = Berita::create($validated);

        return redirect()->route('admin.beritas.index')
            ->with('success', "Berita [{$berita->judul}] berhasil dipublikasikan.");
    }

    public function edit(Berita $berita): View
    {
        return view('admin.beritas.edit', compact('berita'));
    }

    public function update(UpdateBeritaRequest $request, Berita $berita): RedirectResponse
    {
        $validated = $request->validated();
        $berita->update($validated);

        return redirect()->route('admin.beritas.index')
            ->with('success', "Berita [{$berita->judul}] berhasil diperbarui.");
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $judul = $berita->judul;
        $berita->delete();

        return redirect()->route('admin.beritas.index')
            ->with('success', "Berita [{$judul}] berhasil dihapus.");
    }
}

