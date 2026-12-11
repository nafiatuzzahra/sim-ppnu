<?php

namespace App\Http\Controllers\Santri;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengajuanPembayaranRequest;
use App\Models\JenisIuran;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranSantriController extends Controller
{
    public function create(Request $request): View
    {
        $santri = $request->user()->santri;

        if (! $santri) {
            return view('dashboard.santri_tanpa_profil');
        }

        $jenisIurans = JenisIuran::where('aktif', true)->get();

        return view('santri.bayar.create', compact('santri', 'jenisIurans'));
    }

    public function store(PengajuanPembayaranRequest $request): RedirectResponse
    {
        $santri = $request->user()->santri;
        if (! $santri) {
            abort(403, 'Profil santri tidak ditemukan.');
        }

        $jenisIuran = JenisIuran::findOrFail($request->jenis_iuran_id);

        $mulai = Carbon::parse($request->periode_mulai)->startOfDay();
        $selesai = Carbon::parse($request->periode_selesai)->startOfDay();

        // Hitung jumlah sesuai aturan jenis iuran
        if ($jenisIuran->periode === 'harian') {
            // Khusus masak harian: jumlah hari x nominal
            $jumlah = Pembayaran::hitungJumlahMasak($mulai, $selesai, (float) $jenisIuran->nominal);
        } else {
            // Bulanan atau 2 mingguan
            $jumlah = (float) $jenisIuran->nominal;
        }

        $pembayaran = Pembayaran::create([
            'santri_id' => $santri->id,
            'jenis_iuran_id' => $jenisIuran->id,
            'periode_mulai' => $mulai->toDateString(),
            'periode_selesai' => $selesai->toDateString(),
            'jumlah' => $jumlah,
            'status' => 'menunggu',
            'catatan' => $request->catatan,
            'tipe_pembayaran' => 'online',
        ]);

        return redirect()->route('santri.bayar.sukses', $pembayaran)
            ->with('success', "Pengajuan pembayaran {$jenisIuran->nama} berhasil dikirim! Silakan kirim konfirmasi bukti pembayaran ke WhatsApp pengurus.");
    }

    public function sukses(Pembayaran $pembayaran, Request $request): View
    {
        // Pastikan hanya santri pemilik yang dapat melihat
        $santri = $request->user()->santri;
        if (! $santri || $pembayaran->santri_id !== $santri->id) {
            abort(403);
        }

        $pembayaran->load(['jenisIuran', 'santri']);

        // Tentukan nomor WhatsApp penyetuju dari config
        $nomorWa = $pembayaran->jenisIuran->penyetuju === 'bendahara'
            ? config('pondok.wa_bendahara')
            : config('pondok.wa_admin');

        $nomorWaClean = preg_replace('/[^0-9]/', '', $nomorWa);

        $pesanWa = "Assalamu'alaikum, saya {$pembayaran->santri->nama} (NIS: {$pembayaran->santri->nis}) mengajukan pembayaran {$pembayaran->jenisIuran->nama} periode {$pembayaran->periode_mulai->format('d/m/Y')} s/d {$pembayaran->periode_selesai->format('d/m/Y')} sejumlah {$pembayaran->jumlah_format}. Mohon diverifikasi.";

        $waLink = "https://wa.me/{$nomorWaClean}?text=" . urlencode($pesanWa);

        return view('santri.bayar.sukses', compact('pembayaran', 'waLink', 'nomorWa'));
    }

    public function riwayat(Request $request): View
    {
        $santri = $request->user()->santri;
        if (! $santri) {
            return view('dashboard.santri_tanpa_profil');
        }

        $pembayarans = Pembayaran::with(['jenisIuran', 'verifikator'])
            ->where('santri_id', $santri->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('santri.bayar.riwayat', compact('santri', 'pembayarans'));
    }
}

