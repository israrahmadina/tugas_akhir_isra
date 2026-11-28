<?php

namespace App\Http\Controllers\Kphl;

use App\Http\Controllers\Controller;
use App\Models\KelompokUsaha;
use App\Models\Penyuluh;
use App\Models\Laporan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class KphlDashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. General Stats
        $totalKelompok = KelompokUsaha::count();
        $totalPenyuluh = Penyuluh::count();
        
        $totalLaporanValid = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->count();

        $totalLaporan = Laporan::count();

        $totalProduksi = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->sum('jumlah_produksi');

        $totalPengunjung = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->sum(DB::raw('COALESCE(jumlah_wni, 0) + COALESCE(jumlah_wna, 0)'));

        $latestLaporans = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->select('kelompok_id', DB::raw('MAX(laporan_id) as max_id'))
            ->groupBy('kelompok_id');

        $totalStup = Laporan::joinSub($latestLaporans, 'latest', function($join) {
                $join->on('laporan.laporan_id', '=', 'latest.max_id');
            })
            ->sum('jumlah_stup');

        // 2. GRAFIK KPHL: TOTAL PRODUKSI & TARGET TERVALIDASI PER KOMODITAS (SEMUA KELOMPOK & PRODUK)
        $currentYear = date('Y');
        $selectedYear = $request->input('chart_year', $currentYear);
        $selectedMonth = $request->input('chart_month', 'all');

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

        $maxJumlah = 1;
        foreach ($laporanPerProduk as $item) {
            $maxVal = max((float)$item->total_produksi, (float)$item->total_target);
            if ($maxVal > $maxJumlah) {
                $maxJumlah = $maxVal;
            }
        }

        return view('kphl.dashboard_kphl', compact(
            'totalKelompok',
            'totalPenyuluh',
            'totalLaporan',
            'totalLaporanValid',
            'totalProduksi',
            'totalPengunjung',
            'totalStup',
            'laporanPerProduk',
            'maxJumlah',
            'availableYears',
            'selectedYear',
            'selectedMonth'
        ));
    }

   
    public function riwayat()
    {
        $laporanKupsBulan = Laporan::with([
            'subProduk.produk',
            'kelompokUsaha',
            'jadwal',
            'riwayatVerifikasis.user',
            'buktis'
        ])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($l) {
            $carbonDate = $l->jadwal
                ? \Carbon\Carbon::parse($l->jadwal->tanggal_mulai)
                : \Carbon\Carbon::parse($l->created_at);

            return [
                'laporan_id' => $l->laporan_id,
                'kelompok_id' => $l->kelompok_id,
                'produk_id' => $l->subProduk->produk_id ?? null,
                'nama_usaha' => $l->kelompokUsaha->nama_usaha ?? '-',
                'nama_produk' => $l->subProduk && $l->subProduk->nama_sub_produk
                    ? ($l->subProduk->produk->nama_produk ?? '') . ' - ' . $l->subProduk->nama_sub_produk
                    : ($l->subProduk->produk->nama_produk ?? '-'),
                'satuan' => $l->subProduk->satuan ?? ($l->subProduk->produk->satuan ?? ''),
                'bulan' => $carbonDate->translatedFormat('F Y'),
                'tahun' => $carbonDate->year,
                'bulan_angka' => $carbonDate->month,
                'subjek' => $l->jadwal->subjek ?? 'Laporan Mandiri',
                'jumlah_produksi' => (int)$l->jumlah_produksi,
                'jumlah_stup' => $l->jumlah_stup,
                'jumlah_wna' => $l->jumlah_wna,
                'jumlah_wni' => $l->jumlah_wni,
                'status_verifikasi_penyuluh' => $l->status_verifikasi_penyuluh,
                'status_validasi_seksi' => $l->status_validasi_seksi,
                'created_at' => optional($l->created_at)->toIso8601String(),
                'riwayat_verifikasis' => $l->riwayatVerifikasis,
                'buktis' => $l->buktis,
                'menggunakan_pengunjung' => (bool)($l->subProduk->produk->menggunakan_pengunjung ?? false),
                'target_laporan' => $l->target_laporan,
            ];
        });

        $semuaKelompok = KelompokUsaha::orderBy('nama_usaha')->get();
        $semuaProduk = Produk::orderBy('nama_produk')->get();
        $semuaTahun = $laporanKupsBulan->pluck('tahun')->unique()->sortDesc()->values();
        if ($semuaTahun->isEmpty()) {
            $semuaTahun = collect([date('Y')]);
        }
        $semuaBulan = collect([
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ]);

        return view('kphl.riwayat_pelaporan', compact(
            'laporanKupsBulan',
            'semuaKelompok',
            'semuaProduk',
            'semuaTahun',
            'semuaBulan'
        ));
    }

    public function downloadLaporan(Request $request)
    {
        $query = Laporan::with(['subProduk.produk', 'kelompokUsaha.penyuluh.user', 'kelompokUsaha.produk', 'jadwal']);

        $start = null;
        $end = null;
        $tahunStr = null;

        if ($request->filled('tahun') && $request->tahun !== 'all') {
            $tahunStr = "Tahun " . $request->tahun;
            $start = \Carbon\Carbon::createFromDate($request->tahun, 1, 1)->startOfYear();
            $end = \Carbon\Carbon::createFromDate($request->tahun, 12, 31)->endOfYear();
        } else {
            if ($request->filled('start_month')) {
                $start = \Carbon\Carbon::parse($request->start_month)->startOfMonth();
            }
            if ($request->filled('end_month')) {
                $end = \Carbon\Carbon::parse($request->end_month)->endOfMonth();
            }
        }

        if ($start) {
            $query->where(function($q) use ($start) {
                $q->whereHas('jadwal', function($q2) use ($start) {
                    $q2->where('tanggal_mulai', '>=', $start);
                })->orWhere(function($q2) use ($start) {
                    $q2->whereNull('jadwal_id')->where('created_at', '>=', $start);
                });
            });
        }

        if ($end) {
            $query->where(function($q) use ($end) {
                $q->whereHas('jadwal', function($q2) use ($end) {
                    $q2->where('tanggal_mulai', '<=', $end);
                })->orWhere(function($q2) use ($end) {
                    $q2->whereNull('jadwal_id')->where('created_at', '<=', $end);
                });
            });
        }

        $jenisLaporanMode = $request->input('jenis_laporan', 'per_kelompok');

        if ($jenisLaporanMode === 'per_produk') {
            if ($request->filled('produk_id') && $request->produk_id !== 'all') {
                $query->whereHas('subProduk', function($q) use ($request) {
                    $q->where('produk_id', $request->produk_id);
                });
            }
        } else {
            // Default per_kelompok
            if ($request->filled('kelompok_id') && $request->kelompok_id !== 'all') {
                $query->where('kelompok_id', $request->kelompok_id);
            }
        }

        $laporans = $query->orderBy('created_at', 'desc')->get();

        // 1. Determine Rekapitulasi Mode
        if ($jenisLaporanMode === 'per_produk') {
            $isRekapitulasi = false;
        } else {
            $isRekapitulasi = (!$request->filled('kelompok_id') || $request->kelompok_id === 'all');
        }

        // 2. Determine Product Mode (madu, wisata, produksi, campuran)
        $jenisProdukMode = 'campuran';
        if ($jenisLaporanMode === 'per_produk' && $request->filled('produk_id') && $request->produk_id !== 'all') {
            $produkObj = Produk::find($request->produk_id);
            if ($produkObj) {
                $nama = strtolower($produkObj->nama_produk ?? '');
                $ind = $produkObj->indikator_pelaporan ?? '';
                if ($ind === 'stup' || str_contains($nama, 'madu')) {
                    $jenisProdukMode = 'madu';
                } elseif ($ind === 'pengunjung' || str_contains($nama, 'wisata')) {
                    $jenisProdukMode = 'wisata';
                } else {
                    $jenisProdukMode = 'produksi';
                }
            }
        } else {
            $hasMadu = false;
            $hasWisata = false;
            $hasProduksi = false;

            foreach ($laporans as $lap) {
                $prod = $lap->subProduk->produk ?? null;
                $nama = strtolower($prod->nama_produk ?? '');
                $ind = $prod->indikator_pelaporan ?? '';

                if ($ind === 'stup' || str_contains($nama, 'madu') || ($lap->jumlah_stup ?? 0) > 0) {
                    $hasMadu = true;
                } elseif ($ind === 'pengunjung' || str_contains($nama, 'wisata') || ($lap->jumlah_wni ?? 0) > 0 || ($lap->jumlah_wna ?? 0) > 0) {
                    $hasWisata = true;
                } else {
                    $hasProduksi = true;
                }
            }

            if ($hasMadu && !$hasWisata && !$hasProduksi) {
                $jenisProdukMode = 'madu';
            } elseif ($hasWisata && !$hasMadu && !$hasProduksi) {
                $jenisProdukMode = 'wisata';
            } elseif ($hasProduksi && !$hasMadu && !$hasWisata) {
                $jenisProdukMode = 'produksi';
            } else {
                $jenisProdukMode = 'campuran';
            }
        }

        // Build Header Metadata
        $indonesianMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $formatMonth = function($monthVal) use ($indonesianMonths) {
            if (!$monthVal) return '';
            try {
                $carbon = \Carbon\Carbon::parse($monthVal);
                return $indonesianMonths[$carbon->month] . ' ' . $carbon->year;
            } catch (\Exception $e) {
                return $monthVal;
            }
        };

        if ($tahunStr) {
            $periode = $tahunStr;
        } else {
            $startStr = $request->filled('start_month') ? $formatMonth($request->start_month) : null;
            $endStr = $request->filled('end_month') ? $formatMonth($request->end_month) : null;

            if ($startStr && $endStr) {
                $periode = "$startStr – $endStr";
            } elseif ($startStr) {
                $periode = "$startStr – Sekarang";
            } elseif ($endStr) {
                $periode = "Sampai $endStr";
            } else {
                $periode = "Semua Periode";
            }
        }

        $kelompokUsahaName = 'Semua Kelompok Usaha';
        if ($jenisLaporanMode === 'per_kelompok' && $request->filled('kelompok_id') && $request->kelompok_id !== 'all') {
            $kelompok = KelompokUsaha::find($request->kelompok_id);
            if ($kelompok) {
                $kelompokUsahaName = $kelompok->nama_usaha;
            }
        }

        $produkName = 'Semua Produk';
        if ($jenisLaporanMode === 'per_produk' && $request->filled('produk_id') && $request->produk_id !== 'all') {
            $produk = Produk::find($request->produk_id);
            if ($produk) {
                $produkName = $produk->nama_produk;
            }
        }

        $today = \Carbon\Carbon::now();
        $tanggalCetak = $today->format('d') . ' ' . $indonesianMonths[$today->month] . ' ' . $today->year;

        // Base64 Logo Sumbar
        $logoPath = public_path('images/logo-sumbar.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        if ($jenisLaporanMode === 'per_produk') {
            $judulLaporan = 'LAPORAN PRODUKSI PER PRODUK HASIL HUTAN';
        } else {
            $judulLaporan = $isRekapitulasi
                ? 'LAPORAN REKAPITULASI PRODUKSI HASIL HUTAN'
                : 'LAPORAN REALISASI PRODUKSI HASIL HUTAN';
        }

        $logoUrl = asset('images/logo-sumbar.png');
        $logoFilePath = file_exists($logoPath) ? 'file:///' . str_replace('\\', '/', $logoPath) : '';

        $meta = [
            'judul_laporan'       => $judulLaporan,
            'periode'             => $periode,
            'kelompok_usaha'      => $kelompokUsahaName,
            'produk'              => $produkName,
            'tanggal_cetak'       => $tanggalCetak,
            'logo_base64'         => $logoBase64,
            'logo_url'            => $logoUrl,
            'logo_file_path'      => $logoFilePath,
            'is_rekapitulasi'     => $isRekapitulasi,
            'jenis_produk_mode'   => $jenisProdukMode,
            'jenis_laporan_mode'  => $jenisLaporanMode,
        ];

        // Build Rekapitulasi Data if in Rekapitulasi mode
        $rekapData = collect();
        if ($isRekapitulasi) {
            $grouped = $laporans->groupBy('kelompok_id');
            foreach ($grouped as $kelId => $items) {
                $first = $items->first();
                $ku = $first->kelompokUsaha;

                $namaProdukList = $items->map(function($i) {
                    return $i->subProduk && $i->subProduk->nama_sub_produk
                        ? ($i->subProduk->produk->nama_produk ?? '') . ' (' . $i->subProduk->nama_sub_produk . ')'
                        : ($i->subProduk->produk->nama_produk ?? '-');
                })->unique()->filter()->implode(', ');

                $satuan = $first->subProduk->produk->satuan ?? ($first->subProduk->satuan ?? 'pcs');
                $penyuluhName = $ku->penyuluh->user->nama ?? '-';
                $jenisKelompok = $ku->jenis_kelompok_binaan ?? '-';
                $skema = $ku->skema ?? '-';
                $lembagaName = $ku->lembaga->nama_lembaga ?? '-';

                $totalProduksi = $items->sum('jumlah_produksi');
                $totalStup = $items->sum('jumlah_stup');
                $totalWni = $items->sum('jumlah_wni');
                $totalWna = $items->sum('jumlah_wna');
                $totalPengunjung = $totalWni + $totalWna;
                $targetTahunan = $items->max('target_laporan') ?: 0;

                $buktiCount = $items->flatMap(fn($i) => $i->buktis)->count();

                $rekapData->push([
                    'kelompok_id'      => $kelId,
                    'nama_usaha'       => $ku->nama_usaha ?? '-',
                    'jenis_kelompok'   => $jenisKelompok,
                    'skema'            => $skema,
                    'lembaga'          => $lembagaName,
                    'penyuluh'         => $penyuluhName,
                    'produk'           => $namaProdukList ?: '-',
                    'total_produksi'   => $totalProduksi,
                    'satuan'           => $satuan,
                    'total_stup'       => $totalStup,
                    'total_wni'        => $totalWni,
                    'total_wna'        => $totalWna,
                    'total_pengunjung' => $totalPengunjung,
                    'target_tahunan'   => $targetTahunan,
                    'jumlah_laporan'   => $items->count(),
                    'bukti_count'      => $buktiCount,
                ]);
            }
        }

        $logoRawBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
        $meta['logo_cid'] = $logoRawBase64 ? 'cid:logo_sumbar' : '';

        $filename = ($isRekapitulasi ? "laporan_rekapitulasi_kups_" : "laporan_realisasi_produksi_kups_") . date('Ymd_His') . ".xls";

        $htmlContent = view('kphl.export_excel', compact('laporans', 'rekapData', 'meta'))->render();

        if ($logoRawBase64) {
            $boundary = "----=_NextPart_" . md5(time());
            $mhtml = "MIME-Version: 1.0\r\n";
            $mhtml .= "Content-Type: multipart/related; boundary=\"$boundary\"\r\n\r\n";
            $mhtml .= "--$boundary\r\n";
            $mhtml .= "Content-Type: text/html; charset=\"utf-8\"\r\n";
            $mhtml .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
            $mhtml .= $htmlContent . "\r\n\r\n";
            $mhtml .= "--$boundary\r\n";
            $mhtml .= "Content-Type: image/png\r\n";
            $mhtml .= "Content-Transfer-Encoding: base64\r\n";
            $mhtml .= "Content-ID: <logo_sumbar>\r\n";
            $mhtml .= "Content-Location: logo-sumbar.png\r\n\r\n";
            $mhtml .= chunk_split($logoRawBase64) . "\r\n\r\n";
            $mhtml .= "--$boundary--\r\n";

            $finalOutput = $mhtml;
        } else {
            $finalOutput = "\xEF\xBB\xBF" . $htmlContent;
        }

        return response($finalOutput, 200)
            ->header("Content-Type", "application/vnd.ms-excel; charset=utf-8")
            ->header("Content-Disposition", "attachment; filename=$filename")
            ->header("Pragma", "no-cache")
            ->header("Cache-Control", "must-revalidate, post-check=0, pre-check=0")
            ->header("Expires", "0");
    }
}
