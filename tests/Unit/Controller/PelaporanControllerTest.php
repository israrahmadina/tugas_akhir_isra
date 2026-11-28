<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\PelaporanController;
use App\Models\DokumenPelaporan;
use App\Models\JadwalPelaporan;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Penyuluh;
use App\Models\Produk;
use App\Models\Role;
use App\Models\SubProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PelaporanControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected PelaporanController $controller;
    protected Role $roleAdmin;
    protected Role $roleKelompok;
    protected Role $rolePenyuluh;
    protected Role $roleSeksi;

    protected User $userAdmin;
    protected User $userKelompok;
    protected User $userPenyuluh;
    protected User $userSeksi;

    protected Penyuluh $penyuluh;
    protected KelompokUsaha $kelompok;
    protected Produk $produk;
    protected SubProduk $subProduk;
    protected JadwalPelaporan $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new PelaporanController();

        // 1. Roles
        $this->roleAdmin = Role::firstOrCreate(['role_name' => 'Admin'], ['role_id' => 1]);
        $this->rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'], ['role_id' => 2]);
        $this->roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok Usaha'], ['role_id' => 3]);
        $this->roleSeksi = Role::firstOrCreate(['role_name' => 'Seksi Perencanaan & Pemanfaatan Hutan'], ['role_id' => 4]);

        // 2. Users
        $uniqueSuffix = uniqid();

        $this->userAdmin = User::create([
            'nama' => 'Admin Tester ' . $uniqueSuffix,
            'email' => 'admin_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleAdmin->role_id,
        ]);

        $this->userPenyuluh = User::create([
            'nama' => 'Penyuluh Tester ' . $uniqueSuffix,
            'email' => 'penyuluh_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        $this->userKelompok = User::create([
            'nama' => 'Ketua Kelompok ' . $uniqueSuffix,
            'email' => 'kelompok_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        $this->userSeksi = User::create([
            'nama' => 'Seksi Tester ' . $uniqueSuffix,
            'email' => 'seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        // 3. Penyuluh
        $this->penyuluh = Penyuluh::create([
            'user_id' => $this->userPenyuluh->user_id,
            'nip_penyuluh' => '19890101' . rand(10000000, 99999999),
            'kode_penyuluh' => 'P' . substr($uniqueSuffix, -4),
            'jabatan' => 'Ahli Pertama',
        ]);

        // 4. Kelompok Usaha
        $this->kelompok = KelompokUsaha::create([
            'user_id' => $this->userKelompok->user_id,
            'nama_usaha' => 'Kelompok Usaha ' . $uniqueSuffix,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'tahun_berdiri' => '2021-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'alamat_lengkap' => json_encode(['detail' => 'Alamat Pengujian']),
        ]);

        // 5. Produk & Sub Produk
        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Madu Hutan']);

        $this->produk = Produk::firstOrCreate(
            ['nama_produk' => 'Madu Alam ' . $uniqueSuffix],
            [
                'kategori_id' => $kategori->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
            ]
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Madu Murni 500ml ' . $uniqueSuffix],
            [
                'produk_id' => $this->produk->produk_id,
                'satuan' => 'liter',
            ]
        );

        // Attach subProduk to KelompokUsaha
        $this->kelompok->subProduks()->sync([$this->subProduk->sub_produk_id]);

        // 6. Jadwal Pelaporan
        $this->jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Pelaporan Triwulan I ' . $uniqueSuffix,
            'is_semua' => true,
            'tanggal_mulai' => now()->subDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(10)->toDateString(),
        ]);
    }

    /** Helper untuk membuat HTTP Request dengan session dan login user */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/pelaporan', array $files = []): Request
    {
        $request = Request::create($uri, $method, $data, [], $files);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view kelompok.pelaporan jika user login adalah Kelompok Usaha
     */
    public function test_index_mengembalikan_view_kelompok_pelaporan_untuk_kelompok_usaha()
    {
        $this->actingAs($this->userKelompok);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('kelompok.pelaporan', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('pelaporans', $data);
        $this->assertArrayHasKey('jadwals', $data);
        $this->assertArrayHasKey('tugasPelaporan', $data);
        $this->assertArrayHasKey('hasPreviousStupReport', $data);
    }

    /**
     * 2. index() - Mengembalikan view admin.index_pelaporan jika user login adalah Admin
     */
    public function test_index_mengembalikan_view_admin_index_pelaporan_untuk_admin()
    {
        $this->actingAs($this->userAdmin);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_pelaporan', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('pelaporans', $data);
        $this->assertArrayHasKey('kelompokUsahas', $data);
        $this->assertArrayHasKey('produks', $data);
    }

    /**
     * 3. store() - Berhasil mengirimkan laporan dan mengirimkan notifikasi ke Penyuluh
     */
    public function test_store_berhasil_mengirimkan_laporan_dan_notifikasi_ke_penyuluh()
    {
        $this->actingAs($this->userKelompok);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 50,
            ],
            'jumlah_stup_awal' => 10,
            'jumlah_stup' => 12,
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Laporan berhasil dikirim', session('success'));

        $this->assertDatabaseHas('laporan', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 50,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        // Verifikasi notifikasi terkirim ke Penyuluh
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userPenyuluh->user_id,
            'is_read' => false,
        ]);
    }

    /**
     * 4. store() - Berhasil menyimpan laporan beserta unggahan file bukti
     */
    public function test_store_berhasil_dengan_upload_bukti_file()
    {
        Storage::fake('public');
        $this->actingAs($this->userKelompok);

        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeFile = UploadedFile::fake()->createWithContent('bukti_panen.png', $pngContent);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 30,
            ],
            'bukti_keterangan' => 'Dokumentasi Panen Madu',
        ];

        $files = [
            'bukti_file' => [$fakeFile],
        ];

        $request = $this->createRequest($requestData, 'POST', '/pelaporan', $files);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Laporan berhasil dikirim', session('success'));

        $laporan = Laporan::where('kelompok_id', $this->kelompok->kelompok_id)
            ->where('jadwal_id', $this->jadwal->jadwal_id)
            ->first();

        $this->assertNotNull($laporan);
        $this->assertDatabaseHas('dokumen_pelaporan', [
            'laporan_id' => $laporan->laporan_id,
            'keterangan' => 'Dokumentasi Panen Madu',
        ]);
    }

    /**
     * 5. store() - Otomatis menghitung total produksi dari wisatawan WNA + WNI pada produk wisata
     */
    public function test_store_otomatis_menghitung_jumlah_pengunjung_untuk_produk_wisata()
    {
        $this->actingAs($this->userKelompok);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Jasa Lingkungan / Wisata']);
        $produkWisata = Produk::create([
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Wisata Alam ' . uniqid(),
            'tipe_produk' => 'satuan_tunggal',
            'indikator_pelaporan' => 'pengunjung',
        ]);

        $subProdukWisata = SubProduk::create([
            'produk_id' => $produkWisata->produk_id,
            'nama_sub_produk' => 'Tiket Masuk',
            'satuan' => 'orang',
        ]);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $subProdukWisata->sub_produk_id => 0, // Akan dihitung dari WNA + WNI
            ],
            'jumlah_wna' => 15,
            'jumlah_wni' => 85,
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $this->assertDatabaseHas('laporan', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProdukWisata->sub_produk_id,
            'jumlah_wna' => 15,
            'jumlah_wni' => 85,
            'jumlah_produksi' => 100, // 15 + 85
        ]);
    }

    /**
     * 6. store() - Gagal validasi jika data wajib kosong
     */
    public function test_store_gagal_validasi_jika_data_wajib_kosong()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userKelompok);
        $request = $this->createRequest([]);
        $this->controller->store($request);
    }

    /**
     * 7. store() - Gagal jika produk berbasis target namun target belum diisi oleh Seksi
     */
    public function test_store_gagal_jika_target_belum_diisi_seksi()
    {
        $this->actingAs($this->userKelompok);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Kayu Pertukangan']);
        $produkTarget = Produk::create([
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Kayu Jati ' . uniqid(),
            'tipe_produk' => 'satuan_tunggal',
            'indikator_pelaporan' => 'target',
        ]);

        $subProdukTarget = SubProduk::create([
            'produk_id' => $produkTarget->produk_id,
            'nama_sub_produk' => 'Kayu Balok',
            'satuan' => 'm3',
        ]);

        // Hubungkan ke kelompok tapi tanpa target (null)
        DB::table('kelompok_usaha_sub_produk')->insert([
            'kelompok_sub_id' => 'KLS' . rand(100, 999),
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProdukTarget->sub_produk_id,
            'target_sub_produk' => null,
        ]);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $subProdukTarget->sub_produk_id => 10,
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('target belum diinput oleh Seksi', session('errors')->first('error'));
    }

    /**
     * 8. update() - Berhasil memperbarui laporan yang masih dalam status pending
     */
    public function test_update_berhasil_memperbarui_laporan_pending()
    {
        $this->actingAs($this->userKelompok);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 20,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        $updateData = [
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 75,
            ],
            'jumlah_stup' => 15,
        ];

        $request = $this->createRequest($updateData, 'PUT', '/pelaporan/' . $laporan->laporan_id);
        $response = $this->controller->update($request, $laporan->laporan_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Laporan berhasil diperbarui', session('success'));

        $this->assertDatabaseHas('laporan', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 75,
            'jumlah_stup' => 15,
        ]);
    }

    /**
     * 9. update() - Gagal memperbarui laporan jika sudah diverifikasi oleh Penyuluh atau divalidasi oleh Seksi
     */
    public function test_update_gagal_jika_laporan_sudah_diverifikasi_penyuluh()
    {
        $this->actingAs($this->userKelompok);

        $laporan = Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 40,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'pending',
        ]);

        $updateData = [
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 80,
            ],
        ];

        $request = $this->createRequest($updateData, 'PUT', '/pelaporan/' . $laporan->laporan_id);
        $response = $this->controller->update($request, $laporan->laporan_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('sedang diproses verifikasi atau sudah divalidasi tidak dapat diubah', session('errors')->first('error'));
    }

    /**
     * 10. riwayat() - Mengembalikan view kelompok.riwayat untuk user kelompok usaha
     */
    public function test_riwayat_mengembalikan_view_riwayat()
    {
        $this->actingAs($this->userKelompok);

        $response = $this->controller->riwayat();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('kelompok.riwayat', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('pelaporans', $data);
    }

    /**
     * 11. riwayat() - Melempar 403 HttpException jika user bukan kelompok binaan/usaha
     */
    public function test_riwayat_menolak_akses_jika_bukan_kelompok_usaha()
    {
        $this->expectException(HttpException::class);

        $this->actingAs($this->userAdmin);
        $this->controller->riwayat();
    }

    /**
     * 12. downloadLaporan() - Mengembalikan response download Excel dengan header yang benar
     */
    public function test_download_laporan_excel_berhasil()
    {
        Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 100,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi' => 'divalidasi',
        ]);

        $request = $this->createRequest([
            'jenis_laporan' => 'per_kelompok',
            'kelompok_id' => $this->kelompok->kelompok_id,
            'tahun' => 'all',
        ], 'GET', '/pelaporan/download');

        $response = $this->controller->downloadLaporan($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('application/vnd.ms-excel', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=', $response->headers->get('Content-Disposition'));
    }
}
