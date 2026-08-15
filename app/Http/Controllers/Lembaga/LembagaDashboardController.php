<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\KelompokUsaha;
use App\Models\Penyuluh;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class LembagaDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $lembaga = $user->lembaga;

        $registeredProducts = Produk::with(['kategoriProduk', 'subProduks'])->get()->map(function($p) {
            return [
                'produk_id' => $p->produk_id,
                'nama_produk' => $p->nama_produk,
                'kategori_produk' => $p->kategoriProduk->nama_kategori ?? null,
                'menggunakan_stup' => (bool)$p->menggunakan_stup,
                'menggunakan_pengunjung' => (bool)$p->menggunakan_pengunjung,
                'menggunakan_target' => (bool)$p->menggunakan_target,
                'sub_produks' => $p->subProduks->map(function($sp) {
                    return [
                        'sub_produk_id' => $sp->sub_produk_id,
                        'nama_sub_produk' => $sp->nama_sub_produk,
                        'satuan' => $sp->satuan,
                    ];
                })->toArray(),
            ];
        });

        if ($lembaga) {
            $kelompokQuery = KelompokUsaha::where('lembaga_id', $lembaga->lembaga_id);
            $kelompokIds = $kelompokQuery->pluck('kelompok_id');
            $totalKelompok = $kelompokIds->count();
            
            $totalPenyuluh = KelompokUsaha::where('lembaga_id', $lembaga->lembaga_id)
                ->whereNotNull('nip_penyuluh')
                ->distinct('nip_penyuluh')
                ->count('nip_penyuluh');

            $totalLaporan = Laporan::whereIn('kelompok_id', $kelompokIds)->count();

            $totalProduksi = Laporan::whereIn('kelompok_id', $kelompokIds)
                ->where('status_verifikasi_penyuluh', 'diverifikasi')
                ->where('status_validasi_seksi', 'divalidasi')
                ->sum('jumlah_produksi');

            $laporanTerbaru = Laporan::whereIn('kelompok_id', $kelompokIds)
                ->with(['kelompokBinaan', 'subProduk.produk'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $allValidReports = Laporan::with(['subProduk.produk', 'kelompokUsaha', 'jadwal'])
                ->whereIn('kelompok_id', $kelompokIds)
                ->where('status_verifikasi_penyuluh', 'diverifikasi')
                ->where('status_validasi_seksi', 'divalidasi')
                ->get()
                ->map(function($l) {
                    $carbonDate = $l->jadwal 
                        ? \Carbon\Carbon::parse($l->jadwal->tanggal_mulai)
                        : \Carbon\Carbon::parse($l->created_at);
                    $tahun = $carbonDate->year;
                    $bulan = $carbonDate->month;
                        
                    return [
                        'laporan_id' => $l->laporan_id,
                        'kelompok_id' => $l->kelompok_id,
                        'nama_usaha' => $l->kelompokUsaha->nama_usaha ?? '-',
                        'produk_id' => $l->subProduk->produk_id ?? null,
                        'nama_produk' => $l->subProduk && $l->subProduk->nama_sub_produk 
                            ? ($l->subProduk->produk->nama_produk ?? '') . ' - ' . $l->subProduk->nama_sub_produk 
                            : ($l->subProduk->produk->nama_produk ?? '-'),
                        'nama_produk_singkat' => $l->subProduk && $l->subProduk->nama_sub_produk 
                            ? $l->subProduk->nama_sub_produk 
                            : ($l->subProduk->produk->nama_produk ?? '-'),
                        'kategori_produk' => $l->subProduk->produk->kategoriProduk->nama_kategori ?? null,
                        'satuan' => $l->subProduk->satuan ?? '',
                        'tahun' => $tahun,
                        'bulan' => $bulan,
                        'jumlah_produksi' => (int)$l->jumlah_produksi,
                        'jumlah_stup' => (int)$l->jumlah_stup,
                        'jumlah_wna' => (int)($l->jumlah_wna ?? 0),
                        'jumlah_wni' => (int)($l->jumlah_wni ?? 0),
                        'menggunakan_stup' => (bool)($l->subProduk->produk->menggunakan_stup ?? false),
                        'menggunakan_pengunjung' => (bool)($l->subProduk->produk->menggunakan_pengunjung ?? false),
                    ];
                });

            $availableYears = $allValidReports->pluck('tahun')->unique()->sortDesc()->values()->toArray();
            if (empty($availableYears)) {
                $availableYears = [2026];
            }
        } else {
            $totalKelompok = 0;
            $totalPenyuluh = 0;
            $totalLaporan = 0;
            $totalProduksi = 0;
            $laporanTerbaru = collect();
            $allValidReports = collect();
            $availableYears = [2026];
        }

        return view('lembaga.dashboard_lembaga', compact(
            'totalLaporan',
            'totalKelompok',
            'totalPenyuluh',
            'totalProduksi',
            'laporanTerbaru',
            'allValidReports',
            'registeredProducts',
            'availableYears'
        ));
    }
}
