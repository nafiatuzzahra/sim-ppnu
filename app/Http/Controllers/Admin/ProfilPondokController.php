<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfilPondokRequest;
use App\Models\ProfilPondok;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfilPondokController extends Controller
{
    /**
     * Dikelola eksklusif oleh Admin
     */
    public function index(): View
    {
        $bagianList = ProfilPondok::orderBy('id')->get();

        return view('admin.profil.index', compact('bagianList'));
    }

    public function edit(ProfilPondok $profil): View
    {
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(UpdateProfilPondokRequest $request, ProfilPondok $profil): RedirectResponse
    {
        $profil->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('admin.profil.index')
            ->with('success', "Bagian profil [{$profil->judul}] berhasil diperbarui.");
    }
}

