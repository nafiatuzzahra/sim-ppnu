<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSantriRequest;
use App\Http\Requests\UpdateSantriRequest;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SantriController extends Controller
{
    public function index(Request $request): View
    {
        $query = Santri::with('user')->orderBy('nama');

        // Filter Jenis Kelamin (L / P)
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter Kamar
        if ($request->filled('kamar')) {
            $query->where('kamar', 'like', "%{$request->kamar}%");
        }

        // Filter Status (aktif / alumni)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian (NIS, Nama, Nama Wali)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('nis', 'like', "%{$q}%")
                  ->orWhere('nama_wali', 'like', "%{$q}%");
            });
        }

        $santris = $query->paginate(15)->withQueryString();

        // Daftar kamar unik untuk dropdown filter
        $kamarList = Santri::select('kamar')->distinct()->pluck('kamar');

        return view('admin.santris.index', compact('santris', 'kamarList'));
    }

    public function create(): View
    {
        // User dengan role 'santri' yang belum ditautkan ke data santri mana pun
        $userSantriTersedia = User::where('role', 'santri')
            ->whereDoesntHave('santri')
            ->orderBy('name')
            ->get();

        return view('admin.santris.create', compact('userSantriTersedia'));
    }

    public function store(StoreSantriRequest $request): RedirectResponse
    {
        $santri = Santri::create($request->validated());

        return redirect()->route('admin.santris.index')
            ->with('success', "Data santri [{$santri->nama}] berhasil ditambahkan.");
    }

    public function edit(Santri $santri): View
    {
        $userSantriTersedia = User::where('role', 'santri')
            ->where(function ($q) use ($santri) {
                $q->whereDoesntHave('santri')
                  ->orWhere('id', $santri->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.santris.edit', compact('santri', 'userSantriTersedia'));
    }

    public function update(UpdateSantriRequest $request, Santri $santri): RedirectResponse
    {
        $santri->update($request->validated());

        return redirect()->route('admin.santris.index')
            ->with('success', "Data santri [{$santri->nama}] berhasil diperbarui.");
    }

    public function destroy(Santri $santri): RedirectResponse
    {
        $nama = $santri->nama;
        $santri->delete();

        return redirect()->route('admin.santris.index')
            ->with('success', "Data santri [{$nama}] berhasil dihapus.");
    }
}

