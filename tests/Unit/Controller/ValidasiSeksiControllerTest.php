<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Seksi\ValidasiSeksiController;
use App\Models\JadwalPelaporan;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\Laporan;
use App\Models\Lembaga;
use App\Models\Notifikasi;
use App\Models\Penyuluh;
use App\Models\Produk;
use App\Models\RiwayatVerifikasi;
use App\Models\Role;
use App\Models\SubProduk;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ValidasiSeksiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected ValidasiSeksiController $controller;
    protected Role $roleSeksi;
    protected Role $rolePenyuluh;
    protected Role $roleKelompok;
    protected Role $roleLembaga;
    protected Role $roleKphl;

    protected User $userSeksi;
    protected User $userPenyuluh;
    protected User $userKelompok;
    protected User $userLembaga;
    protected User $userKphl;

    protected Penyuluh $penyuluh;
    protected Lembaga $lembaga;
    protected KelompokUsaha $kelompok;
    protected Produk $produk;
    protected SubProduk $subProduk;
    protected JadwalPelaporan $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new ValidasiSeksiController();

        // 1. Roles
        $this->roleSeksi = Role::firstOrCreate(['role_name' => 'Seksi'], ['role_id' => 4]);
        $this->rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'], ['role_id' => 2]);
        $this->roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok Usaha'], ['role_id' => 3]);
        $this->roleLembaga = Role::firstOrCreate(['role_name' => 'Lembaga'], ['role_id' => 6]);
        $this->roleKphl = Role::firstOrCreate(['role_name' => 'Kepala KPHL'], ['role_id' => 5]);

        $uniqueSuffix = uniqid();

        // 2. Users
        $this->userSeksi = User::create([
            'nama' => 'Petugas Seksi Validator ' . $uniqueSuffix,
            'email' => 'seksi_val_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $this->userPenyuluh = User::create([
            'nama' => 'Penyuluh Pembina ' . $uniqueSuffix,
            'email' => 'penyuluh_val_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        $this->userKelompok = User::create([
            'nama' => 'Ketua Kelompok ' . $uniqueSuffix,
            'email' => 'kelompok_val_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        $this->userLembaga = User::create([
            'nama' => 'Pengurus Lembaga ' . $uniqueSuffix,
            'email' => 'lembaga_val_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $this->userKphl = User::create([
            'nama' => 'Kepala KPHL ' . $uniqueSuffix,
            'email' => 'kphl_val_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        // 3. Penyuluh
        $this->penyuluh = Penyuluh::create([
            'user_id' => $this->userPenyuluh->user_id,
            'nip_penyuluh' => '19890101' . rand(10000000, 99999999),
            'kode_penyuluh' => 'P' . substr($uniqueSuffix, -4),
            'jabatan' => 'Ahli Muda',
        ]);

        // 4. Lembaga
        $this->lembaga = Lembaga::create([
            'user_id' => $this->userLembaga->user_id,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'nama_lembaga' => 'Lembaga Val ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'SK_penetapan' => 'SK-VAL-' . $uniqueSuffix,
        ]);

        // 5. Kelompok Usaha
        $this->kelompok = KelompokUsaha::create([
            'user_id' => $this->userKelompok->user_id,
            'lembaga_id' => $this->lembaga->lembaga_id,
            'nama_usaha' => 'Kelompok Validasi ' . $uniqueSuffix,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'tahun_berdiri' => '2022-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'alamat_lengkap' => json_encode(['detail' => 'Alamat Validasi']),
        ]);

        // 6. Produk & Sub Produk
        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Hasil Hutan Bukan Kayu']);

        $this->produk = Produk::firstOrCreate(
            ['nama_produk' => 'Kopi Hutan ' . $uniqueSuffix],
            [
                'kategori_id' => $kategori->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
            ]
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Kopi Bubuk 200gr ' . $uniqueSuffix],
            [
                'produk_id' => $this->produk->produk_id,
                'satuan' => 'kg',
            ]
        );

        $this->kelompok->subProduks()->sync([$this->subProduk->sub_produk_id]);

        // 7. Jadwal Pelaporan
        $this->jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Validasi ' . $uniqueSuffix,
            'is_semua' => true,
            'tanggal_mulai' => now()->subDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
        ]);
    }

    /** Helper untuk membuat HTTP Request dengan session */
    protected function createRequest(array $data = [], string $method = 'GET', string $uri = '/seksi/validasi'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view seksi.validasi dengan laporan yang sudah diverifikasi penyuluh
     */
    public function test_index_mengembalikan_view_dengan_laporan_diverifikasi()
    {
        $this->actingAs($this->userSeksi);

        // Buat laporan yang sudah diverifikasi penyuluh
        Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 100,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
            'created_at' => now(),
        ]);

        $request = $this->createRequest(['month' => date('Y-m')]);
        $response = $this->controller->index($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('seksi.validasi', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('pelaporans', $data);
        $this->assertArrayHasKey('months', $data);
        $this->assertArrayHasKey('currentMonth', $data);
        $this->assertArrayHasKey('selectedMonth', $data);
        $this->assertNotEmpty($data['pelaporans']);
    }

    /**
     * 2. index() - Hanya menampilkan laporan yang status_verifikasi_penyuluh = 'diverifikasi'
     */
    public function test_index_hanya_menampilkan_laporan_yang_sudah_diverifikasi_penyuluh()
    {
        $this->actingAs($this->userSeksi);

        // Buat laporan yang MASIH pending (belum diverifikasi penyuluh)
        $laporanPending = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 75,
            'status_verifikasi_penyuluh' => 'pending', // Pending
            'status_validasi_seksi' => 'pending',
            'created_at' => now(),
        ]);

        $request = $this->createRequest(['month' => 'all']);
        $response = $this->controller->index($request);
        $data = $response->getData();

        // Laporan pending tidak boleh masuk ke hasil list pelaporans
        $laporanIds = collect($data['pelaporans'])->pluck('laporan_id')->all();
        $this->assertNotContains($laporanPending->laporan_id, $laporanIds);
    }

    /**
     * 3. index() - Memfilter laporan berdasarkan bulan
     */
    public function test_index_memfilter_laporan_berdasarkan_bulan()
    {
        $this->actingAs($this->userSeksi);

        Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 45,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
            'created_at' => now(),
        ]);

        $requestMonth = $this->createRequest(['month' => date('Y-m')]);
        $responseMonth = $this->controller->index($requestMonth);
        $dataMonth = $responseMonth->getData();
        $this->assertNotEmpty($dataMonth['pelaporans']);

        $requestEmpty = $this->createRequest(['month' => '2018-01']);
        $responseEmpty = $this->controller->index($requestEmpty);
        $dataEmpty = $responseEmpty->getData();
        $this->assertCount(0, $dataEmpty['pelaporans']);
    }

    /**
     * 4. validateReport() - Berhasil menyetujui laporan (approved), mengubah status menjadi 'divalidasi', dan mengirim notifikasi
     */
    public function test_validate_report_berhasil_menyetujui_laporan()
    {
        $this->actingAs($this->userSeksi);

        $laporan1 = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 100,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
        ]);

        $subProduk2 = SubProduk::create([
            'produk_id' => $this->produk->produk_id,
            'nama_sub_produk' => 'Kopi Biji 1kg ' . uniqid(),
            'satuan' => 'kg',
        ]);

        $laporan2 = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProduk2->sub_produk_id,
            'jumlah_produksi' => 80,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
        ]);

        $requestData = [
            'status' => 'approved',
            'catatan' => 'Semua data produksi telah divalidasi sesuai standar.',
        ];

        $request = $this->createRequest($requestData, 'POST', '/seksi/validasi/' . $laporan1->laporan_id);
        $response = $this->controller->validateReport($request, $laporan1->laporan_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Laporan berhasil divalidasi', session('success'));

        // Cek update status pada semua laporan di kelompok & jadwal yang sama
        $this->assertDatabaseHas('laporan', [
            'laporan_id' => $laporan1->laporan_id,
            'status_validasi_seksi' => 'divalidasi',
        ]);

        $this->assertDatabaseHas('laporan', [
            'laporan_id' => $laporan2->laporan_id,
            'status_validasi_seksi' => 'divalidasi',
        ]);

        // Cek notifikasi ke Kelompok
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userKelompok->user_id,
            'is_read' => false,
        ]);

        // Cek notifikasi ke Penyuluh
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userPenyuluh->user_id,
            'is_read' => false,
        ]);

        // Cek notifikasi ke Lembaga
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userLembaga->user_id,
            'is_read' => false,
        ]);

        // Cek notifikasi ke Kepala KPHL
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userKphl->user_id,
            'is_read' => false,
        ]);
    }

    /**
     * 5. validateReport() - Berhasil menolak laporan (rejected) beserta catatan penolakan
     */
    public function test_validate_report_berhasil_menolak_laporan_dengan_catatan()
    {
        $this->actingAs($this->userSeksi);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 60,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
        ]);

        // Buat riwayat verifikasi sebelumnya oleh penyuluh
        RiwayatVerifikasi::create([
            'laporan_id' => $laporan->laporan_id,
            'user_id' => $this->userPenyuluh->user_id,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'tanggal_verifikasi' => now(),
        ]);

        $requestData = [
            'status' => 'rejected',
            'catatan' => 'Format laporan tidak sesuai ketentuan lampiran.',
        ];

        $request = $this->createRequest($requestData, 'POST', '/seksi/validasi/' . $laporan->laporan_id);
        $response = $this->controller->validateReport($request, $laporan->laporan_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Laporan berhasil ditolak', session('success'));

        $this->assertDatabaseHas('laporan', [
            'laporan_id' => $laporan->laporan_id,
            'status_validasi_seksi' => 'ditolak',
        ]);

        $this->assertDatabaseHas('riwayat_verifikasi', [
            'laporan_id' => $laporan->laporan_id,
            'status_validasi_seksi' => 'ditolak',
            'catatan_validasi_seksi' => 'Format laporan tidak sesuai ketentuan lampiran.',
        ]);

        // Cek notifikasi penolakan ke Kelompok
        $notifKelompok = Notifikasi::where('user_id', $this->userKelompok->user_id)->latest('notifikasi_id')->first();
        $this->assertNotNull($notifKelompok);
        $this->assertStringContainsString('Format laporan tidak sesuai ketentuan lampiran', $notifKelompok->pesan);
    }

    /**
     * 6. validateReport() - Gagal validasi jika status invalid (bukan approved/rejected)
     */
    public function test_validate_report_gagal_validasi_jika_status_tidak_valid()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userSeksi);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 50,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
        ]);

        $requestData = [
            'status' => 'invalid_status_value',
        ];

        $request = $this->createRequest($requestData, 'POST', '/seksi/validasi/' . $laporan->laporan_id);
        $this->controller->validateReport($request, $laporan->laporan_id);
    }

    /**
     * 7. validateReport() - Gagal validasi jika status rejected tanpa catatan
     */
    public function test_validate_report_gagal_validasi_jika_rejected_tanpa_catatan()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userSeksi);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 50,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
        ]);

        $requestData = [
            'status' => 'rejected',
            'catatan' => null, // Wajib diisi jika ditolak
        ];

        $request = $this->createRequest($requestData, 'POST', '/seksi/validasi/' . $laporan->laporan_id);
        $this->controller->validateReport($request, $laporan->laporan_id);
    }

    /**
     * 8. validateReport() - Gagal jika ID laporan tidak ditemukan di database
     */
    public function test_validate_report_gagal_jika_id_laporan_tidak_ditemukan()
    {
        $this->expectException(ModelNotFoundException::class);

        $this->actingAs($this->userSeksi);

        $requestData = [
            'status' => 'approved',
        ];

        $request = $this->createRequest($requestData, 'POST', '/seksi/validasi/LAP999999');
        $this->controller->validateReport($request, 'LAP999999');
    }
}
