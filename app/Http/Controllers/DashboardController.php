<?php

namespace App\Http\Controllers;

use App\Models\Asatidz;
use App\Models\Berita;
use App\Models\JadwalPiket;
use App\Models\JenisIuran;
use App\Models\Pembayaran;
use App\Models\ProfilPondok;
use App\Models\Program;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Mengarahkan pengguna ke dashboard sesuai perannya.
     */
    public function index(Request $request): RedirectResponse
    {
        $role = $request->user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pengasuh' => redirect()->route('pengasuh.dashboard'),
            'bendahara' => redirect()->route('bendahara.dashboard'),
            'santri' => redirect()->route('santri.dashboard'),
            default => abort(403, 'Peran tidak dikenali.'),
        };
    }

    /**
     * Dashboard Administrator
     */
    public function admin(): View
    {
        $totalSantri = Santri::count();
        $totalSantriPutra = Santri::where('jenis_kelamin', 'L')->count();
        $totalSantriPutri = Santri::where('jenis_kelamin', 'P')->count();
        $totalAsatidz = Asatidz::count();
        $totalBerita = Berita::count();
        $totalProgram = Program::count();
        $totalProfil = ProfilPondok::count();

        // Pembayaran yang menjadi wewenang verifikasi Admin: Masak & Beras
        $iuranAdminIds = JenisIuran::where('penyetuju', 'admin')->pluck('id');
        $menungguVerifikasi = Pembayaran::whereIn('jenis_iuran_id', $iuranAdminIds)
            ->where('status', 'menunggu')
            ->count();

        $pembayaranTerbaru = Pembayaran::with(['santri', 'jenisIuran'])
            ->whereIn('jenis_iuran_id', $iuranAdminIds)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $piketHariIni = JadwalPiket::with('santri')
            ->whereDate('tanggal', now()->toDateString())
            ->get();

        return view('dashboard.admin', compact(
            'totalSantri',
            'totalSantriPutra',
            'totalSantriPutri',
            'totalAsatidz',
            'totalBerita',
            'totalProgram',
            'totalProfil',
            'menungguVerifikasi',
            'pembayaranTerbaru',
            'piketHariIni'
        ));
    }

    /**
     * Dashboard Pengasuh Pondok
     */
    public function pengasuh(): View
    {
        $totalSantri = Santri::count();
        $totalSantriPutra = Santri::where('jenis_kelamin', 'L')->count();
        $totalSantriPutri = Santri::where('jenis_kelamin', 'P')->count();
        $totalProgram = Program::where('aktif', true)->count();
        $totalAsatidz = Asatidz::count();

        // Rekap ringkas pembayaran
        $totalDisetujuiRupiah = Pembayaran::where('status', 'disetujui')
            ->whereHas('jenisIuran', fn ($q) => $q->where('satuan', 'rupiah'))
            ->sum('jumlah');

        $totalDisetujuiBerasKg = Pembayaran::where('status', 'disetujui')
            ->whereHas('jenisIuran', fn ($q) => $q->where('satuan', 'kg'))
            ->sum('jumlah');

        $pembayaranTerbaru = Pembayaran::with(['santri', 'jenisIuran', 'verifikator'])
            ->where('status', 'disetujui')
            ->orderByDesc('diverifikasi_pada')
            ->take(8)
            ->get();

        $pembayaranTerakhir = $pembayaranTerbaru;

        return view('dashboard.pengasuh', compact(
            'totalSantri',
            'totalSantriPutra',
            'totalSantriPutri',
            'totalProgram',
            'totalAsatidz',
            'totalDisetujuiRupiah',
            'totalDisetujuiBerasKg',
            'pembayaranTerbaru',
            'pembayaranTerakhir'
        ));
    }

    /**
     * Dashboard Bendahara Pondok
     */
    public function bendahara(): View
    {
        // Wewenang bendahara HANYA: SPP dan Sampah
        $iuranBendaharaIds = JenisIuran::where('penyetuju', 'bendahara')->pluck('id');

        $menungguVerifikasi = Pembayaran::whereIn('jenis_iuran_id', $iuranBendaharaIds)
            ->where('status', 'menunggu')
            ->count();

        $totalSppBulanIni = Pembayaran::where('status', 'disetujui')
            ->whereHas('jenisIuran', fn ($q) => $q->where('nama', 'like', '%SPP%'))
            ->whereMonth('periode_mulai', now()->month)
            ->whereYear('periode_mulai', now()->year)
            ->sum('jumlah');

        $totalSampahBulanIni = Pembayaran::where('status', 'disetujui')
            ->whereHas('jenisIuran', fn ($q) => $q->where('nama', 'like', '%Sampah%'))
            ->whereMonth('periode_mulai', now()->month)
            ->whereYear('periode_mulai', now()->year)
            ->sum('jumlah');

        $pengajuanMenunggu = Pembayaran::with(['santri', 'jenisIuran'])
            ->whereIn('jenis_iuran_id', $iuranBendaharaIds)
            ->where('status', 'menunggu')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        return view('dashboard.bendahara', compact(
            'menungguVerifikasi',
            'totalSppBulanIni',
            'totalSampahBulanIni',
            'pengajuanMenunggu'
        ));
    }

    /**
     * Dashboard Santri
     */
    public function santri(Request $request): View
    {
        $user = $request->user();
        $santri = $user->santri;

        if (! $santri) {
            return view('dashboard.santri_tanpa_profil');
        }

        // Riwayat pembayaran santri ini
        $riwayatPembayaran = Pembayaran::with('jenisIuran')
            ->where('santri_id', $santri->id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Jadwal piket santri ini, diurutkan berdasarkan tanggal
        $jadwalPiket = JadwalPiket::where('santri_id', $santri->id)
            ->whereDate('tanggal', '>=', now()->subDays(2)->toDateString())
            ->orderBy('tanggal', 'asc')
            ->take(10)
            ->get();

        $jenisIuranAktif = JenisIuran::where('aktif', true)->get();

        // Jadwal Ngaji Resmi Kelas Alfiyah (Diampu Pengasuh Kyai Dr. Asep Sunarko, M.Pd.I)
        $jadwalAlfiyah = [
            'Senin' => [
                'asar' => 'Ibnu Aqil',
                'maghrib' => '—',
                'isya' => 'Alfiyah',
                'pengampu' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
            ],
            'Selasa' => [
                'asar' => 'Alfiyah',
                'maghrib' => '—',
                'isya' => 'Ibnu Aqil',
                'pengampu' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
            ],
            'Rabu' => [
                'asar' => 'Alfiyah',
                'maghrib' => '—',
                'isya' => 'Ibnu Aqil',
                'pengampu' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
            ],
            'Kamis' => [
                'asar' => 'Alfiyah',
                'maghrib' => '—',
                'isya' => 'Ibnu Aqil',
                'pengampu' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
            ],
            'Jumat' => [
                'asar' => 'Alfiyah',
                'maghrib' => 'Burdah',
                'isya' => 'NU Got Talent',
                'pengampu' => 'Pengasuh & Pengurus',
            ],
            'Sabtu' => [
                'asar' => 'Alfiyah',
                'maghrib' => '—',
                'isya' => 'Ibnu Aqil',
                'pengampu' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
            ],
            'Minggu' => [
                'asar' => 'Ibnu Aqil',
                'maghrib' => 'Ibnu Aqil',
                'isya' => 'Ibnu Aqil',
                'pengampu' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
            ],
        ];

        // Jadwal Ngaji Resmi Kelas Miah
        $jadwalMiah = [
            'Senin' => [
                'maghrib' => 'Adabut Ta\'lim',
                'pengampu_maghrib' => 'Umar Said Assegaf',
                'isya' => 'Jurumiyah',
                'pengampu_isya' => 'Rendi Setiyawan',
            ],
            'Selasa' => [
                'maghrib' => 'Khulasoh',
                'pengampu_maghrib' => 'Siti Nurul Anjani Safitri',
                'isya' => 'Lubabul Hadits',
                'pengampu_isya' => 'Nadia Nurul Aini',
            ],
            'Rabu' => [
                'maghrib' => 'Fathul Mu\'in',
                'pengampu_maghrib' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
                'isya' => 'Ayuhal Walad',
                'pengampu_isya' => 'Latifah Munawaroh',
            ],
            'Kamis' => [
                'maghrib' => 'Fathul Mu\'in',
                'pengampu_maghrib' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
                'isya' => 'Al-Qur\'an + Tajwid',
                'pengampu_isya' => 'Nyai Sofhaturrohmah / Dwi Ayu',
            ],
            'Jumat' => [
                'maghrib' => 'Burdah',
                'pengampu_maghrib' => 'Jamaah Santri',
                'isya' => 'NU Got Talent',
                'pengampu_isya' => 'Pentas Kreasi Santri',
            ],
            'Sabtu' => [
                'maghrib' => 'Fathul Mu\'in',
                'pengampu_maghrib' => 'Kyai Dr. Asep Sunarko, M.Pd.I',
                'isya' => 'Al-Qur\'an + Tajwid',
                'pengampu_isya' => 'Nyai Sofhaturrohmah / Dwi Ayu',
            ],
            'Minggu' => [
                'maghrib' => 'Tirakat',
                'pengampu_maghrib' => 'Riyadhah Santri',
                'isya' => 'Tirakat',
                'pengampu_isya' => 'Riyadhah Santri',
            ],
        ];

        // Kajian Akbar Sentral Semua Kelas oleh Pengasuh
        $kajianUmum = [
            [
                'kitab' => 'Tafsir Jalalain',
                'waktu' => 'Ba\'da Shubuh (05.15 - 06.30 WIB)',
                'pengampu' => 'Dr. Asep Sunarko, M.Pd.I.',
                'peserta' => 'Semua Kelas (Santri Putra & Putri)',
                'keterangan' => 'Kajian akbar tafsir Al-Qur\'an salafiyah',
            ],
            [
                'kitab' => 'Fathul Mu\'in',
                'waktu' => 'Rabu, Kamis, Sabtu Ba\'da Maghrib',
                'pengampu' => 'Dr. Asep Sunarko, M.Pd.I.',
                'peserta' => 'Semua Kelas (Santri Putra & Putri)',
                'keterangan' => 'Pendalaman fiqih madzhab Syafi\'i muta\'akhirin',
            ],
        ];

        // Nama hari ini dalam bahasa Indonesia
        $hariIni = match (now()->dayOfWeekIso) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
            default => 'Senin',
        };

        return view('dashboard.santri', compact(
            'santri',
            'riwayatPembayaran',
            'jadwalPiket',
            'jenisIuranAktif',
            'jadwalAlfiyah',
            'jadwalMiah',
            'kajianUmum',
            'hariIni'
        ));
    }
}

