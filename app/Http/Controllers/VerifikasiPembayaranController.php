<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerifikasiPembayaranRequest;
use App\Models\JenisIuran;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiPembayaranController extends Controller
{
    /**
     * Tampilan daftar verifikasi iuran.
     * Bendahara HANYA melihat SPP & Sampah.
     * Admin HANYA melihat Masak & Beras.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Pembayaran::with(['santri', 'jenisIuran'])->orderByDesc('created_at');

        if ($user->isBendahara()) {
            // Wewenang bendahara: SPP dan Sampah
            $query->whereHas('jenisIuran', function ($q) {
                $q->where('penyetuju', 'bendahara');
            });
            $title = 'Verifikasi Pembayaran SPP & Sampah';
            $allowedPenyetuju = 'bendahara';
        } elseif ($user->isAdmin()) {
            // Wewenang admin: Masak dan Beras
            $query->whereHas('jenisIuran', function ($q) {
                $q->where('penyetuju', 'admin');
            });
            $title = 'Verifikasi Pembayaran Masak & Beras';
            $allowedPenyetuju = 'admin';
        } else {
            abort(403, 'Anda tidak memiliki hak verifikasi pembayaran.');
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default tampilkan yang menunggu
            $query->where('status', 'menunggu');
        }

        // Filter jenis iuran spesifik
        if ($request->filled('jenis_iuran_id')) {
            $query->where('jenis_iuran_id', $request->jenis_iuran_id);
        }

        $pembayarans = $query->paginate(15)->withQueryString();
        $jenisIuranList = JenisIuran::where('penyetuju', $allowedPenyetuju)->get();

        return view('pembayaran.verifikasi', compact('pembayarans', 'title', 'jenisIuranList', 'allowedPenyetuju'));
    }

    /**
     * Memproses verifikasi (Setujui atau Tolak dengan alasan).
     * Rule: Bendahara dilarang menyetujui masak/beras (403), Admin dilarang menyetujui SPP/sampah (403).
     */
    public function update(VerifikasiPembayaranRequest $request, Pembayaran $pembayaran): RedirectResponse
    {
        $user = $request->user();
        $iuran = $pembayaran->jenisIuran;

        // Validasi hak wewenang penyetuju:
        if ($user->isBendahara() && $iuran->penyetuju !== 'bendahara') {
            abort(403, 'Bendahara hanya berhak memverifikasi pembayaran SPP dan Sampah.');
        }

        if ($user->isAdmin() && $iuran->penyetuju !== 'admin') {
            abort(403, 'Admin hanya berhak memverifikasi pembayaran Masak dan Beras.');
        }

        $validated = $request->validated();

        $pembayaran->update([
            'status' => $validated['status'],
            'alasan_tolak' => $validated['status'] === 'ditolak' ? $validated['alasan_tolak'] : null,
            'catatan' => $validated['catatan'] ?? $pembayaran->catatan,
            'diverifikasi_oleh' => $user->id,
            'diverifikasi_pada' => now(),
        ]);

        $statusText = $validated['status'] === 'disetujui' ? 'disetujui' : 'ditolak';

        $redirectRoute = $user->isBendahara() ? 'bendahara.verifikasi.index' : 'admin.verifikasi.index';

        return redirect()->route($redirectRoute)
            ->with('success', "Pembayaran [{$iuran->nama}] santri {$pembayaran->santri->nama} berhasil {$statusText}.");
    }
}

