<?php

namespace App\Http\Controllers;

use App\Http\Requests\PembayaranTunaiRequest;
use App\Models\JenisIuran;
use App\Models\Pembayaran;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranTunaiController extends Controller
{
    /**
     * Form pencatatan pembayaran tunai langsung
     */
    public function create(Request $request): View
    {
        $user = $request->user();

        // Bendahara mencatat SPP & Sampah. Admin mencatat Masak & Beras.
        $allowedPenyetuju = $user->isBendahara() ? 'bendahara' : 'admin';
        $jenisIurans = JenisIuran::where('penyetuju', $allowedPenyetuju)->where('aktif', true)->get();
        $santris = Santri::where('status', 'aktif')->orderBy('nama')->get();

        return view('pembayaran.tunai_create', compact('jenisIurans', 'santris', 'allowedPenyetuju'));
    }

    public function store(PembayaranTunaiRequest $request): RedirectResponse
    {
        $user = $request->user();
        $jenisIuran = JenisIuran::findOrFail($request->jenis_iuran_id);

        // Validasi wewenang
        if ($user->isBendahara() && $jenisIuran->penyetuju !== 'bendahara') {
            abort(403, 'Bendahara hanya berhak mencatat iuran SPP dan Sampah.');
        }

        if ($user->isAdmin() && $jenisIuran->penyetuju !== 'admin') {
            abort(403, 'Admin hanya berhak mencatat iuran Masak dan Beras.');
        }

        $mulai = Carbon::parse($request->periode_mulai)->startOfDay();
        $selesai = Carbon::parse($request->periode_selesai)->startOfDay();

        // Hitung jumlah
        if ($jenisIuran->periode === 'harian') {
            $jumlah = Pembayaran::hitungJumlahMasak($mulai, $selesai, (float) $jenisIuran->nominal);
        } else {
            $jumlah = (float) $jenisIuran->nominal;
        }

        $pembayaran = Pembayaran::create([
            'santri_id' => $request->santri_id,
            'jenis_iuran_id' => $jenisIuran->id,
            'periode_mulai' => $mulai->toDateString(),
            'periode_selesai' => $selesai->toDateString(),
            'jumlah' => $jumlah,
            'status' => 'disetujui', // Pembayaran langsung berstatus disetujui
            'catatan' => $request->catatan ?: 'Pembayaran langsung (tunai)',
            'tipe_pembayaran' => 'tunai',
            'diverifikasi_oleh' => $user->id,
            'diverifikasi_pada' => now(),
        ]);

        $redirectRoute = $user->isBendahara() ? 'bendahara.rekap.index' : 'admin.rekap.index';

        return redirect()->route($redirectRoute)
            ->with('success', "Pembayaran tunai [{$jenisIuran->nama}] santri {$pembayaran->santri->nama} berhasil dicatat & lunas.");
    }
}

