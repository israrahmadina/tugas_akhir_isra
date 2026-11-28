<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\KelompokUsaha;
use App\Models\DokumenPelaporan;
use App\Models\JadwalPelaporan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PelaporanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if (in_array($user->role->role_name, ['Kelompok Binaan', 'Kelompok Usaha'])) {
            $kelompok = $user->kelompokBinaan;
            if ($kelompok) {
                $kelompok->load('produk.subProduks', 'subProduk.produk', 'subProduks.produk');
            }
            $kelompokId = $kelompok ? $kelompok->kelompok_id : null;
            
            $jadwals = JadwalPelaporan::where('is_semua', true)
                ->orWhereHas('kelompoks', function ($q) use ($kelompokId) {
                    $q->where('jadwal_kelompok_usaha.kelompok_id', $kelompokId);
                })
                ->orderBy('tanggal_mulai', 'asc')
                ->get();

            $pelaporans = Laporan::where('kelompok_id', $kelompokId)
                ->with('jadwal', 'subProduk', 'kelompokUsaha.subProduks.produk', 'kelompokUsaha.produk', 'buktis')
                ->orderBy('created_at', 'desc')
                ->get();

            // Check if this Kelompok has a pending target
            $hasPendingTarget = DB::table('kelompok_usaha_sub_produk')
                ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
                ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
                ->where('kelompok_usaha_sub_produk.kelompok_id', $kelompokId)
                ->where('produk.indikator_pelaporan', 'target')
                ->whereNull('kelompok_usaha_sub_produk.target_sub_produk')
                ->exists();

            $tugasPelaporan = [];
            if ($kelompok && !$hasPendingTarget) {
                foreach ($jadwals as $jadwal) {
                    // Check if laporans already exist for this jadwal and kelompok
                    $laporansForJadwal = Laporan::where('jadwal_id', $jadwal->jadwal_id)
                        ->where('kelompok_id', $kelompokId)
                        ->with(['buktis', 'riwayatVerifikasis'])
                        ->get();

                    // Gunakan Carbon agar perbandingan tanggal konsisten
                    $todayCarbon  = \Carbon\Carbon::today();
                    $mulaiCarbon  = \Carbon\Carbon::parse($jadwal->tanggal_mulai)->startOfDay();
                    $selesaiCarbon = \Carbon\Carbon::parse($jadwal->tanggal_selesai)->endOfDay();

                    // Determine status
                    $status = 'Belum Dimulai';
                    if ($laporansForJadwal->isNotEmpty()) {
                        $firstLaporan = $laporansForJadwal->first();
                        $createdAtCarbon = \Carbon\Carbon::parse($firstLaporan->created_at);
                        if ($createdAtCarbon->gt($selesaiCarbon)) {
                            $status = 'Terlambat';
                        } else {
                            $status = 'Selesai';
                        }
                    } else {
                        if ($todayCarbon->between($mulaiCarbon, $selesaiCarbon)) {
                            $status = 'Aktif';
                        } elseif ($todayCarbon->gt($selesaiCarbon)) {
                            $status = 'Terlewat';
                        }
                    }

                    $tugasPelaporan[] = [
                        'jadwal'   => $jadwal,
                        'produk'   => $kelompok,
                        'status'   => $status,
                        'laporan'  => $laporansForJadwal->first(),
                        'laporans' => $laporansForJadwal,
                    ];
                }
            }

            $hasPreviousStupReport = Laporan::where('kelompok_id', $kelompokId)
                ->where(function($q) {
                    $q->whereNotNull('jumlah_stup_awal')
                      ->orWhereNotNull('jumlah_stup');
                })
                ->exists();

            return view('kelompok.pelaporan', compact('pelaporans', 'jadwals', 'tugasPelaporan', 'hasPreviousStupReport'));
        }

        // Admin view
        $pelaporans = Laporan::with('subProduk', 'kelompokUsaha.subProduk', 'kelompokUsaha.produk', 'jadwal', 'buktis', 'riwayatVerifikasis.user')->get();
        $kelompokUsahas = KelompokUsaha::orderBy('nama_usaha', 'asc')->get();
        $produks = \App\Models\Produk::orderBy('nama_produk', 'asc')->get();
        return view('admin.index_pelaporan', compact('pelaporans', 'kelompokUsahas', 'produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelompok_id'      => 'required|exists:kelompok_usaha,kelompok_id',
            'jadwal_id'        => 'required|exists:jadwal_pelaporan,jadwal_id',
            'jumlah_produksi'  => 'required|array',
            'jumlah_produksi.*' => 'required|integer|min:0',
            'jumlah_stup_awal' => 'nullable|integer|min:0',
            'jumlah_stup'      => 'nullable|integer|min:0',
            'jumlah_wna'       => 'nullable|integer|min:0',
            'jumlah_wni'       => 'nullable|integer|min:0',
            'bukti_file'       => 'nullable|array|max:5',
            'bukti_file.*'     => 'file|mimes:pdf,png,jpg,jpeg,img,webp|max:2048',
            'bukti_keterangan' => 'nullable|string|max:255',
        ]);

        $hasPendingTarget = DB::table('kelompok_usaha_sub_produk')
            ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
            ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
            ->where('kelompok_usaha_sub_produk.kelompok_id', $request->kelompok_id)
            ->where('produk.indikator_pelaporan', 'target')
            ->whereNull('kelompok_usaha_sub_produk.target_sub_produk')
            ->exists();

        if ($hasPendingTarget) {
            return redirect()->back()->withErrors(['error' => 'Pelaporan tidak dapat dikirim karena target belum diinput oleh Seksi.']);
        }

        DB::beginTransaction();

        try {
            $paths = [];
            if ($request->hasFile('bukti_file')) {
                foreach ($request->file('bukti_file') as $file) {
                    $paths[] = $file->store('pelaporan/bukti', 'public');
                }
            }

            // Cek apakah kelompok ini sudah pernah mengirimkan laporan (baik oleh Lembaga maupun Kelompok)
            $existingFirstReport = Laporan::where('kelompok_id', $request->kelompok_id)
                ->where(function($q) {
                    $q->whereNotNull('jumlah_stup_awal')
                      ->orWhereNotNull('jumlah_stup');
                })
                ->first();

            // Stup awal hanya diisi sekali saat pelaporan pertama kali dikirimkan oleh siapapun
            $finalStupAwal = $existingFirstReport ? null : $request->jumlah_stup_awal;

            foreach ($request->jumlah_produksi as $sub_produk_id => $qty) {
                $subProduk = \App\Models\SubProduk::with('produk')->find($sub_produk_id);
                if ($subProduk && $subProduk->produk && $subProduk->produk->menggunakan_pengunjung) {
                    $qty = (int)($request->jumlah_wna ?? 0) + (int)($request->jumlah_wni ?? 0);
                }

                $target = null;
                if ($subProduk && $subProduk->produk && $subProduk->produk->menggunakan_target) {
                    $target = DB::table('kelompok_usaha_sub_produk')
                        ->where('kelompok_id', $request->kelompok_id)
                        ->where('sub_produk_id', $sub_produk_id)
                        ->value('target_sub_produk');
                }

                $laporan = Laporan::create([
                    'jadwal_id'                  => $request->jadwal_id,
                    'kelompok_id'                => $request->kelompok_id,
                    'sub_produk_id'              => $sub_produk_id,
                    'jumlah_produksi'            => $qty,
                    'jumlah_stup_awal'           => $finalStupAwal,
                    'jumlah_stup'                => $request->jumlah_stup,
                    'jumlah_wna'                 => $request->jumlah_wna,
                    'jumlah_wni'                 => $request->jumlah_wni,
                    'status_verifikasi_penyuluh' => 'pending',
                    'status_validasi_seksi'      => 'pending',
                    'target_laporan'             => $target,
                    'created_by'                 => auth()->id(),
                ]);

                foreach ($paths as $path) {
                    DokumenPelaporan::create([
                        'laporan_id' => $laporan->laporan_id,
                        'file_path'  => $path,
                        'keterangan' => $request->bukti_keterangan ?: 'Foto Bukti Pelaporan',
                    ]);
                }
            }

            DB::commit();

            // Kirim notifikasi ke Penyuluh yang membina kelompok ini
            $kelompok = KelompokUsaha::with('penyuluh.user')->find($request->kelompok_id);
            if ($kelompok && $kelompok->penyuluh && $kelompok->penyuluh->user) {
                $jadwal = JadwalPelaporan::find($request->jadwal_id);
                $subjekStr = $jadwal && $jadwal->subjek ? ' (Subjek: "' . $jadwal->subjek . '")' : '';
                Notifikasi::create([
                    'user_id'  => $kelompok->penyuluh->user->user_id,
                    'pesan'    => 'Laporan baru dari "' . $kelompok->nama_usaha . '"' . $subjekStr . ' telah dikirimkan dan menunggu verifikasi.',
                    'is_read'  => false,
                ]);
            }

            return redirect()->back()->with('success', 'Laporan berhasil dikirim');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal mengirim laporan: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        $mainLaporan = Laporan::findOrFail($id);
        $kelompokId = $mainLaporan->kelompok_id;
        $jadwalId = $mainLaporan->jadwal_id;

        $existingLaporans = Laporan::where('kelompok_id', $kelompokId)
            ->where('jadwal_id', $jadwalId)
            ->get();

        $isBlocked = false;
        foreach ($existingLaporans as $el) {
            if ($el->status_validasi_seksi == 'divalidasi') {
                $isBlocked = true;
                break;
            }
            if ($el->status_verifikasi_penyuluh == 'diverifikasi' && $el->status_validasi_seksi != 'ditolak') {
                $isBlocked = true;
                break;
            }
        }

        if ($isBlocked) {
            return redirect()->back()->withErrors(['error' => 'Laporan yang sedang diproses verifikasi atau sudah divalidasi tidak dapat diubah.']);
        }

        $request->validate([
            'jumlah_produksi'  => 'required|array',
            'jumlah_produksi.*' => 'required|integer|min:0',
            'jumlah_stup_awal' => 'nullable|integer|min:0',
            'jumlah_stup'      => 'nullable|integer|min:0',
            'jumlah_wna'       => 'nullable|integer|min:0',
            'jumlah_wni'       => 'nullable|integer|min:0',
            'bukti_file'       => 'nullable|array|max:5',
            'bukti_file.*'     => 'file|mimes:pdf,png,jpg,jpeg,img,webp|max:2048',
            'bukti_keterangan' => 'nullable|string|max:255',
        ]);

        $hasPendingTarget = DB::table('kelompok_usaha_sub_produk')
            ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
            ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
            ->where('kelompok_usaha_sub_produk.kelompok_id', $kelompokId)
            ->where('produk.indikator_pelaporan', 'target')
            ->whereNull('kelompok_usaha_sub_produk.target_sub_produk')
            ->exists();

        if ($hasPendingTarget) {
            return redirect()->back()->withErrors(['error' => 'Pelaporan tidak dapat diubah karena target belum diinput oleh Seksi.']);
        }

        DB::beginTransaction();
        try {
            // Find existing file paths from the existing reports
            $oldBuktis = DokumenPelaporan::whereIn('laporan_id', $existingLaporans->pluck('laporan_id'))->get();
            $paths = $oldBuktis->pluck('file_path')->unique()->toArray();
            $keterangan = $request->bukti_keterangan ?: ($oldBuktis->first() ? $oldBuktis->first()->keterangan : 'Foto Bukti Pelaporan');

            // Handle selective file deletion
            $deletedPaths = $request->input('deleted_bukti_paths', []);
            if (!empty($deletedPaths)) {
                foreach ($deletedPaths as $dp) {
                    Storage::disk('public')->delete($dp);
                }
                $paths = array_diff($paths, $deletedPaths);
            }

            // Append new uploads if present
            if ($request->hasFile('bukti_file')) {
                foreach ($request->file('bukti_file') as $file) {
                    $paths[] = $file->store('pelaporan/bukti', 'public');
                }
            }

            // Delete old reports and their proofs/verifications
            foreach ($existingLaporans as $el) {
                $el->buktis()->delete();
                $el->riwayatVerifikasis()->delete();
                $el->delete();
            }

            // Recreate new reports
            foreach ($request->jumlah_produksi as $sub_produk_id => $qty) {
                $subProduk = \App\Models\SubProduk::with('produk')->find($sub_produk_id);
                if ($subProduk && $subProduk->produk && $subProduk->produk->menggunakan_pengunjung) {
                    $qty = (int)($request->jumlah_wna ?? 0) + (int)($request->jumlah_wni ?? 0);
                }

                $target = null;
                if ($subProduk && $subProduk->produk && $subProduk->produk->menggunakan_target) {
                    $target = DB::table('kelompok_usaha_sub_produk')
                        ->where('kelompok_id', $kelompokId)
                        ->where('sub_produk_id', $sub_produk_id)
                        ->value('target_sub_produk');
                }

                $laporan = Laporan::create([
                    'jadwal_id'                  => $jadwalId,
                    'kelompok_id'                => $kelompokId,
                    'sub_produk_id'              => $sub_produk_id,
                    'jumlah_produksi'            => $qty,
                    'jumlah_stup_awal'           => $request->jumlah_stup_awal,
                    'jumlah_stup'                => $request->jumlah_stup,
                    'jumlah_wna'                 => $request->jumlah_wna,
                    'jumlah_wni'                 => $request->jumlah_wni,
                    'status_verifikasi_penyuluh' => 'pending',
                    'status_validasi_seksi'      => 'pending',
                    'target_laporan'             => $target,
                ]);

                foreach ($paths as $path) {
                    DokumenPelaporan::create([
                        'laporan_id' => $laporan->laporan_id,
                        'file_path'  => $path,
                        'keterangan' => $keterangan,
                    ]);
                }
            }

            DB::commit();

            // Kirim notifikasi ke Penyuluh bahwa laporan diperbarui
            $kelompok = KelompokUsaha::with('penyuluh.user')->find($kelompokId);
            if ($kelompok && $kelompok->penyuluh && $kelompok->penyuluh->user) {
                $jadwal = JadwalPelaporan::find($jadwalId);
                $subjekStr = $jadwal && $jadwal->subjek ? ' (Subjek: "' . $jadwal->subjek . '")' : '';
                Notifikasi::create([
                    'user_id'  => $kelompok->penyuluh->user->user_id,
                    'pesan'    => 'Laporan dari "' . $kelompok->nama_usaha . '"' . $subjekStr . ' telah diperbarui dan memerlukan verifikasi ulang.',
                    'is_read'  => false,
                ]);
            }

            return redirect()->back()->with('success', 'Laporan berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui laporan: ' . $e->getMessage()]);
        }
    }

    public function riwayat()
    {
        $user = auth()->user();
        if (!in_array($user->role->role_name, ['Kelompok Binaan', 'Kelompok Usaha'])) {
            abort(403, 'Akses ditolak.');
        }

        $kelompok = $user->kelompokBinaan;
        $kelompokId = $kelompok ? $kelompok->kelompok_id : null;

        $pelaporans = Laporan::where('kelompok_id', $kelompokId)
            ->with(['jadwal', 'subProduk.produk', 'kelompokUsaha.subProduks.produk', 'kelompokUsaha.produk', 'buktis', 'riwayatVerifikasis'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('kelompok.riwayat', compact('pelaporans'));
    }

    public function downloadLaporan(Request $request)
    {
        $query = Laporan::with([
            'subProduk.produk',
            'kelompokUsaha.penyuluh.user',
            'kelompokUsaha.lembaga',
            'kelompokUsaha.produk',
            'jadwal',
            'buktis'
        ]);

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
            $produkObj = \App\Models\Produk::find($request->produk_id);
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
            $produk = \App\Models\Produk::find($request->produk_id);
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
