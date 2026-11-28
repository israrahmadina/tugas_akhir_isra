<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Seksi\JadwalSeksiController;
use App\Models\JadwalKelompokUsaha;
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
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JadwalSeksiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected JadwalSeksiController $controller;
    protected Role $roleSeksi;
    protected Role $roleKelompok;
    protected Role $rolePenyuluh;
    protected Role $roleLembaga;

    protected User $userSeksi;
    protected User $userSeksiLain;
    protected User $userKelompok;
    protected User $userPenyuluh;
    protected User $userLembaga;

    protected Penyuluh $penyuluh;
    protected Lembaga $lembaga;
    protected KelompokUsaha $kelompok;
    protected Produk $produk;
    protected SubProduk $subProduk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new JadwalSeksiController();

        // 1. Roles
        $this->roleSeksi = Role::firstOrCreate(['role_name' => 'Seksi'], ['role_id' => 4]);
        $this->roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok Usaha'], ['role_id' => 3]);
        $this->rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'], ['role_id' => 2]);
        $this->roleLembaga = Role::firstOrCreate(['role_name' => 'Lembaga'], ['role_id' => 6]);

        $uniqueSuffix = uniqid();

        // 2. Users
        $this->userSeksi = User::create([
            'nama' => 'Petugas Seksi ' . $uniqueSuffix,
            'email' => 'seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $this->userSeksiLain = User::create([
            'nama' => 'Petugas Seksi Lain ' . $uniqueSuffix,
            'email' => 'seksi_lain_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $this->userPenyuluh = User::create([
            'nama' => 'Penyuluh ' . $uniqueSuffix,
            'email' => 'penyuluh_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        $this->userLembaga = User::create([
            'nama' => 'Lembaga ' . $uniqueSuffix,
            'email' => 'lembaga_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $this->userKelompok = User::create([
            'nama' => 'Ketua Kelompok ' . $uniqueSuffix,
            'email' => 'kelompok_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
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
            'nama_lembaga' => 'Lembaga ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'SK_penetapan' => 'SK-JADWAL-' . $uniqueSuffix,
        ]);

        // 5. Kelompok Usaha
        $this->kelompok = KelompokUsaha::create([
            'user_id' => $this->userKelompok->user_id,
            'lembaga_id' => $this->lembaga->lembaga_id,
            'nama_usaha' => 'Kelompok Jadwal ' . $uniqueSuffix,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'tahun_berdiri' => '2021-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'alamat_lengkap' => json_encode(['detail' => 'Alamat Jadwal']),
        ]);

        // 6. Produk & Sub Produk
        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Hasil Hutan Madu']);

        $this->produk = Produk::firstOrCreate(
            ['nama_produk' => 'Madu Jadwal ' . $uniqueSuffix],
            [
                'kategori_id' => $kategori->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
            ]
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Madu 250ml ' . $uniqueSuffix],
            [
                'produk_id' => $this->produk->produk_id,
                'satuan' => 'liter',
            ]
        );

        $this->kelompok->subProduks()->sync([$this->subProduk->sub_produk_id]);
    }

    /** Helper untuk membuat HTTP Request dengan session */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/seksi/jadwal'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view seksi.jadwal_seksi dengan data jadwals dan kelompoks
     */
    public function test_index_mengembalikan_view_dengan_data_jadwal_dan_kelompok()
    {
        $this->actingAs($this->userSeksi);

        $jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Index Test',
            'is_semua' => true,
            'tanggal_mulai' => '2030-01-01',
            'tanggal_selesai' => '2030-01-15',
        ]);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('seksi.jadwal_seksi', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('jadwals', $data);
        $this->assertArrayHasKey('kelompoks', $data);
    }

    /**
     * 2. store() - Berhasil membuat jadwal untuk semua kelompok (is_semua = 1) dan mengirim notifikasi
     */
    public function test_store_berhasil_membuat_jadwal_untuk_semua_kelompok()
    {
        $this->actingAs($this->userSeksi);

        $uniqueSubject = 'Jadwal Semua ' . uniqid();
        $requestData = [
            'subjek' => $uniqueSubject,
            'is_semua' => '1',
            'tanggal_mulai' => '2031-01-01',
            'tanggal_selesai' => '2031-01-31',
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Jadwal pelaporan berhasil dibuat.', session('success'));

        $this->assertDatabaseHas('jadwal_pelaporan', [
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => $uniqueSubject,
            'is_semua' => true,
            'tanggal_mulai' => '2031-01-01',
            'tanggal_selesai' => '2031-01-31',
        ]);

        // Cek notifikasi ke Kelompok Usaha
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userKelompok->user_id,
            'is_read' => false,
        ]);

        // Cek notifikasi ke Lembaga
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->userLembaga->user_id,
            'is_read' => false,
        ]);
    }

    /**
     * 3. store() - Berhasil membuat jadwal untuk kelompok spesifik (is_semua = 0)
     */
    public function test_store_berhasil_membuat_jadwal_spesifik_kelompok()
    {
        $this->actingAs($this->userSeksi);

        $uniqueSubject = 'Jadwal Spesifik ' . uniqid();
        $requestData = [
            'subjek' => $uniqueSubject,
            'is_semua' => '0',
            'tanggal_mulai' => '2032-02-01',
            'tanggal_selesai' => '2032-02-15',
            'kelompok_ids' => [$this->kelompok->kelompok_id],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Jadwal pelaporan berhasil dibuat.', session('success'));

        $jadwal = JadwalPelaporan::where('subjek', $uniqueSubject)->first();
        $this->assertNotNull($jadwal);
        $this->assertFalse((bool)$jadwal->is_semua);

        $this->assertDatabaseHas('jadwal_kelompok_usaha', [
            'jadwal_id' => $jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
        ]);
    }

    /**
     * 4. store() - Gagal validasi jika data wajib kosong
     */
    public function test_store_gagal_validasi_jika_data_wajib_kosong()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userSeksi);
        $request = $this->createRequest([]);
        $this->controller->store($request);
    }

    /**
     * 5. store() - Gagal validasi jika tanggal selesai sebelum tanggal mulai
     */
    public function test_store_gagal_validasi_jika_tanggal_selesai_sebelum_mulai()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userSeksi);
        $requestData = [
            'is_semua' => '1',
            'tanggal_mulai' => '2033-05-10',
            'tanggal_selesai' => '2033-05-01', // Selesai sebelum mulai
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 6. store() - Gagal validasi jika is_semua = 0 tetapi kelompok_ids kosong
     */
    public function test_store_gagal_validasi_jika_is_semua_nol_tanpa_kelompok_ids()
    {
        $this->expectException(ValidationException::class);

        $this->actingAs($this->userSeksi);
        $requestData = [
            'is_semua' => '0',
            'tanggal_mulai' => '2033-06-01',
            'tanggal_selesai' => '2033-06-15',
            // kelompok_ids omitted
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 7. store() - Gagal jika kelompok yang dipilih memiliki pending target
     */
    public function test_store_gagal_jika_kelompok_memiliki_pending_target()
    {
        $this->actingAs($this->userSeksi);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Kayu Olahan']);
        $produkTarget = Produk::create([
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Kayu Pending ' . uniqid(),
            'tipe_produk' => 'satuan_tunggal',
            'indikator_pelaporan' => 'target',
        ]);

        $subProdukTarget = SubProduk::create([
            'produk_id' => $produkTarget->produk_id,
            'nama_sub_produk' => 'Balok Kayu',
            'satuan' => 'm3',
        ]);

        DB::table('kelompok_usaha_sub_produk')->insert([
            'kelompok_sub_id' => 'KLS' . rand(100, 999),
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $subProdukTarget->sub_produk_id,
            'target_sub_produk' => null, // Pending target
        ]);

        $requestData = [
            'subjek' => 'Jadwal Pending Target Test',
            'is_semua' => '0',
            'tanggal_mulai' => '2034-01-01',
            'tanggal_selesai' => '2034-01-15',
            'kelompok_ids' => [$this->kelompok->kelompok_id],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('belum memiliki target produksi dari Seksi', session('errors')->first('kelompok_ids'));
    }

    /**
     * 8. store() - Gagal jika rentang tanggal bentrok (overlap) dengan jadwal yang sudah ada
     */
    public function test_store_gagal_jika_tanggal_bentrok()
    {
        $this->actingAs($this->userSeksi);

        // Buat jadwal existing
        JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Existing Overlap',
            'is_semua' => true,
            'tanggal_mulai' => '2035-03-01',
            'tanggal_selesai' => '2035-03-31',
        ]);

        // Coba buat jadwal yang overlap di rentang tanggal tersebut
        $requestData = [
            'subjek' => 'Jadwal Bentrok',
            'is_semua' => '1',
            'tanggal_mulai' => '2035-03-15',
            'tanggal_selesai' => '2035-04-15',
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('bentrok dengan jadwal yang sudah ada', session('errors')->first('tanggal_mulai'));
    }

    /**
     * 9. update() - Berhasil memperbarui jadwal pelaporan
     */
    public function test_update_berhasil_memperbarui_jadwal()
    {
        $this->actingAs($this->userSeksi);

        $jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Awal Update',
            'is_semua' => true,
            'tanggal_mulai' => '2036-07-01',
            'tanggal_selesai' => '2036-07-15',
        ]);

        $updateData = [
            'subjek' => 'Jadwal Berhasil Diperbarui',
            'is_semua' => '0',
            'tanggal_mulai' => '2036-07-05',
            'tanggal_selesai' => '2036-07-20',
            'kelompok_ids' => [$this->kelompok->kelompok_id],
        ];

        $request = $this->createRequest($updateData, 'PUT', '/seksi/jadwal/' . $jadwal->jadwal_id);
        $response = $this->controller->update($request, $jadwal->jadwal_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Jadwal pelaporan berhasil diperbarui.', session('success'));

        $this->assertDatabaseHas('jadwal_pelaporan', [
            'jadwal_id' => $jadwal->jadwal_id,
            'subjek' => 'Jadwal Berhasil Diperbarui',
            'tanggal_mulai' => '2036-07-05',
            'tanggal_selesai' => '2036-07-20',
        ]);

        $this->assertDatabaseHas('jadwal_kelompok_usaha', [
            'jadwal_id' => $jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
        ]);
    }

    /**
     * 10. update() - Gagal jika jadwal bukan milik user seksi yang sedang login
     */
    public function test_update_gagal_jika_jadwal_milik_seksi_lain()
    {
        $this->expectException(ModelNotFoundException::class);

        $this->actingAs($this->userSeksi);

        $jadwalLain = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksiLain->user_id,
            'subjek' => 'Jadwal Seksi Lain',
            'is_semua' => true,
            'tanggal_mulai' => '2037-01-01',
            'tanggal_selesai' => '2037-01-15',
        ]);

        $updateData = [
            'subjek' => 'Hacker Update',
            'is_semua' => '1',
            'tanggal_mulai' => '2037-01-01',
            'tanggal_selesai' => '2037-01-15',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/seksi/jadwal/' . $jadwalLain->jadwal_id);
        $this->controller->update($request, $jadwalLain->jadwal_id);
    }

    /**
     * 11. destroy() - Berhasil menghapus jadwal yang belum mulai dan belum ada laporan
     */
    public function test_destroy_berhasil_menghapus_jadwal_belum_mulai()
    {
        $this->actingAs($this->userSeksi);

        $jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Akan Dihapus',
            'is_semua' => true,
            'tanggal_mulai' => now()->addDays(10)->toDateString(), // Belum mulai
            'tanggal_selesai' => now()->addDays(20)->toDateString(),
        ]);

        $this->createRequest([], 'DELETE', '/seksi/jadwal/' . $jadwal->jadwal_id);
        $response = $this->controller->destroy($jadwal->jadwal_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Jadwal pelaporan berhasil dihapus.', session('success'));

        $this->assertDatabaseMissing('jadwal_pelaporan', [
            'jadwal_id' => $jadwal->jadwal_id,
        ]);
    }

    /**
     * 12. destroy() - Gagal menghapus jika jadwal sudah aktif atau tanggal mulainya sudah lewat
     */
    public function test_destroy_gagal_jika_jadwal_sudah_aktif_atau_berakhir()
    {
        $this->actingAs($this->userSeksi);

        $jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Sudah Aktif',
            'is_semua' => true,
            'tanggal_mulai' => now()->subDays(5)->toDateString(), // Sudah lewat
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
        ]);

        $this->createRequest([], 'DELETE', '/seksi/jadwal/' . $jadwal->jadwal_id);
        $response = $this->controller->destroy($jadwal->jadwal_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('sudah aktif atau berakhir tidak dapat dihapus', session('errors')->first('error'));

        $this->assertDatabaseHas('jadwal_pelaporan', [
            'jadwal_id' => $jadwal->jadwal_id,
        ]);
    }

    /**
     * 13. destroy() - Gagal menghapus jika jadwal sudah memiliki laporan terkait
     */
    public function test_destroy_gagal_jika_jadwal_sudah_memiliki_laporan()
    {
        $this->actingAs($this->userSeksi);

        $jadwal = JadwalPelaporan::create([
            'user_id_seksi' => $this->userSeksi->user_id,
            'subjek' => 'Jadwal Berisi Laporan',
            'is_semua' => true,
            'tanggal_mulai' => now()->addDays(2)->toDateString(),
            'tanggal_selesai' => now()->addDays(12)->toDateString(),
        ]);

        Laporan::create([
            'jadwal_id' => $jadwal->jadwal_id,
            'kelompok_id' => $this->kelompok->kelompok_id,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'jumlah_produksi' => 20,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi' => 'pending',
        ]);

        $this->createRequest([], 'DELETE', '/seksi/jadwal/' . $jadwal->jadwal_id);
        $response = $this->controller->destroy($jadwal->jadwal_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('sudah memiliki laporan terkait', session('errors')->first('error'));
    }
}
