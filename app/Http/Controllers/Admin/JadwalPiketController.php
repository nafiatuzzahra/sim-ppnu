<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJadwalPiketRequest;
use App\Http\Requests\UpdateJadwalPiketRequest;
use App\Models\JadwalPiket;
use App\Models\Santri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalPiketController extends Controller
{
    public function index(Request $request): View
    {
        $query = JadwalPiket::with('santri')->orderBy('tanggal', 'desc');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('santri_id')) {
            $query->where('santri_id', $request->santri_id);
        }

        $jadwalPikets = $query->paginate(15)->withQueryString();
        $santris = Santri::where('status', 'aktif')->orderBy('nama')->get();

        return view('admin.jadwal_piket.index', compact('jadwalPikets', 'santris'));
    }

    public function create(): View
    {
        $santris = Santri::where('status', 'aktif')->orderBy('nama')->get();
        return view('admin.jadwal_piket.create', compact('santris'));
    }

    public function store(StoreJadwalPiketRequest $request): RedirectResponse
    {
        $jadwal = JadwalPiket::create($request->validated());

        return redirect()->route('admin.jadwal-piket.index')
            ->with('success', "Jadwal piket untuk [{$jadwal->santri->nama}] berhasil dibuat.");
    }

    public function edit(JadwalPiket $jadwalPiket): View
    {
        $santris = Santri::where('status', 'aktif')->orderBy('nama')->get();
        return view('admin.jadwal_piket.edit', compact('jadwalPiket', 'santris'));
    }

    public function update(UpdateJadwalPiketRequest $request, JadwalPiket $jadwalPiket): RedirectResponse
    {
        $jadwalPiket->update($request->validated());

        return redirect()->route('admin.jadwal-piket.index')
            ->with('success', "Jadwal piket berhasil diperbarui.");
    }

    public function destroy(JadwalPiket $jadwalPiket): RedirectResponse
    {
        $jadwalPiket->delete();

        return redirect()->route('admin.jadwal-piket.index')
            ->with('success', "Jadwal piket berhasil dihapus.");
    }
}

