<?php

namespace App\Http\Controllers\Pengasuh;

use App\Http\Controllers\Controller;
use App\Models\ProfilPondok;
use Illuminate\View\View;

class ProfilPondokController extends Controller
{
    /**
     * Khusus Pengasuh: Hanya Memantau Teks Profil Pondok (Read-Only)
     */
    public function index(): View
    {
        $bagianList = ProfilPondok::orderBy('id')->get();

        return view('pengasuh.profil.index', compact('bagianList'));
    }
}
