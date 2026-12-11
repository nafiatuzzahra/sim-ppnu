<?php

namespace App\Http\Controllers\Santri;

use App\Http\Controllers\Controller;
use App\Models\JadwalPiket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SantriPiketController extends Controller
{
    /**
     * Santri hanya melihat di dashboard / halaman ini (urut berdasarkan tanggal, tandai jadwal hari ini)
     */
    public function index(Request $request): View
    {
        $santri = $request->user()->santri;

        if (! $santri) {
            return view('dashboard.santri_tanpa_profil');
        }

        $jadwalPikets = JadwalPiket::where('santri_id', $santri->id)
            ->orderBy('tanggal', 'asc')
            ->paginate(15);

        return view('santri.piket.index', compact('santri', 'jadwalPikets'));
    }
}

