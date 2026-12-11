<?php

namespace App\Http\Controllers;

use App\Models\JenisIuran;
use App\Models\Pembayaran;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapPembayaranController extends Controller
{
    /**
     * Mempersiapkan query rekap pembayaran dengan filter yang konsisten
     */
    protected function getFilteredRekapQuery(Request $request, $allowedIuranIds)
    {
        $rekapQuery = Pembayaran::with(['santri', 'jenisIuran', 'verifikator'])
            ->whereIn('jenis_iuran_id', $allowedIuranIds);

        // Filter Jenis Iuran
        if ($request->filled('jenis_iuran_id') && $allowedIuranIds->contains($request->jenis_iuran_id)) {
            $rekapQuery->where('jenis_iuran_id', $request->jenis_iuran_id);
        }

        // Filter Jenis Kelamin (Putra / Putri)
        if ($request->filled('jenis_kelamin')) {
            $rekapQuery->whereHas('santri', function ($q) use ($request) {
                $q->where('jenis_kelamin', $request->jenis_kelamin);
            });
        }

        // Filter Status Pembayaran
        if ($request->filled('status')) {
            $rekapQuery->where('status', $request->status);
        } else {
            // Default rekap adalah yang disetujui (lunas)
            $rekapQuery->where('status', 'disetujui');
        }

        // Filter Periode Bulan & Tahun
        if ($request->filled('bulan')) {
            $rekapQuery->whereMonth('periode_mulai', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $rekapQuery->whereYear('periode_mulai', $request->tahun);
        }

        return $rekapQuery;
    }

    /**
     * Dapatkan daftar ID iuran yang diizinkan untuk peran pengguna saat ini
     */
    protected function getAllowedIuranIds(Request $request)
    {
        $user = $request->user();

        if ($user->isBendahara()) {
            return JenisIuran::where('penyetuju', 'bendahara')->pluck('id');
        }

        return JenisIuran::pluck('id');
    }

    /**
     * Halaman Rekapitulasi Pembayaran & Daftar Tunggakan
     * Bendahara HANYA melihat SPP dan Sampah.
     * Admin dan Pengasuh melihat SEMUA.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $allowedIuranIds = $this->getAllowedIuranIds($request);

        // 1. QUERY REKAP PEMBAYARAN
        $rekapQuery = $this->getFilteredRekapQuery($request, $allowedIuranIds);
        $pembayarans = $rekapQuery->orderByDesc('diverifikasi_pada')->paginate(20)->withQueryString();

        // 2. QUERY DAFTAR TUNGGAKAN PERIODE BERJALAN
        $iuranBulanan = JenisIuran::whereIn('id', $allowedIuranIds)
            ->where('periode', 'bulanan')
            ->where('aktif', true)
            ->get();

        $bulanSekarang = now()->month;
        $tahunSekarang = now()->year;

        $tunggakanSantri = [];
        foreach ($iuranBulanan as $iuran) {
            $santriSudahBayarIds = Pembayaran::where('jenis_iuran_id', $iuran->id)
                ->where('status', 'disetujui')
                ->whereMonth('periode_mulai', $bulanSekarang)
                ->whereYear('periode_mulai', $tahunSekarang)
                ->pluck('santri_id');

            $santriMenunggakQuery = Santri::where('status', 'aktif')
                ->whereNotIn('id', $santriSudahBayarIds);

            if ($request->filled('jenis_kelamin')) {
                $santriMenunggakQuery->where('jenis_kelamin', $request->jenis_kelamin);
            }

            $tunggakanSantri[$iuran->id] = [
                'iuran' => $iuran,
                'santris' => $santriMenunggakQuery->orderBy('nama')->get(),
            ];
        }

        $jenisIuranFilter = JenisIuran::whereIn('id', $allowedIuranIds)->get();

        return view('pembayaran.rekap', compact(
            'pembayarans',
            'tunggakanSantri',
            'jenisIuranFilter',
            'user'
        ));
    }

    /**
     * Export Rekap Pembayaran ke format Excel / Spreadsheet (CSV dengan UTF-8 BOM)
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $allowedIuranIds = $this->getAllowedIuranIds($request);
        $query = $this->getFilteredRekapQuery($request, $allowedIuranIds);
        $data = $query->orderBy('diverifikasi_pada', 'desc')->get();

        $filename = 'rekap_pembayaran_ppnu_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // Tulis UTF-8 BOM agar terbaca sempurna di Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header kolom
            fputcsv($handle, [
                'No',
                'Tanggal Verifikasi',
                'NIS',
                'Nama Santri',
                'Jenis Kelamin',
                'Kamar',
                'Kelas',
                'Jenis Iuran',
                'Periode Mulai',
                'Periode Selesai',
                'Nominal / Jumlah',
                'Satuan',
                'Status',
                'Diverifikasi Oleh',
                'Catatan',
            ]);

            $no = 1;
            foreach ($data as $item) {
                fputcsv($handle, [
                    $no++,
                    $item->diverifikasi_pada ? $item->diverifikasi_pada->format('d/m/Y H:i') : '-',
                    $item->santri->nis ?? '-',
                    $item->santri->nama ?? '-',
                    ($item->santri->jenis_kelamin ?? '') === 'L' ? 'Laki-laki (Putra)' : 'Perempuan (Putri)',
                    $item->santri->kamar ?? '-',
                    $item->santri->kelas ?? '-',
                    $item->jenisIuran->nama ?? '-',
                    $item->periode_mulai ? $item->periode_mulai->format('d/m/Y') : '-',
                    $item->periode_selesai ? $item->periode_selesai->format('d/m/Y') : '-',
                    $item->jumlah,
                    $item->jenisIuran->satuan ?? 'rupiah',
                    strtoupper($item->status),
                    $item->verifikator->name ?? 'Sistem',
                    $item->catatan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, $headers);
    }

    /**
     * Cetak / Ekspor Rekap Pembayaran ke format PDF (Print-ready view)
     */
    public function exportPdf(Request $request): View
    {
        $allowedIuranIds = $this->getAllowedIuranIds($request);
        $query = $this->getFilteredRekapQuery($request, $allowedIuranIds);
        $pembayarans = $query->orderBy('diverifikasi_pada', 'desc')->get();

        // Hitung total uang dan total beras
        $totalRupiah = $pembayarans->where('jenisIuran.satuan', 'rupiah')->sum('jumlah');
        $totalBerasKg = $pembayarans->where('jenisIuran.satuan', 'kg')->sum('jumlah');

        $activeIuran = $request->filled('jenis_iuran_id') 
            ? JenisIuran::find($request->jenis_iuran_id) 
            : null;

        return view('pembayaran.cetak_pdf', compact(
            'pembayarans',
            'totalRupiah',
            'totalBerasKg',
            'activeIuran'
        ));
    }
}
