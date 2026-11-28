<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Penyuluh\VerifikasiController;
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

class VerifikasiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected VerifikasiController $controller;
    protected Role $rolePenyuluh;
    protected Role $roleKelompok;
    protected Role $roleLembaga;
    protected Role $roleSeksi;

    protected User $userPenyuluh;
    protected User $userKelompok;
    protected User $userLembaga;
    protected User $userSeksi;

    protected Penyuluh $penyuluh;
    protected Lembaga $lembaga;
    protected KelompokUsaha $kelompok;
    protected Produk $produk;
    protected SubProduk $subProduk;
    protected JadwalPelaporan $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new VerifikasiController();

        // 1. Roles
        $this->rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'], ['role_id' => 2]);
        $this->roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok Usaha'], ['role_id' => 3]);
        $this->roleSeksi = Role::firstOrCreate(['role_name' => 'Seksi'], ['role_id' => 4]);
        $this->roleLembaga = Role::firstOrCreate(['role_name' => 'Lembaga'], ['role_id' => 6]);

        $uniqueSuffix = uniqid();

        // 2. Users
        $this->userPenyuluh = User::create([
            'nama' => 'Penyuluh Verifikator ' . $uniqueSuffix,
            'email' => 'verifikator_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        $this->userKelompok = User::create([
            'nama' => 'Ketua Kelompok ' . $uniqueSuffix,
            'email' => 'kelompok_verif_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        $this->userLembaga = User::create([
            'nama' => 'Pengurus Lembaga ' . $uniqueSuffix,
            'email' => 'lembaga_verif_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $this->userSeksi = User::create([
            'nama' => 'Seksi Validasi ' . $uniqueSuffix,
            'email' => 'seksi_verif_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        // 3. Penyuluh
        $this->penyuluh = Penyuluh::create([
            'user_id' => $this->userPenyuluh->user_id,
            'nip_penyuluh' => '19890101' . rand(10000000, 99999999),
            'kode_penyuluh' => 'P' . substr($uniqueSuffix, -4),
            'jabatan' => 'Ahli Madya',
        ]);

        // 4. Lembaga
        $this->lembaga = Lembaga::create([
            'user_id' => $this->userLembaga->user_id,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'nama_lembaga' => 'Lembaga Induk ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'SK_penetapan' => 'SK-LBG-VRF-' . $uniqueSuffix,
        ]);

        // 5. Kelompok Usaha
        $this->kelompok = KelompokUsaha::create([
            'user_id' => $this->userKelompok->user_id,
            'lembaga_id' => $this->lembaga->lembaga_id,
            'nama_usaha' => 'Kelompok Binaan ' . $uniqueSuffix,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'tahun_berdiri' => '2022-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'alamat_lengkap' => json_encode(['detail' => 'Alamat Pengujian']),
        ]);

        // 6. Produk & Sub Produk
        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Hasil Hutan Bukan Kayu']);

        $this->produk = Produk::firstOrCreate(
            ['nama_produk' => 'Minyak Kayu Putih ' . $uniqueSuffix],
            [
                'kategori_id' => $kategori->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
            ]
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Minyak Kayu Putih 100ml ' . $uniqueSuffix],
            [
                'produk_id' => $this->produk->produk_id,
                'satuan' => 'liter',
            ]
        );

        $this->kelompok->subProduks()->sync([$this->subProduk->sub_produk_id]);

        // 7. Jadwal Pelaporan
        $this->jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Verifikasi ' . $uniqueSuffix,
            'is_semua' => true,
            'tanggal_mulai' => now()->subDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
        ]);
    }

    /** Helper untuk membuat HTTP Request dengan session */
    protected function createRequest(array $data = [], string $method = 'GET', string $uri = '/penyuluh/verifikasi'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view penyuluh.verifikasi dengan data pelaporans dan filter bulan
     */
    public function test_index_mengembalikan_view_verifikasi_untuk_penyuluh()
    {
        $this->actingAs($this->userPenyuluh);

        // Buat laporan untuk kelompok binaan
        Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 50,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
            'created_at' => now(),
        ]);

        $request = $this->createRequest(['month' => date('Y-m')]);
        $response = $this->controller->index($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('penyuluh.verifikasi', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('pelaporans', $data);
        $this->assertArrayHasKey('months', $data);
        $this->assertArrayHasKey('currentMonth', $data);
        $this->assertArrayHasKey('selectedMonth', $data);
        $this->assertNotEmpty($data['pelaporans']);
    }

    /**
     * 2. index() - Redirect back dengan error jika user bukan penyuluh
     */
    public function test_index_redirect_jika_user_bukan_penyuluh()
    {
        $this->actingAs($this->userKelompok);

        $request = $this->createRequest();
        $response = $this->controller->index($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('Data Penyuluh tidak ditemukan', session('errors')->first('error'));
    }

    /**
     * 3. index() - Berhasil memfilter laporan berdasarkan bulan tertentu dan opsi 'all'
     */
    public function test_index_memfilter_laporan_berdasarkan_bulan()
    {
        $this->actingAs($this->userPenyuluh);

        // Laporan bulan ini
        $laporanBulanIni = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 10,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
            'created_at' => now(),
        ]);

        // Filter bulan ini
        $request = $this->createRequest(['month' => date('Y-m')]);
        $response = $this->controller->index($request);
        $data = $response->getData();
        $this->assertCount(1, $data['pelaporans']);

        // Filter 'all'
        $requestAll = $this->createRequest(['month' => 'all']);
        $responseAll = $this->controller->index($requestAll);
        $dataAll = $responseAll->getData();
        $this->assertNotEmpty($dataAll['pelaporans']);

        // Filter bulan yang tidak ada datanya
        $requestKosong = $this->createRequest(['month' => '2019-01']);
        $responseKosong = $this->controller->index($requestKosong);
        $dataKosong = $responseKosong->getData();
        $this->assertCount(0, $dataKosong['pelaporans']);
    }

    /**
     * 4. verify() - Berhasil menyetujui laporan (approved), mengubah status menjadi 'diverifikasi', membuat riwayat, dan kirim notifikasi
     */
    public function test_verify_berhasil_menyetujui_laporan()
    {
        $this->actingAs($this->userPenyuluh);

        // Buat 2 laporan dalam kelompok dan jadwal yang sama (multi sub-produk)
        $laporan1 = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 100,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        $subProduk2 = SubProduk::create([
            'produk_id' => $this->produk->produk_id,
            'nama_sub_produk' => 'Minyak Kayu Putih 250ml ' . uniqid(),
            'satuan' => 'liter',
        ]);

        $laporan2 = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProduk2->sub_produk_id,
            'jumlah_produksi' => 80,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        $requestData = [
            'status' => 'approved',
            'catatan' => 'Data produksi sesuai dengan hasil lapang.',
        ];

        $request = $this->createRequest($requestData, 'POST', '/penyuluh/verifikasi/' . $laporan1->laporan_id);
        $response = $this->controller->verify($request, $laporan1->laporan_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Laporan berhasil diverifikasi', session('success'));

        // Cek update status pada SEMUA laporan di jadwal & kelompok yang sama
        $this->assertDatabaseHas('laporan', [
            'laporan_id' => $laporan1->laporan_id,
            'status_verifikasi_penyuluh' => 'diverifikasi',
        ]);

        $this->assertDatabaseHas('laporan', [
            'laporan_id' => $laporan2->laporan_id,
            'status_verifikasi_penyuluh' => 'diverifikasi',
        ]);

        // Cek riwayat verifikasi
        $this->assertDatabaseHas('riwayat_verifikasi', [
            'laporan_id' => $laporan1->laporan_id,
            'user_id' => $this->userPenyuluh->user_id,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'catatan_verifikasi_penyuluh' => 'Data produksi sesuai dengan hasil lapang.',
        ]);

        // Cek notifikasi ke Kelompok
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userKelompok->user_id,
            'is_read' => false,
        ]);

        // Cek notifikasi ke Seksi
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userSeksi->user_id,
            'is_read' => false,
        ]);

        // Cek notifikasi ke Lembaga
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userLembaga->user_id,
            'is_read' => false,
        ]);
    }

    /**
     * 5. verify() - Berhasil menolak laporan (rejected) beserta catatan penolakan
     */
    public function test_verify_berhasil_menolak_laporan_dengan_catatan()
    {
        $this->actingAs($this->userPenyuluh);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 100,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        $requestData = [
            'status' => 'rejected',
            'catatan' => 'Bukti foto panen kurang jelas dan buram.',
        ];

        $request = $this->createRequest($requestData, 'POST', '/penyuluh/verifikasi/' . $laporan->laporan_id);
        $response = $this->controller->verify($request, $laporan->laporan_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Laporan berhasil ditolak', session('success'));

        $this->assertDatabaseHas('laporan', [
            'laporan_id' => $laporan->laporan_id,
            'status_verifikasi_penyuluh' => 'ditolak',
        ]);

        $this->assertDatabaseHas('riwayat_verifikasi', [
            'laporan_id' => $laporan->laporan_id,
            'user_id' => $this->userPenyuluh->user_id,
            'status_verifikasi_penyuluh' => 'ditolak',
            'catatan_verifikasi_penyuluh' => 'Bukti foto panen kurang jelas dan buram.',
        ]);

        // Cek notifikasi alasan penolakan
        $notifKelompok = Notifikasi::where('user_id', $this->userKelompok->user_id)->latest('notifikasi_id')->first();
        $this->assertNotNull($notifKelompok);
        $this->assertStringContainsString('Bukti foto panen kurang jelas dan buram', $notifKelompok->pesan);
    }

    /**
     * 6. verify() - Gagal validasi jika status tidak valid (bukan approved/rejected)
     */
    public function test_verify_gagal_validasi_jika_status_tidak_valid()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userPenyuluh);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 50,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        $requestData = [
            'status' => 'invalid_status',
        ];

        $request = $this->createRequest($requestData, 'POST', '/penyuluh/verifikasi/' . $laporan->laporan_id);
        $this->controller->verify($request, $laporan->laporan_id);
    }

    /**
     * 7. verify() - Gagal validasi jika rejected tetapi catatan tidak diisi
     */
    public function test_verify_gagal_validasi_jika_rejected_tanpa_catatan()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userPenyuluh);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 50,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        $requestData = [
            'status' => 'rejected',
            'catatan' => null, // Catatan wajib jika ditolak
        ];

        $request = $this->createRequest($requestData, 'POST', '/penyuluh/verifikasi/' . $laporan->laporan_id);
        $this->controller->verify($request, $laporan->laporan_id);
    }

    /**
     * 8. verify() - Gagal jika ID laporan tidak ditemukan di database
     */
    public function test_verify_gagal_jika_id_laporan_tidak_ditemukan()
    {
        $this->expectException(ModelNotFoundException::class);

        $this->actingAs($this->userPenyuluh);

        $requestData = [
            'status' => 'approved',
        ];

        $request = $this->createRequest($requestData, 'POST', '/penyuluh/verifikasi/LAP999999');
        $this->controller->verify($request, 'LAP999999');
    }
}
