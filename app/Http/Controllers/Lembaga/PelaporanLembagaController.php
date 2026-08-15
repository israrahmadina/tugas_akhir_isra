<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\KelompokUsaha;
use App\Models\Laporan;
use App\Models\DokumenPelaporan;
use App\Models\JadwalPelaporan;
use App\Models\Notifikasi;
use App\Models\SubProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PelaporanLembagaController extends Controller
{
    /**
     * Show the Lembaga's pelaporan page.
     * Lists all kelompok under this lembaga, with their active jadwal tasks.
     */
    public function index()
    {
        $user = auth()->user();
        $lembaga = $user->lembaga;

        if (!$lembaga) {
            abort(403, 'Akun ini tidak terhubung dengan Lembaga manapun.');
        }

        // All kelompok under this lembaga, loaded with their products and schedules
        $kelompoks = KelompokUsaha::where('lembaga_id', $lembaga->lembaga_id)
            ->with(['subProduks.produk', 'user'])
            ->orderBy('nama_usaha')
            ->get();

        // Get all active jadwal
        $kelompokIds = $kelompoks->pluck('kelompok_id');

        $jadwals = JadwalPelaporan::where('is_semua', true)
            ->orWhereHas('kelompoks', function ($q) use ($kelompokIds) {
                $q->whereIn('jadwal_kelompok_usaha.kelompok_id', $kelompokIds);
            })
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        // Build tugasPelaporan per kelompok
        $tugasPerKelompok = [];
        foreach ($kelompoks as $kelompok) {
            $tasks = [];

            // Check for pending target
            $hasPendingTarget = DB::table('kelompok_usaha_sub_produk')
                ->join('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
                ->join('produk', 'sub_produk.produk_id', '=', 'produk.produk_id')
                ->where('kelompok_usaha_sub_produk.kelompok_id', $kelompok->kelompok_id)
                ->where('produk.indikator_pelaporan', 'target')
                ->whereNull('kelompok_usaha_sub_produk.target_sub_produk')
                ->exists();

            if (!$hasPendingTarget) {
                foreach ($jadwals as $jadwal) {
                    $laporansForJadwal = Laporan::where('jadwal_id', $jadwal->jadwal_id)
                        ->where('kelompok_id', $kelompok->kelompok_id)
                        ->with(['buktis', 'riwayatVerifikasis'])
                        ->get();

                    $todayCarbon   = \Carbon\Carbon::today();
                    $mulaiCarbon   = \Carbon\Carbon::parse($jadwal->tanggal_mulai)->startOfDay();
                    $selesaiCarbon = \Carbon\Carbon::parse($jadwal->tanggal_selesai)->endOfDay();

                    $status = 'Belum Dimulai';
                    $reportedByKelompok = false;
                    $reportedByLembaga = false;

                    if ($laporansForJadwal->isNotEmpty()) {
                        $firstLaporan = $laporansForJadwal->first();
                        $createdByUserId = $firstLaporan->created_by;
                        $kelompokUserId  = $kelompok->user_id;
                        
                        if ($createdByUserId && $kelompokUserId && $createdByUserId === $kelompokUserId) {
                            $reportedByKelompok = true;
                        } else {
                            $reportedByLembaga = true;
                        }

                        $createdAt = \Carbon\Carbon::parse($firstLaporan->created_at);
                        $status = $createdAt->gt($selesaiCarbon) ? 'Terlambat' : 'Selesai';
                    } else {
                        if ($todayCarbon->between($mulaiCarbon, $selesaiCarbon)) {
                            $status = 'Aktif';
                        } elseif ($todayCarbon->gt($selesaiCarbon)) {
                            $status = 'Terlewat';
                        }
                    }

                    $tasks[] = [
                        'jadwal'                => $jadwal,
                        'status'                => $status,
                        'reportedByKelompok'    => $reportedByKelompok,
                        'reportedByLembaga'     => $reportedByLembaga,
                        'laporan'               => $laporansForJadwal->first(),
                        'laporans'              => $laporansForJadwal,
                    ];
                }
            }

            $hasPreviousStupReport = Laporan::where('kelompok_id', $kelompok->kelompok_id)
                ->where(function($q) {
                    $q->whereNotNull('jumlah_stup_awal')
                      ->orWhereNotNull('jumlah_stup');
                })
                ->exists();

            $tugasPerKelompok[$kelompok->kelompok_id] = [
                'kelompok'               => $kelompok,
                'hasPendingTarget'       => $hasPendingTarget,
                'hasPreviousStupReport' => $hasPreviousStupReport,
                'tasks'                  => $tasks,
            ];
        }

        return view('lembaga.pelaporan_lembaga', compact('kelompoks', 'tugasPerKelompok', 'lembaga'));
    }

    /**
     * Store a new laporan on behalf of a kelompok under this lembaga.
     */
    public function store(Request $request)
    {
        $user    = auth()->user();
        $lembaga = $user->lembaga;

        if (!$lembaga) {
            abort(403);
        }

        $request->validate([
            'kelompok_id'       => 'required|exists:kelompok_usaha,kelompok_id',
            'jadwal_id'         => 'required|exists:jadwal_pelaporan,jadwal_id',
            'jumlah_produksi'   => 'required|array',
            'jumlah_produksi.*' => 'required|integer|min:0',
            'jumlah_stup_awal'  => 'nullable|integer|min:0',
            'jumlah_stup'       => 'nullable|integer|min:0',
            'jumlah_wna'        => 'nullable|integer|min:0',
            'jumlah_wni'        => 'nullable|integer|min:0',
            'bukti_file'        => 'nullable|array|max:5',
            'bukti_file.*'      => 'file|mimes:pdf,png,jpg,jpeg,img,webp|max:2048',
            'bukti_keterangan'  => 'nullable|string|max:255',
        ]);

        // Verify this kelompok belongs to this lembaga
        $kelompok = KelompokUsaha::where('kelompok_id', $request->kelompok_id)
            ->where('lembaga_id', $lembaga->lembaga_id)
            ->first();

        if (!$kelompok) {
            return redirect()->back()->withErrors(['error' => 'Kelompok usaha tidak ditemukan di bawah lembaga ini.']);
        }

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
                $subProduk = SubProduk::with('produk')->find($sub_produk_id);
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

            // Kirim notifikasi ke Penyuluh
            $kelompok->load('penyuluh.user');
            if ($kelompok->penyuluh && $kelompok->penyuluh->user) {
                $jadwal = JadwalPelaporan::find($request->jadwal_id);
                $subjekStr = $jadwal && $jadwal->subjek ? ' (Subjek: "' . $jadwal->subjek . '")' : '';
                Notifikasi::create([
                    'user_id' => $kelompok->penyuluh->user->user_id,
                    'pesan'   => 'Laporan baru dari "' . $kelompok->nama_usaha . '"' . $subjekStr . ' (Lembaga: ' . $lembaga->nama_lembaga . ') telah dikirimkan dan menunggu verifikasi.',
                    'is_read' => false,
                ]);
            }

            return redirect()->route('lembaga.pelaporan')->with('success', 'Laporan berhasil dikirim atas nama ' . $kelompok->nama_usaha . '.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal mengirim laporan: ' . $e->getMessage()]);
        }
    }

    /**
     * Show riwayat (history) of reports submitted for this lembaga's kelompok.
     */
    public function riwayat()
    {
        $user    = auth()->user();
        $lembaga = $user->lembaga;

        if (!$lembaga) {
            abort(403);
        }

        $kelompokIds = KelompokUsaha::where('lembaga_id', $lembaga->lembaga_id)->pluck('kelompok_id');

        $pelaporans = Laporan::whereIn('kelompok_id', $kelompokIds)
            ->with(['jadwal', 'subProduk.produk', 'kelompokUsaha', 'buktis', 'riwayatVerifikasis'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('lembaga.riwayat_lembaga', compact('pelaporans', 'lembaga'));
    }
}
