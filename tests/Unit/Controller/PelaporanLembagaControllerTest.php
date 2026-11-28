<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Lembaga\PelaporanLembagaController;
use App\Models\DokumenPelaporan;
use App\Models\JadwalPelaporan;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\Laporan;
use App\Models\Lembaga;
use App\Models\Notifikasi;
use App\Models\Penyuluh;
use App\Models\Produk;
use App\Models\Role;
use App\Models\SubProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PelaporanLembagaControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected PelaporanLembagaController $controller;
    protected Role $roleLembaga;
    protected Role $rolePenyuluh;
    protected Role $roleKelompok;
    protected Role $roleSeksi;

    protected User $userLembaga;
    protected User $userPenyuluh;
    protected User $userKelompok;
    protected User $userSeksi;

    protected Lembaga $lembaga;
    protected Penyuluh $penyuluh;
    protected KelompokUsaha $kelompok;
    protected Produk $produk;
    protected SubProduk $subProduk;
    protected JadwalPelaporan $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new PelaporanLembagaController();

        // 1. Roles
        $this->roleLembaga = Role::firstOrCreate(['role_name' => 'Lembaga'], ['role_id' => 6]);
        $this->rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'], ['role_id' => 2]);
        $this->roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok Usaha'], ['role_id' => 3]);
        $this->roleSeksi = Role::firstOrCreate(['role_name' => 'Seksi Perencanaan & Pemanfaatan Hutan'], ['role_id' => 4]);

        $uniqueSuffix = uniqid();

        // 2. Users
        $this->userLembaga = User::create([
            'nama' => 'Pengurus Lembaga ' . $uniqueSuffix,
            'email' => 'lembaga_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $this->userPenyuluh = User::create([
            'nama' => 'Penyuluh ' . $uniqueSuffix,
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
            'nama' => 'Seksi ' . $uniqueSuffix,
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

        // 4. Lembaga
        $this->lembaga = Lembaga::create([
            'user_id' => $this->userLembaga->user_id,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'nama_lembaga' => 'Lembaga Pengelola ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'SK_penetapan' => 'SK-LBG-' . $uniqueSuffix,
        ]);

        // 5. Kelompok Usaha di bawah Lembaga
        $this->kelompok = KelompokUsaha::create([
            'user_id' => $this->userKelompok->user_id,
            'lembaga_id' => $this->lembaga->lembaga_id,
            'nama_usaha' => 'Kelompok Tani Binaan ' . $uniqueSuffix,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'tahun_berdiri' => '2021-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'alamat_lengkap' => json_encode(['detail' => 'Alamat Pengujian']),
        ]);

        // 6. Produk & Sub Produk
        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Madu Hutan']);

        $this->produk = Produk::firstOrCreate(
            ['nama_produk' => 'Madu Lembaga ' . $uniqueSuffix],
            [
                'kategori_id' => $kategori->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
            ]
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Madu Murni Botol ' . $uniqueSuffix],
            [
                'produk_id' => $this->produk->produk_id,
                'satuan' => 'liter',
            ]
        );

        // Attach subProduk to KelompokUsaha
        $this->kelompok->subProduks()->sync([$this->subProduk->sub_produk_id]);

        // 7. Jadwal Pelaporan
        $this->jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Triwulan Lembaga ' . $uniqueSuffix,
            'is_semua' => true,
            'tanggal_mulai' => now()->subDays(5)->toDateString(),
            'tanggal_selesai' => now()->addDays(10)->toDateString(),
        ]);
    }

    /** Helper untuk membuat HTTP Request dengan session */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/lembaga/pelaporan', array $files = []): Request
    {
        $request = Request::create($uri, $method, $data, [], $files);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view lembaga.pelaporan_lembaga dengan data kelompok, tugasPerKelompok, dan lembaga
     */
    public function test_index_mengembalikan_view_dengan_data_kelompok_dan_tugas()
    {
        $this->actingAs($this->userLembaga);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('lembaga.pelaporan_lembaga', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('kelompoks', $data);
        $this->assertArrayHasKey('tugasPerKelompok', $data);
        $this->assertArrayHasKey('lembaga', $data);
        $this->assertTrue(isset($data['tugasPerKelompok'][$this->kelompok->kelompok_id]));
    }

    /**
     * 2. index() - Melempar HttpException 403 jika user login tidak memiliki profil lembaga
     */
    public function test_index_menolak_akses_jika_user_bukan_lembaga()
    {
        $this->expectException(HttpException::class);

        $this->actingAs($this->userKelompok);
        $this->controller->index();
    }

    /**
     * 3. index() - Mengidentifikasi status laporan (Selesai dan dilaporkan oleh Kelompok vs Lembaga)
     */
    public function test_index_mendeteksi_status_laporan_dan_pembuat_laporan()
    {
        $this->actingAs($this->userLembaga);

        // Buat laporan oleh Kelompok Usaha
        Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 25,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
            'created_by' => $this->userKelompok->user_id,
            'created_at' => now()->subDay(),
        ]);

        $response = $this->controller->index();
        $data = $response->getData();
        $tasks = $data['tugasPerKelompok'][$this->kelompok->kelompok_id]['tasks'];
        $task = collect($tasks)->firstWhere('jadwal.jadwal_id', $this->jadwal->jadwal_id);

        $this->assertNotNull($task);
        $this->assertEquals('Selesai', $task['status']);
        $this->assertTrue($task['reportedByKelompok']);
        $this->assertFalse($task['reportedByLembaga']);
    }

    /**
     * 4. index() - Mendeteksi hasPendingTarget bernilai true jika ada produk bertarget yang belum diset targetnya
     */
    public function test_index_mendeteksi_pending_target()
    {
        $this->actingAs($this->userLembaga);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Kayu Pertukangan']);
        $produkTarget = Produk::create([
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Kayu Uji Target ' . uniqid(),
            'tipe_produk' => 'satuan_tunggal',
            'indikator_pelaporan' => 'target',
        ]);

        $subProdukTarget = SubProduk::create([
            'produk_id' => $produkTarget->produk_id,
            'nama_sub_produk' => 'Kayu Balok Target',
            'satuan' => 'm3',
        ]);

        // Hubungkan pivot tanpa nilai target
        DB::table('kelompok_usaha_sub_produk')->insert([
            'kelompok_sub_id' => 'KLS' . rand(100, 999),
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProdukTarget->sub_produk_id,
            'target_sub_produk' => null,
        ]);

        $response = $this->controller->index();
        $data = $response->getData();

        $this->assertTrue($data['tugasPerKelompok'][$this->kelompok->kelompok_id]['hasPendingTarget']);
    }

    /**
     * 5. store() - Berhasil mengirimkan laporan atas nama kelompok dan mengirimkan notifikasi ke Penyuluh
     */
    public function test_store_berhasil_mengirimkan_laporan_dan_notifikasi_ke_penyuluh()
    {
        $this->actingAs($this->userLembaga);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 40,
            ],
            'jumlah_stup_awal' => 5,
            'jumlah_stup' => 6,
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(route('lembaga.pelaporan'), $response->getTargetUrl());
        $this->assertStringContainsString('Laporan berhasil dikirim atas nama', session('success'));

        $this->assertDatabaseHas('laporan', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 40,
            'jumlah_stup_awal' => 5,
            'jumlah_stup' => 6,
            'created_by' => $this->userLembaga->user_id,
        ]);

        // Notifikasi ke penyuluh terkirim
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userPenyuluh->user_id,
            'is_read' => false,
        ]);
    }

    /**
     * 6. store() - Berhasil menyimpan berkas bukti pelaporan
     */
    public function test_store_berhasil_dengan_upload_bukti_file()
    {
        Storage::fake('public');
        $this->actingAs($this->userLembaga);

        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeFile = UploadedFile::fake()->createWithContent('bukti_lembaga.png', $pngContent);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 35,
            ],
            'bukti_keterangan' => 'Dokumentasi Lembaga',
        ];

        $files = [
            'bukti_file' => [$fakeFile],
        ];

        $request = $this->createRequest($requestData, 'POST', '/lembaga/pelaporan', $files);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $laporan = Laporan::where('kelompok_id', $this->kelompok->kelompok_id)
            ->where('jadwal_id', $this->jadwal->jadwal_id)
            ->first();

        $this->assertNotNull($laporan);
        $this->assertDatabaseHas('dokumen_pelaporan', [
            'laporan_id' => $laporan->laporan_id,
            'keterangan' => 'Dokumentasi Lembaga',
        ]);
    }

    /**
     * 7. store() - Otomatis menghitung total pengunjung (WNA + WNI) jika produk berindikator pengunjung
     */
    public function test_store_otomatis_menghitung_jumlah_pengunjung()
    {
        $this->actingAs($this->userLembaga);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Ekowisata Hutan']);
        $produkWisata = Produk::create([
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Wisata Air Terjun ' . uniqid(),
            'tipe_produk' => 'satuan_tunggal',
            'indikator_pelaporan' => 'pengunjung',
        ]);

        $subProdukWisata = SubProduk::create([
            'produk_id' => $produkWisata->produk_id,
            'nama_sub_produk' => 'Karcis Masuk Wisata',
            'satuan' => 'orang',
        ]);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $subProdukWisata->sub_produk_id => 0,
            ],
            'jumlah_wna' => 20,
            'jumlah_wni' => 80,
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $this->assertDatabaseHas('laporan', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProdukWisata->sub_produk_id,
            'jumlah_wna' => 20,
            'jumlah_wni' => 80,
            'jumlah_produksi' => 100, // 20 + 80
        ]);
    }

    /**
     * 8. store() - Mengambil nilai target dari pivot kelompok_usaha_sub_produk jika produk menggunakan target
     */
    public function test_store_mengisi_target_laporan_dari_pivot()
    {
        $this->actingAs($this->userLembaga);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Hasil Hutan Kayu']);
        $produkTarget = Produk::create([
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Kayu Sengon ' . uniqid(),
            'tipe_produk' => 'satuan_tunggal',
            'indikator_pelaporan' => 'target',
        ]);

        $subProdukTarget = SubProduk::create([
            'produk_id' => $produkTarget->produk_id,
            'nama_sub_produk' => 'Kayu Sengon Olahan',
            'satuan' => 'm3',
        ]);

        // Pasang target di pivot
        DB::table('kelompok_usaha_sub_produk')->insert([
            'kelompok_sub_id' => 'KLS' . rand(100, 999),
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProdukTarget->sub_produk_id,
            'target_sub_produk' => 150.50,
        ]);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $subProdukTarget->sub_produk_id => 50,
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $this->assertDatabaseHas('laporan', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProdukTarget->sub_produk_id,
            'target_laporan' => 150.50,
        ]);
    }

    /**
     * 9. store() - Tidak menyimpan stup awal (null) jika kelompok sudah memiliki riwayat pelaporan stup sebelumnya
     */
    public function test_store_meniadakan_stup_awal_jika_sudah_pernah_lapor_stup()
    {
        $this->actingAs($this->userLembaga);

        // Buat laporan stup sebelumnya
        Laporan::create([
            'jadwal_id' => $this->jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 10,
            'jumlah_stup_awal' => 100,
            'jumlah_stup' => 105,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
            'created_by' => $this->userLembaga->user_id,
        ]);

        // Buat jadwal baru untuk laporan berikutnya
        $jadwal2 = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Periode 2 ' . uniqid(),
            'is_semua' => true,
            'tanggal_mulai' => now()->subDays(1)->toDateString(),
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
        ]);

        $requestData = [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $jadwal2->jadwal_id,
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 15,
            ],
            'jumlah_stup_awal' => 100, // Mencoba kirim stup awal lagi
            'jumlah_stup' => 110,
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $this->assertDatabaseHas('laporan', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'jadwal_id' => $jadwal2->jadwal_id,
            'jumlah_stup_awal' => null, // Stup awal harus null
            'jumlah_stup' => 110,
        ]);
    }

    /**
     * 10. store() - Gagal validasi jika data wajib tidak diisi
     */
    public function test_store_gagal_validasi_jika_data_wajib_kosong()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userLembaga);
        $request = $this->createRequest([]);
        $this->controller->store($request);
    }

    /**
     * 11. store() - Gagal jika kelompok tidak terdaftar di bawah lembaga yang sedang login
     */
    public function test_store_gagal_jika_kelompok_bukan_di_bawah_lembaga_ini()
    {
        $this->actingAs($this->userLembaga);

        // Buat kelompok di bawah lembaga lain / tanpa lembaga
        $userKelompokLain = User::create([
            'nama' => 'Kelompok Lain ' . uniqid(),
            'email' => 'kelompok_lain_' . uniqid() . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        $kelompokLain = KelompokUsaha::create([
            'user_id' => $userKelompokLain->user_id,
            'lembaga_id' => null, // Bukan di bawah lembaga login
            'nama_usaha' => 'Kelompok Lain ' . uniqid(),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'tahun_berdiri' => '2021-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'alamat_lengkap' => json_encode(['detail' => 'Alamat Pengujian']),
        ]);

        $requestData = [
            'kelompok_id' => $kelompokLain->kelompok_id,
            'jadwal_id' => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [
                $this->subProduk->sub_produk_id => 10,
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('Kelompok usaha tidak ditemukan di bawah lembaga ini', session('errors')->first('error'));
    }

    /**
     * 12. store() - Gagal jika produk target belum diinput oleh Seksi
     */
    public function test_store_gagal_jika_target_belum_diinput_seksi()
    {
        $this->actingAs($this->userLembaga);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Kayu Pertukangan']);
        $produkTarget = Produk::create([
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Kayu Meranti ' . uniqid(),
            'tipe_produk' => 'satuan_tunggal',
            'indikator_pelaporan' => 'target',
        ]);

        $subProdukTarget = SubProduk::create([
            'produk_id' => $produkTarget->produk_id,
            'nama_sub_produk' => 'Kayu Balok Meranti',
            'satuan' => 'm3',
        ]);

        // Hubungkan pivot tanpa nilai target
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
     * 13. riwayat() - Mengembalikan view lembaga.riwayat_lembaga dengan data pelaporans dan lembaga
     */
    public function test_riwayat_mengembalikan_view_dengan_data_pelaporan()
    {
        $this->actingAs($this->userLembaga);

        $response = $this->controller->riwayat();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('lembaga.riwayat_lembaga', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('pelaporans', $data);
        $this->assertArrayHasKey('lembaga', $data);
    }

    /**
     * 14. riwayat() - Melempar HttpException 403 jika user tidak terhubung dengan lembaga
     */
    public function test_riwayat_menolak_akses_jika_bukan_lembaga()
    {
        $this->expectException(HttpException::class);

        $this->actingAs($this->userKelompok);
        $this->controller->riwayat();
    }
}
