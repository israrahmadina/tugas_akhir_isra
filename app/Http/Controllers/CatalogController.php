<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\Laporan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function index()
    {
        // 1. Fetch all Kelompok Usaha with their products, categories, penyuluh pendamping, and verified reports
        $kelompokUsahaList = KelompokUsaha::with([
            'produk.subProduks',
            'produk.kategoriProduk',
            'subProduk',
            'subProduks.produk.kategoriProduk',
            'penyuluh.user',
            'user',
            'laporans' => function ($query) {
                $query->where('status_verifikasi_penyuluh', 'diverifikasi')
                      ->where('status_validasi_seksi', 'divalidasi')
                      ->orderBy('created_at', 'desc');
            },
            'laporans.jadwal',
            'laporans.subProduk'
        ])->get();

        // 2. Load categories from database
        $categories = KategoriProduk::pluck('nama_kategori');

        // 3. Compute global stats for the catalog banner
        $totalKelompok = $kelompokUsahaList->count();
        
        $totalProduksi = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->sum('jumlah_produksi');

        $totalKategori = $categories->count();
        
        // Total distinct products
        $totalProduk = Produk::count();
        
        // Total verified reports count
        $totalLaporan = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->count();
        
        // Product names for filter dropdown
        $produkNames = Produk::pluck('nama_produk');

        // 4. Map the groups to include calculated data like total production volume
        $kelompokUsahaList->map(function ($kelompok) {
            // Sum verified production
            $kelompok->total_produksi = $kelompok->laporans->sum('jumlah_produksi');
            
            // Get unit (satuan) from sub_produk, fallback to product's first sub_produk
            $kelompok->satuan = $kelompok->subProduk?->satuan ?? ($kelompok->subProduks->first()?->satuan ?? ($kelompok->produk?->subProduks?->first()?->satuan ?? 'unit'));
            
            // Set cover photo from the first product row with a photo
            $firstSubWithFoto = $kelompok->subProduks->first(function ($sp) {
                return !empty($sp->pivot->foto_produk);
            });
            $kelompok->foto_cover = $firstSubWithFoto ? $firstSubWithFoto->pivot->foto_produk : $kelompok->foto_produk;

            return $kelompok;
        });

        // 5. Fetch valid reports for chart
        $allValidReports = Laporan::with(['subProduk.produk', 'kelompokUsaha', 'jadwal'])
            ->where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->get()
            ->map(function($l) {
                $carbonDate = $l->jadwal 
                    ? \Carbon\Carbon::parse($l->jadwal->tanggal_mulai)
                    : \Carbon\Carbon::parse($l->created_at);
                $tahun = $carbonDate->year;
                $bulan = $carbonDate->month;

                $targetVal = (float)($l->target_laporan ?? 0);
                if ($targetVal <= 0 && $l->kelompok_id && $l->sub_produk_id) {
                    $targetVal = (float)(DB::table('kelompok_usaha_sub_produk')
                        ->where('kelompok_id', $l->kelompok_id)
                        ->where('sub_produk_id', $l->sub_produk_id)
                        ->value('target_sub_produk') ?? 0);
                }
                    
                return [
                    'laporan_id' => $l->laporan_id,
                    'kelompok_id' => $l->kelompok_id,
                    'nama_usaha' => $l->kelompokUsaha->nama_usaha ?? '-',
                    'jenis_kelompok_binaan' => $l->kelompokUsaha->jenis_kelompok_binaan ?? 'KTH',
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
                    'jumlah_produksi' => (float)($l->jumlah_produksi ?? 0),
                    'target_laporan' => $targetVal,
                    'jumlah_stup' => (int)($l->jumlah_stup ?? 0),
                    'jumlah_wna' => (int)($l->jumlah_wna ?? 0),
                    'jumlah_wni' => (int)($l->jumlah_wni ?? 0),
                ];
            });

        // 6. Fetch registered products for chart structure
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

        // 7. Map kelompok usaha data array for frontend JavaScript modal & side panel
        $kelompokDataList = $kelompokUsahaList->map(function ($kelompok) {
            $prodList = $kelompok->subProduks->map(fn($sp) => $sp->nama_sub_produk ?: ($sp->produk->nama_produk ?? ''))->filter()->values()->toArray();
            $katList = $kelompok->subProduks->map(fn($sp) => $sp->produk->kategoriProduk->nama_kategori ?? '')->filter()->unique()->values()->toArray();

            return [
                'id' => $kelompok->kelompok_id,
                'nama_usaha' => $kelompok->nama_usaha,
                'binaan' => $kelompok->jenis_kelompok_binaan,
                'skema' => $kelompok->skema ?? '-',
                'produk' => implode(', ', $prodList) ?: '-',
                'kategori' => implode(' / ', $katList) ?: 'Umum',
                'deskripsi' => $kelompok->deskripsi ?? 'Belum ada deskripsi usaha.',
                'legalitas' => $kelompok->legalitas_perizinan ?? '-',
                'alamat' => $kelompok->formatted_alamat,
                'penyuluh' => $kelompok->penyuluh?->user?->nama ?? '-',
                'penyuluh_nip' => $kelompok->penyuluh?->nip_penyuluh ?? '-',
                'total_produksi' => number_format($kelompok->total_produksi) . ' ' . strtoupper($kelompok->satuan),
                'contact_person' => $kelompok->user->contact_person ?? null,
                'contact_nama' => $kelompok->user->nama ?? null,
                'foto' => $kelompok->foto_cover ? asset('storage/' . $kelompok->foto_cover) : null,
                'sub_produks' => $kelompok->subProduks->map(function ($sp) {
                    return [
                        'nama' => $sp->nama_sub_produk ?: ($sp->produk->nama_produk ?? ''),
                        'foto' => $sp->pivot->foto_produk ? asset('storage/' . $sp->pivot->foto_produk) : null
                    ];
                })->toArray(),
                'laporans' => $kelompok->laporans->map(function ($l) {
                    return [
                        'periode' => $l->jadwal ? \Carbon\Carbon::parse($l->jadwal->tanggal_mulai)->translatedFormat('F Y') : \Carbon\Carbon::parse($l->created_at)->translatedFormat('F Y'),
                        'jumlah' => number_format($l->jumlah_produksi) . ' ' . ($l->subProduk?->satuan ?? ''),
                        'stup' => $l->jumlah_stup ? number_format($l->jumlah_stup) : '-',
                    ];
                })->toArray()
            ];
        })->values()->toArray();

        // 8. Get available years
        $availableYears = $allValidReports->pluck('tahun')->unique()->sortDesc()->values()->toArray();
        if (empty($availableYears)) {
            $availableYears = [date('Y')];
        }

        return view('catalog', compact(
            'kelompokUsahaList',
            'kelompokDataList',
            'categories',
            'totalKelompok',
            'totalProduksi',
            'totalKategori',
            'totalProduk',
            'totalLaporan',
            'produkNames',
            'allValidReports',
            'registeredProducts',
            'availableYears'
        ));
    }
}
