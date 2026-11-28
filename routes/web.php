<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Penyuluh\PenyuluhDashboardController;
use App\Http\Controllers\Penyuluh\VerifikasiController;
use App\Http\Controllers\Penyuluh\RiwayatController;
use App\Models\Produk;
use App\Models\KelompokUsaha;
use App\Models\Laporan;
use App\Models\Role;
use App\Models\User;


use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\CatalogController;

// PUBLIC CATALOG ROOT 
Route::get('/', [CatalogController::class, 'index'])->name('public.catalog');

// GUEST (BELUM LOGIN)
Route::middleware('guest')->group(function () {

// LOGIN
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// FORGOT PASSWORD
Route::get('/forgot-password', [ForgotPasswordController::class, 'showEmailForm'])->name('forgot.password');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('forgot.password.post');
Route::get('/verify-otp', [ForgotPasswordController::class, 'showOtpForm'])->name('forgot.otp');
Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('forgot.otp.post');
Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('forgot.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('forgot.reset.post');

// REGISTER
Route::get('/register', function () {
     $subProduks = \App\Models\SubProduk::with('produk')->get();
     return view('register', compact('subProduks'));
 })->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// API WILAYAH
Route::get('/wilayah/provinsi', [App\Http\Controllers\WilayahController::class, 'provinsi']);
Route::get('/wilayah/kabupaten/{kode}', [App\Http\Controllers\WilayahController::class, 'kabupaten']);
Route::get('/wilayah/kecamatan/{kode}', [App\Http\Controllers\WilayahController::class, 'kecamatan']);
Route::get('/wilayah/desa/{kode}', [App\Http\Controllers\WilayahController::class, 'desa']);


// AUTH (SUDAH LOGIN)
Route::middleware('auth')->group(function () {

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// DASHBOARD BY ROLE
Route::get('/dashboard', function () {
    $role = auth()->user()->role->role_name;
    if ($role === 'Admin') {
        $userCount      = User::count();
        $penyuluhCount  = User::whereHas('role', fn($q) => $q->where('role_name', 'Penyuluh'))->count();
        $kelompokCount  = \App\Models\KelompokUsaha::count();
        $produkCount    = \App\Models\Produk::count();
        $laporanCount   = Laporan::count();
        $laporanValid   = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
                            ->where('status_validasi_seksi', 'divalidasi')
                            ->count();

        // ── GRAFIK SEKSI / KPHL: TOTAL PRODUKSI & TARGET TERVALIDASI PER KOMODITAS ──
        $currentYear = date('Y');
        $selectedYear = request()->input('chart_year', $currentYear);
        $selectedMonth = request()->input('chart_month', 'all');

        $availableYears = \Illuminate\Support\Facades\DB::table('laporan')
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

        $chartQuery = \Illuminate\Support\Facades\DB::table('laporan')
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
                \Illuminate\Support\Facades\DB::raw("COALESCE(NULLIF(sub_produk.nama_sub_produk, ''), produk.nama_produk) as nama_produk"),
                'sub_produk.satuan',
                'produk.indikator_pelaporan',
                \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.jumlah_produksi), 0) as total_produksi_vol'),
                \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.jumlah_stup), 0) as total_stup_vol'),
                \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(COALESCE(laporan.jumlah_wni, 0) + COALESCE(laporan.jumlah_wna, 0)), 0) as total_pengunjung_vol'),
                \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.target_laporan), SUM(kelompok_usaha_sub_produk.target_sub_produk), 0) as total_target'),
                \Illuminate\Support\Facades\DB::raw('COUNT(DISTINCT kelompok_usaha.kelompok_id) as total_kelompok'),
                \Illuminate\Support\Facades\DB::raw('COUNT(laporan.laporan_id) as jumlah_laporan')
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

            $rincianQuery = \Illuminate\Support\Facades\DB::table('kelompok_usaha_sub_produk')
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
                    \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.jumlah_produksi), 0) as total_produksi_raw'),
                    \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.jumlah_stup), 0) as total_stup_raw'),
                    \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.jumlah_wni), 0) as total_wni_raw'),
                    \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.jumlah_wna), 0) as total_wna_raw'),
                    \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(COALESCE(laporan.jumlah_wni, 0) + COALESCE(laporan.jumlah_wna, 0)), 0) as total_pengunjung_raw'),
                    \Illuminate\Support\Facades\DB::raw('COALESCE(MAX(laporan.target_laporan), MAX(kelompok_usaha_sub_produk.target_sub_produk), 0) as total_target_raw')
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

        // Aktivitas terbaru: 5 laporan terakhir
        $aktivitasTerbaru = Laporan::with(['kelompokUsaha.subProduk', 'kelompokUsaha.produk'])
            ->latest('created_at')
            ->take(5)
            ->get();

        // Tabel monitoring: kelompok + laporan terakhir mereka
        $monitoringKelompok = \App\Models\KelompokUsaha::with(['subProduk', 'produk', 'laporans' => fn($q) => $q->latest()->take(1)])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'userCount','penyuluhCount','kelompokCount','produkCount',
            'laporanCount','laporanValid',
            'laporanPerProduk','maxJumlah','availableYears',
            'selectedYear','selectedMonth',
            'aktivitasTerbaru','monitoringKelompok'
        ));
    }
    if ($role === 'Kepala KPHL') {
        return redirect()->route('kphl.dashboard');
    }
    if ($role === 'Penyuluh') {
        return redirect()->route('penyuluh.dashboard');
    }
    if ($role === 'Kelompok Usaha') {
        return app(App\Http\Controllers\Kelompok\DashboardController::class)->index();
    }
    if ($role === 'Seksi') {
        return redirect()->route('seksi.dashboard');
    }
    if ($role === 'Lembaga') {
        return redirect()->route('lembaga.dashboard');
    }
    // fallback
    abort(403, 'Role tidak dikenali.');
})->name('dashboard');

