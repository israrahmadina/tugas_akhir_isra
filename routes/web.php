<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Kelompok\ProdukController;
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

        // KPHL-style chart queries
        $latestLaporans = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', 'divalidasi')
            ->select('kelompok_id', \Illuminate\Support\Facades\DB::raw('MAX(laporan_id) as max_id'))
            ->groupBy('kelompok_id');

        $latestLaporansSub = \Illuminate\Support\Facades\DB::table('laporan')
            ->where('status_verifikasi_penyuluh', '=', 'diverifikasi')
            ->where('status_validasi_seksi', '=', 'divalidasi')
            ->select('kelompok_id', \Illuminate\Support\Facades\DB::raw('MAX(laporan_id) as max_id'))
            ->groupBy('kelompok_id');

        $kelompokUsahaData = \Illuminate\Support\Facades\DB::table('kelompok_usaha')
            ->leftJoin('kelompok_usaha_sub_produk', 'kelompok_usaha.kelompok_id', '=', 'kelompok_usaha_sub_produk.kelompok_id')
            ->leftJoin('sub_produk', 'kelompok_usaha_sub_produk.sub_produk_id', '=', 'sub_produk.sub_produk_id')
            ->leftJoin('laporan', function($join) {
                $join->on('kelompok_usaha.kelompok_id', '=', 'laporan.kelompok_id')
                      ->where('laporan.status_verifikasi_penyuluh', '=', 'diverifikasi')
                      ->where('laporan.status_validasi_seksi', '=', 'divalidasi');
            })
            ->leftJoinSub($latestLaporansSub, 'latest_lap', function($join) {
                $join->on('kelompok_usaha.kelompok_id', '=', 'latest_lap.kelompok_id');
            })
            ->leftJoin('laporan as l_stup', 'latest_lap.max_id', '=', 'l_stup.laporan_id')
            ->select(
                'kelompok_usaha.kelompok_id',
                'kelompok_usaha.nama_usaha',
                'sub_produk.nama_sub_produk as nama_produk',
                \Illuminate\Support\Facades\DB::raw('COALESCE(SUM(laporan.jumlah_produksi), 0) as total_produksi'),
                \Illuminate\Support\Facades\DB::raw('COALESCE(MAX(l_stup.jumlah_stup), 0) as total_stup')
            )
            ->groupBy('kelompok_usaha.kelompok_id', 'kelompok_usaha.nama_usaha', 'sub_produk.nama_sub_produk')
            ->orderBy('sub_produk.nama_sub_produk')
            ->get();

        $uniqueProducts = $kelompokUsahaData->pluck('nama_produk')->unique()->filter()->values()->toArray();
        $colors = ['#185FA5', '#3B6D11', '#97C459', '#E3A008', '#7E3AF2', '#E02424', '#0694A2'];
        
        $productColorMap = [];
        foreach ($uniqueProducts as $index => $prodName) {
            $productColorMap[$prodName] = $colors[$index % count($colors)];
        }
        
        $labels = [];
        $produksiValues = [];
        $stupValues = [];
        $barColors = [];
        
        foreach ($kelompokUsahaData as $row) {
            $labels[] = strtoupper($row->nama_usaha);
            $produksiValues[] = (int)$row->total_produksi;
            $stupValues[] = (int)$row->total_stup;
            $barColors[] = $productColorMap[$row->nama_produk] ?? '#9ca3af';
        }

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

        $registeredProducts = \App\Models\Produk::with(['kategoriProduk', 'subProduks'])->get()->map(function($p) {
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

        $availableYears = $allValidReports->pluck('tahun')->unique()->sortDesc()->values()->toArray();
        if (empty($availableYears)) {
            $availableYears = [2026];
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
            'labels','produksiValues','stupValues','barColors','productColorMap',
            'allValidReports','registeredProducts','availableYears',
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
    Route::resource('komoditas', App\Http\Controllers\Admin\KomoditasController::class);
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