<?php

namespace App\Http\Controllers\Penyuluh;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\KelompokUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenyuluhDashboardController extends Controller
{
    public function index()
    {
        $penyuluh = Auth::user()->penyuluh;
        
        if (!$penyuluh) {
            Auth::logout();
            return redirect('/login')->withErrors(['error' => 'Profil penyuluh tidak ditemukan.']);
        }

        $nip_penyuluh = $penyuluh->nip_penyuluh;

        // Total Kelompok Binaan (Kelompok Usaha)
        $totalKelompok = KelompokUsaha::where('nip_penyuluh', $nip_penyuluh)->count();

        // Statistik Pelaporan
        $pelaporanQuery = Laporan::whereHas('kelompokUsaha', function ($query) use ($nip_penyuluh) {
            $query->where('nip_penyuluh', $nip_penyuluh);
        });

        $pending = (clone $pelaporanQuery)->where('status_verifikasi_penyuluh', 'pending')->count();
        $verified = (clone $pelaporanQuery)->where('status_verifikasi_penyuluh', 'diverifikasi')->count();
        $rejected = (clone $pelaporanQuery)->where('status_verifikasi_penyuluh', 'ditolak')->count();

        // Pelaporan Terbaru
        $pelaporan = (clone $pelaporanQuery)->with('kelompokUsaha.subProduk', 'kelompokUsaha.produk', 'jadwal')
            ->latest()
            ->limit(10)
            ->get();

        // Ambil sebaran produk per kelompok binaan penyuluh ini
        $kelompokList = KelompokUsaha::where('nip_penyuluh', $nip_penyuluh)
            ->with(['subProduks.produk', 'laporans'])
            ->get();

        // Grafik: Total Produksi & Target per Komoditas / Sub-Produk kelompok binaan penyuluh ini
        // HANYA MENAMPILKAN PRODUK/KOMODITAS YANG SUDAH MEMILIKI LAPORAN DIVERIFIKASI (PENYULUH) DAN DIVALIDASI (SEKSI)
        $laporanPerProduk = DB::table('laporan')
            ->join('kelompok_usaha', 'laporan.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
            ->join('sub_produk', 'laporan.sub_produk_id', '=', 'sub_produk.sub_produk_id')
            ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
            ->leftJoin('kelompok_usaha_sub_produk', function($join) {
                $join->on('kelompok_usaha_sub_produk.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
                     ->on('kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id');
            })
            ->where('kelompok_usaha.nip_penyuluh', $nip_penyuluh)
            ->where('laporan.status_verifikasi_penyuluh', '=', 'diverifikasi')
            ->where('laporan.status_validasi_seksi', '=', 'divalidasi')
            ->select(
                'sub_produk.sub_produk_id',
                'produk.nama_produk as parent_produk_nama',
                DB::raw("COALESCE(NULLIF(sub_produk.nama_sub_produk, ''), produk.nama_produk) as nama_produk"),
                'sub_produk.satuan',
                'produk.indikator_pelaporan',
                DB::raw('COALESCE(SUM(laporan.jumlah_produksi), 0) as total_produksi'),
                DB::raw('COALESCE(SUM(laporan.target_laporan), SUM(kelompok_usaha_sub_produk.target_sub_produk), 0) as total_target'),
                DB::raw('COUNT(DISTINCT kelompok_usaha.kelompok_id) as total_kelompok'),
                DB::raw('COUNT(laporan.laporan_id) as jumlah_laporan')
            )
            ->groupBy('sub_produk.sub_produk_id', 'sub_produk.nama_sub_produk', 'produk.nama_produk', 'sub_produk.satuan', 'produk.indikator_pelaporan')
            ->orderByDesc('total_produksi')
            ->get();

        // Ambil rincian kelompok dan jumlah produksinya per sub produk (hanya dari laporan diverifikasi & divalidasi)
        foreach ($laporanPerProduk as $item) {
            $rincianKelompok = DB::table('kelompok_usaha_sub_produk')
                ->join('kelompok_usaha', 'kelompok_usaha_sub_produk.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
                ->leftJoin('laporan', function($join) use ($item) {
                    $join->on('laporan.kelompok_id', '=', 'kelompok_usaha.kelompok_id')
                         ->where('laporan.sub_produk_id', '=', $item->sub_produk_id)
                         ->where('laporan.status_verifikasi_penyuluh', '=', 'diverifikasi')
                         ->where('laporan.status_validasi_seksi', '=', 'divalidasi');
                })
                ->where('kelompok_usaha.nip_penyuluh', $nip_penyuluh)
                ->where('kelompok_usaha_sub_produk.sub_produk_id', $item->sub_produk_id)
                ->select(
                    'kelompok_usaha.nama_usaha',
                    DB::raw('COALESCE(SUM(laporan.jumlah_produksi), 0) as total_produksi_kelompok')
                )
                ->groupBy('kelompok_usaha.kelompok_id', 'kelompok_usaha.nama_usaha')
                ->get();

            $item->rincian_kelompok = $rincianKelompok;
        }

        // Cari max nilai tertinggi antara total_produksi dan total_target untuk skala grafik
        $maxJumlah = 1;
        foreach ($laporanPerProduk as $item) {
            $maxVal = max((float)$item->total_produksi, (float)$item->total_target);
            if ($maxVal > $maxJumlah) {
                $maxJumlah = $maxVal;
            }
        }

        return view('penyuluh.dashboard_penyuluh', compact(
            'totalKelompok', 
            'pending', 
            'verified', 
            'rejected', 
            'pelaporan',
            'laporanPerProduk',
            'maxJumlah',
            'kelompokList'
        ));
    }
}