Route::get('/profile', [App\Http\Controllers\AuthController::class, 'editProfile'])
    ->name('profile.edit');
Route::put('/profile', [App\Http\Controllers\AuthController::class, 'updateProfile'])
    ->name('profile.update');
Route::post('/kelompok/update-foto-produk', [App\Http\Controllers\Kelompok\DashboardController::class, 'updateFotoProduk'])
    ->name('kelompok.update-foto-produk');




// RIWAYAT PELAPORAN KELOMPOK
Route::get('/kelompok/riwayat', [App\Http\Controllers\PelaporanController::class, 'riwayat'])
    ->name('kelompok.riwayat');

// NOTIFIKASI KELOMPOK
Route::get('/kelompok/notifikasi', [NotifikasiController::class, 'index'])
    ->name('kelompok.notifikasi');
Route::post('/kelompok/notifikasi/{id}/read', [NotifikasiController::class, 'markAsRead'])
    ->name('kelompok.notifikasi.mark-read');
Route::post('/kelompok/notifikasi/read-all', [NotifikasiController::class, 'markAllAsRead'])
    ->name('kelompok.notifikasi.mark-all-read');


// NOTIFIKASI
Route::post('/notifikasi/{id}/read', function ($id) {
    $notif = \App\Models\Notifikasi::where('notifikasi_id', $id)
        ->where('user_id', auth()->user()->user_id)
        ->firstOrFail();
    $notif->update(['is_read' => true]);
    return response()->json(['success' => true]);
})->name('notifikasi.read');

Route::post('/notifikasi/read-all', function () {
    \App\Models\Notifikasi::where('user_id', auth()->user()->user_id)
        ->where('is_read', false)
        ->update(['is_read' => true]);
    return redirect()->back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
})->name('notifikasi.read-all');

//  PELAPORAN
Route::get('/pelaporan', [App\Http\Controllers\PelaporanController::class, 'index'])
    ->name('pelaporan.index');
Route::post('/pelaporan', [App\Http\Controllers\PelaporanController::class, 'store'])
    ->name('pelaporan.store');
Route::put('/pelaporan/{id}', [App\Http\Controllers\PelaporanController::class, 'update'])
    ->name('pelaporan.update');
Route::get('/pelaporan/get-atribut', [App\Http\Controllers\PelaporanController::class, 'create'])
    ->name('pelaporan.get-atribut');

