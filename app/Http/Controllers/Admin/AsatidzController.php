<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAsatidzRequest;
use App\Http\Requests\UpdateAsatidzRequest;
use App\Models\Asatidz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsatidzController extends Controller
{
    public function index(Request $request): View
    {
        $query = Asatidz::orderBy('nama');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('nama', 'like', "%{$q}%")
                  ->orWhere('bidang', 'like', "%{$q}%");
        }

        $asatidz = $query->paginate(15)->withQueryString();

        return view('admin.asatidz.index', compact('asatidz'));
    }

    public function create(): View
    {
        return view('admin.asatidz.create');
    }

    public function store(StoreAsatidzRequest $request): RedirectResponse
    {
        $asatidz = Asatidz::create($request->validated());

        return redirect()->route('admin.asatidz.index')
            ->with('success', "Data asatidz [{$asatidz->nama}] berhasil ditambahkan.");
    }

    public function edit(Asatidz $asatidz): View
    {
        return view('admin.asatidz.edit', compact('asatidz'));
    }

    public function update(UpdateAsatidzRequest $request, Asatidz $asatidz): RedirectResponse
    {
        $asatidz->update($request->validated());

        return redirect()->route('admin.asatidz.index')
            ->with('success', "Data asatidz [{$asatidz->nama}] berhasil diperbarui.");
    }

    public function destroy(Asatidz $asatidz): RedirectResponse
    {
        $nama = $asatidz->nama;
        $asatidz->delete();

        return redirect()->route('admin.asatidz.index')
            ->with('success', "Data asatidz [{$nama}] berhasil dihapus.");
    }
}

