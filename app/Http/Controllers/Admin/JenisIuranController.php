<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisIuranRequest;
use App\Http\Requests\UpdateJenisIuranRequest;
use App\Models\JenisIuran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JenisIuranController extends Controller
{
    public function index(): View
    {
        $jenisIurans = JenisIuran::orderBy('id')->get();
        return view('admin.jenis_iurans.index', compact('jenisIurans'));
    }

    public function create(): View
    {
        return view('admin.jenis_iurans.create');
    }

    public function store(StoreJenisIuranRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['aktif'] = $request->has('aktif');

        $iuran = JenisIuran::create($validated);

        return redirect()->route('admin.jenis-iurans.index')
            ->with('success', "Jenis iuran [{$iuran->nama}] berhasil ditambahkan.");
    }

    public function edit(JenisIuran $jenisIuran): View
    {
        return view('admin.jenis_iurans.edit', compact('jenisIuran'));
    }

    public function update(UpdateJenisIuranRequest $request, JenisIuran $jenisIuran): RedirectResponse
    {
        $validated = $request->validated();
        $validated['aktif'] = $request->has('aktif');

        $jenisIuran->update($validated);

        return redirect()->route('admin.jenis-iurans.index')
            ->with('success', "Jenis iuran [{$jenisIuran->nama}] berhasil diperbarui.");
    }

    public function destroy(JenisIuran $jenisIuran): RedirectResponse
    {
        $nama = $jenisIuran->nama;
        $jenisIuran->delete();

        return redirect()->route('admin.jenis-iurans.index')
            ->with('success', "Jenis iuran [{$nama}] berhasil dihapus.");
    }
}