// ADMIN AREA
Route::middleware('role:Admin')->prefix('admin')->group(function () {
    Route::get('/download-laporan', [App\Http\Controllers\PelaporanController::class, 'downloadLaporan'])->name('admin.download');
    Route::resource('kphl', App\Http\Controllers\Admin\KphlController::class);
    Route::resource('penyuluh', App\Http\Controllers\Admin\PenyuluhController::class);
    Route::resource('kelompok', App\Http\Controllers\Admin\KelompokUsahaController::class);
    Route::resource('lembaga', App\Http\Controllers\Admin\LembagaController::class);
    Route::resource('kategori-produk', App\Http\Controllers\Admin\KategoriProdukController::class);
    Route::resource('produk', App\Http\Controllers\Admin\ProdukController::class);
    Route::resource('seksi', App\Http\Controllers\Admin\SeksiController::class);
});

// PENYULUH 
Route::prefix('penyuluh')
    ->middleware(['auth'])
    ->group(function () {

    Route::get('/dashboard', [PenyuluhDashboardController::class, 'index'])
        ->name('penyuluh.dashboard');
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])
        ->name('penyuluh.verifikasi');
    Route::post('/verifikasi/{id}', [VerifikasiController::class, 'verify'])
        ->name('penyuluh.verify');
    Route::get('/riwayat', [RiwayatController::class, 'index'])
        ->name('penyuluh.riwayat');
    });

// KPHL AREA
Route::middleware('role:Kepala KPHL')->prefix('kphl')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Kphl\KphlDashboardController::class, 'index'])->name('kphl.dashboard');
    Route::get('/riwayat', [App\Http\Controllers\Kphl\KphlDashboardController::class, 'riwayat'])->name('kphl.riwayat');
    Route::get('/download-laporan', [App\Http\Controllers\Kphl\KphlDashboardController::class, 'downloadLaporan'])->name('kphl.download');
    Route::get('/target', [App\Http\Controllers\Kphl\TargetKphlController::class, 'index'])->name('kphl.target.index');
    Route::put('/target/{id}', [App\Http\Controllers\Kphl\TargetKphlController::class, 'update'])->name('kphl.target.update');
});

// SEKSI AREA
Route::middleware('role:Seksi')->prefix('seksi')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Seksi\SeksiDashboardController::class, 'index'])->name('seksi.dashboard');
    Route::get('/riwayat', [App\Http\Controllers\Seksi\SeksiDashboardController::class, 'riwayat'])->name('seksi.riwayat');
    Route::get('/download-laporan', [App\Http\Controllers\Seksi\SeksiDashboardController::class, 'downloadLaporan'])->name('seksi.download');
    Route::get('/jadwal', [App\Http\Controllers\Seksi\JadwalSeksiController::class, 'index'])->name('seksi.jadwal.index');
    Route::post('/jadwal', [App\Http\Controllers\Seksi\JadwalSeksiController::class, 'store'])->name('seksi.jadwal.store');
    Route::put('/jadwal/{id}', [App\Http\Controllers\Seksi\JadwalSeksiController::class, 'update'])->name('seksi.jadwal.update');
    Route::delete('/jadwal/{id}', [App\Http\Controllers\Seksi\JadwalSeksiController::class, 'destroy'])->name('seksi.jadwal.destroy');
    Route::get('/validasi', [App\Http\Controllers\Seksi\ValidasiSeksiController::class, 'index'])->name('seksi.validasi');
    Route::post('/validasi/{id}', [App\Http\Controllers\Seksi\ValidasiSeksiController::class, 'validateReport'])->name('seksi.validate');
});

// LEMBAGA AREA
Route::middleware('role:Lembaga')->prefix('lembaga')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Lembaga\LembagaDashboardController::class, 'index'])->name('lembaga.dashboard');
    Route::get('/pelaporan', [App\Http\Controllers\Lembaga\PelaporanLembagaController::class, 'index'])->name('lembaga.pelaporan');
    Route::post('/pelaporan', [App\Http\Controllers\Lembaga\PelaporanLembagaController::class, 'store'])->name('lembaga.pelaporan.store');
    Route::get('/riwayat', [App\Http\Controllers\Lembaga\PelaporanLembagaController::class, 'riwayat'])->name('lembaga.riwayat');
});

});