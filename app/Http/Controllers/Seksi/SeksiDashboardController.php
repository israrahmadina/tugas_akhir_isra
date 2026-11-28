<?php

namespace App\Http\Controllers\Seksi;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelaporan;
use App\Models\KelompokUsaha;
use App\Models\Laporan;
use App\Models\RiwayatVerifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SeksiDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $totalJadwal     = JadwalPelaporan::where('user_id_seksi', $user->user_id)->count();
        $jadwalAktif     = JadwalPelaporan::where('user_id_seksi', $user->user_id)
                            ->whereDate('tanggal_mulai', '<=', now())
                            ->whereDate('tanggal_selesai', '>=', now())
                            ->count();
        $jadwalMendatang = JadwalPelaporan::where('user_id_seksi', $user->user_id)
                            ->whereDate('tanggal_mulai', '>', now())
                            ->count();
        $totalKelompok   = KelompokUsaha::count();

        $jadwalTerbaru = JadwalPelaporan::where('user_id_seksi', $user->user_id)
                            ->orderBy('tanggal_mulai', 'desc')
                            ->take(5)
                            ->get();

        // Progress bertahap per jadwal aktif (melapor → diverifikasi → divalidasi)
        $jadwalAktifList = JadwalPelaporan::where('user_id_seksi', $user->user_id)
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->with('kelompoks')
            ->get()
            ->map(function ($jadwal) {
                if ($jadwal->is_semua) {
                    $totalTarget = KelompokUsaha::count();
                    $kelompokIds = KelompokUsaha::pluck('kelompok_id')->toArray();
                } else {
                    $totalTarget = $jadwal->kelompoks->count();
                    $kelompokIds = $jadwal->kelompoks->pluck('kelompok_id')->toArray();
                }

                // Tahap 1: sudah mengirim laporan
                $sudahMelapor = Laporan::where('jadwal_id', $jadwal->jadwal_id)
                    ->whereIn('kelompok_id', $kelompokIds)
                    ->distinct('kelompok_id')
                    ->count('kelompok_id');

                // Tahap 2: sudah diverifikasi penyuluh
                $sudahDiverifikasi = Laporan::where('jadwal_id', $jadwal->jadwal_id)
                    ->whereIn('kelompok_id', $kelompokIds)
                    ->where('status_verifikasi_penyuluh', 'diverifikasi')
                    ->distinct('kelompok_id')
                    ->count('kelompok_id');

                // Tahap 3: sudah divalidasi seksi
                $sudahDivalidasi = Laporan::where('jadwal_id', $jadwal->jadwal_id)
                    ->whereIn('kelompok_id', $kelompokIds)
                    ->where('status_validasi_seksi', 'divalidasi')
                    ->distinct('kelompok_id')
                    ->count('kelompok_id');

                return [
                    'jadwal'            => $jadwal,
                    'totalTarget'       => $totalTarget,
                    'sudahMelapor'      => $sudahMelapor,
                    'sudahDiverifikasi' => $sudahDiverifikasi,
                    'sudahDivalidasi'   => $sudahDivalidasi,
                ];
            });

        // Laporan menunggu validasi seksi:
        // status_verifikasi_penyuluh = diverifikasi, status_validasi_seksi != divalidasi
        $laporanMenungguValidasi = Laporan::with([
                'kelompokUsaha',
                'jadwal',
                'riwayatVerifikasis' => fn($q) => $q->whereNotNull('tanggal_verifikasi')
                                                     ->latest('tanggal_verifikasi'),
                'riwayatVerifikasis.user',
            ])
            ->where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where(function ($q) {
                $q->whereNull('status_validasi_seksi')
                  ->orWhere('status_validasi_seksi', '!=', 'divalidasi');
            })
            ->whereHas('jadwal', fn($q) => $q->where('user_id_seksi', $user->user_id))
            ->orderBy('update_at', 'desc')
            ->take(10)
            ->get();

        // ── GRAFIK SEKSI KPHL: TOTAL PRODUKSI & TARGET TERVALIDASI PER KOMODITAS ──
        // Filter tahun & bulan untuk grafik
        $currentYear = date('Y');
        $selectedYear = $request->input('chart_year', $currentYear);
        $selectedMonth = $request->input('chart_month', 'all');

        // Ambil daftar tahun unik dari data laporan terverifikasi & tervalidasi untuk dropdown filter
        $availableYears = DB::table('laporan')
            ->leftJoin('jadwal_pelaporan', 'laporan.jadwal_id', '=', 'jadwal_pelaporan.jadwal_id')
            ->where('laporan.status_verifikasi_penyuluh', '=', 'diverifikasi')
            ->where('laporan.status_validasi_seksi', '=', 'divalidasi')
            ->selectRaw('EXTRACT(YEAR FROM COALESCE(jadwal_pelaporan.tanggal_mulai, laporan.created_at)) as year')
            ->distinct()
            ->pluck('year')
            ->map(fn($y) => (int)$y)
            ->toArray();

        if (!in_array((int)$currentYear, $availableYears)) {
            $availableYears[] = (int)$currentYear;
        }
        rsort($availableYears);

        $chartQuery = DB::table('laporan')
            ->join('kelompok_usaha', 'laporan.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
            ->join('sub_produk', 'laporan.sub_produk_id', '=', 'sub_produk.sub_produk_id')
            ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
            ->leftJoin('jadwal_pelaporan', 'laporan.jadwal_id', '=', 'jadwal_pelaporan.jadwal_id')
            ->leftJoin('kelompok_usaha_sub_produk', function($join) {
                $join->on('kelompok_usaha_sub_produk.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
                     ->on('kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id');
            })
            ->where('laporan.status_verifikasi_penyuluh', '=', 'diverifikasi')
            ->where('laporan.status_validasi_seksi', '=', 'divalidasi');

        if ($selectedYear && $selectedYear !== 'all') {
            $chartQuery->whereRaw('EXTRACT(YEAR FROM COALESCE(jadwal_pelaporan.tanggal_mulai, laporan.created_at)) = ?', [$selectedYear]);
        }

        if ($selectedMonth && $selectedMonth !== 'all') {
            $chartQuery->whereRaw('EXTRACT(MONTH FROM COALESCE(jadwal_pelaporan.tanggal_mulai, laporan.created_at)) = ?', [$selectedMonth]);
        }

        $laporanPerProduk = $chartQuery->select(
                'sub_produk.sub_produk_id',
                'produk.nama_produk as parent_produk_nama',
                DB::raw("COALESCE(NULLIF(sub_produk.nama_sub_produk, ''), produk.nama_produk) as nama_produk"),
                'sub_produk.satuan',
                'produk.indikator_pelaporan',
                DB::raw('COALESCE(SUM(laporan.jumlah_produksi), 0) as total_produksi_vol'),
                DB::raw('COALESCE(SUM(laporan.jumlah_stup), 0) as total_stup_vol'),
                DB::raw('COALESCE(SUM(COALESCE(laporan.jumlah_wni, 0) + COALESCE(laporan.jumlah_wna, 0)), 0) as total_pengunjung_vol'),
                DB::raw('COALESCE(SUM(laporan.target_laporan), SUM(kelompok_usaha_sub_produk.target_sub_produk), 0) as total_target'),
                DB::raw('COUNT(DISTINCT kelompok_usaha.kelompok_id) as total_kelompok'),
                DB::raw('COUNT(laporan.laporan_id) as jumlah_laporan')
            )
            ->groupBy(
                'sub_produk.sub_produk_id',
                'sub_produk.nama_sub_produk',
                'produk.nama_produk',
                'sub_produk.satuan',
                'produk.indikator_pelaporan'
            )
            ->get();

        // Rincian kelompok binaan per sub-produk (hanya dari laporan tervalidasi)
        foreach ($laporanPerProduk as $item) {
            if ($item->indikator_pelaporan === 'stup') {
                $item->total_produksi = (float)$item->total_produksi_vol;
                $item->total_stup = (float)$item->total_stup_vol;
                $item->menggunakan_stup = true;
                $item->menggunakan_pengunjung = false;
            } elseif ($item->indikator_pelaporan === 'pengunjung') {
                $item->total_produksi = (float)$item->total_pengunjung_vol;
                $item->satuan = 'Orang';
                $item->menggunakan_stup = false;
                $item->menggunakan_pengunjung = true;
            } else {
                $item->total_produksi = (float)$item->total_produksi_vol;
                $item->menggunakan_stup = false;
                $item->menggunakan_pengunjung = false;
            }

            $rincianQuery = DB::table('kelompok_usaha_sub_produk')
                ->join('kelompok_usaha', 'kelompok_usaha_sub_produk.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
                ->leftJoin('laporan', function($join) use ($item) {
                    $join->on('laporan.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
                         ->where('laporan.sub_produk_id', '=', $item->sub_produk_id)
                         ->where('laporan.status_verifikasi_penyuluh', '=', 'diverifikasi')
                         ->where('laporan.status_validasi_seksi', '=', 'divalidasi');
                })
                ->leftJoin('jadwal_pelaporan', 'laporan.jadwal_id', '=', 'jadwal_pelaporan.jadwal_id')
                ->where('kelompok_usaha_sub_produk.sub_produk_id', $item->sub_produk_id);

            if ($selectedYear && $selectedYear !== 'all') {
                $rincianQuery->where(function($q) use ($selectedYear) {
                    $q->whereNull('laporan.laporan_id')
                      ->orWhereRaw('EXTRACT(YEAR FROM COALESCE(jadwal_pelaporan.tanggal_mulai, laporan.created_at)) = ?', [$selectedYear]);
                });
            }
            if ($selectedMonth && $selectedMonth !== 'all') {
                $rincianQuery->where(function($q) use ($selectedMonth) {
                    $q->whereNull('laporan.laporan_id')
                      ->orWhereRaw('EXTRACT(MONTH FROM COALESCE(jadwal_pelaporan.tanggal_mulai, laporan.created_at)) = ?', [$selectedMonth]);
                });
            }

            $rincianList = $rincianQuery->select(
                    'kelompok_usaha.nama_usaha',
                    DB::raw('COALESCE(SUM(laporan.jumlah_produksi), 0) as total_produksi_raw'),
                    DB::raw('COALESCE(SUM(laporan.jumlah_stup), 0) as total_stup_raw'),
                    DB::raw('COALESCE(SUM(laporan.jumlah_wni), 0) as total_wni_raw'),
                    DB::raw('COALESCE(SUM(laporan.jumlah_wna), 0) as total_wna_raw'),
                    DB::raw('COALESCE(SUM(COALESCE(laporan.jumlah_wni, 0) + COALESCE(laporan.jumlah_wna, 0)), 0) as total_pengunjung_raw'),
                    DB::raw('COALESCE(MAX(laporan.target_laporan), MAX(kelompok_usaha_sub_produk.target_sub_produk), 0) as total_target_raw')
                )
                ->groupBy('kelompok_usaha.kelompok_id', 'kelompok_usaha.nama_usaha')
                ->get()
                ->map(function($r) use ($item) {
                    $r->total_produksi_kelompok = (float)$r->total_produksi_raw;
                    $r->total_stup_kelompok = (float)$r->total_stup_raw;
                    $r->total_wni_kelompok = (float)$r->total_wni_raw;
                    $r->total_wna_kelompok = (float)$r->total_wna_raw;
                    $r->total_pengunjung_kelompok = (float)$r->total_pengunjung_raw;
                    $r->total_target_kelompok = (float)$r->total_target_raw;
                    return $r;
                });

            $item->rincian_kelompok = $rincianList;
        }

        // Skala maksimum Y-Axis
        $maxJumlah = 1;
        foreach ($laporanPerProduk as $item) {
            $maxVal = max((float)$item->total_produksi, (float)$item->total_target);
            if ($maxVal > $maxJumlah) {
                $maxJumlah = $maxVal;
            }
        }

        return view('seksi.dashboard_seksi', compact(
            'totalJadwal',
            'jadwalAktif',
            'jadwalMendatang',
            'totalKelompok',
            'jadwalTerbaru',
            'jadwalAktifList',
            'laporanMenungguValidasi',
            'laporanPerProduk',
            'maxJumlah',
            'availableYears',
            'selectedYear',
            'selectedMonth'
        ));
    }

    public function riwayat(Request $request)
    {
        return app(\App\Http\Controllers\Kphl\KphlDashboardController::class)->riwayat($request);
    }

    public function downloadLaporan(Request $request)
    {
        return app(\App\Http\Controllers\Kphl\KphlDashboardController::class)->downloadLaporan($request);
    }
}
