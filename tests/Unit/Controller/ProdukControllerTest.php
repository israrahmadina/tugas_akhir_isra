<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Admin\ProdukController;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\Produk;
use App\Models\SubProduk;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProdukControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected ProdukController $controller;
    protected KategoriProduk $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new ProdukController();

        // Siapkan kategori produk untuk foreign key
        $this->kategori = KategoriProduk::firstOrCreate(
            ['nama_kategori' => 'Kategori Test'],
            ['kategori_id' => 'KAT' . str_pad(rand(900, 999), 3, '0', STR_PAD_LEFT)]
        );
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/admin/produk'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /** Helper untuk membuat produk satuan_tunggal beserta sub_produk */
    protected function createProdukSatuanTunggal(?string $nama = null): Produk
    {
        $nama = $nama ?? 'Produk Tunggal ' . uniqid();
        $produk = Produk::create([
            'nama_produk' => $nama,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'jenis_pelaporan' => null,
            'indikator_pelaporan' => null,
        ]);

        $produk->subProduks()->create([
            'nama_sub_produk' => null,
            'satuan' => 'kg',
        ]);

        return $produk;
    }

    /** Helper untuk membuat produk punya_sub_produk beserta sub_produk */
    protected function createProdukDenganSubProduk(?string $nama = null): Produk
    {
        $nama = $nama ?? 'Produk Sub ' . uniqid();
        $produk = Produk::create([
            'nama_produk' => $nama,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'punya_sub_produk',
            'jenis_pelaporan' => 'per_sub_produk',
            'indikator_pelaporan' => null,
        ]);

        $produk->subProduks()->create([
            'nama_sub_produk' => 'Sub A',
            'satuan' => 'kg',
        ]);

        $produk->subProduks()->create([
            'nama_sub_produk' => 'Sub B',
            'satuan' => 'ton',
        ]);

        return $produk;
    }

    // =====================================================================
    // INDEX
    // =====================================================================

    /**
     * 1. index() - Mengembalikan view admin.index_produk beserta data produk dan kategori
     */
    public function test_index_mengembalikan_view_dengan_data_produk_dan_kategori()
    {
        $this->createProdukSatuanTunggal();

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_produk', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('produk', $data);
        $this->assertArrayHasKey('kategori', $data);
        $this->assertGreaterThanOrEqual(1, $data['produk']->count());
        $this->assertGreaterThanOrEqual(1, $data['kategori']->count());
    }

    /**
     * 2. index() - Produk di-load dengan relasi subProduks dan kategoriProduk
     */
    public function test_index_memuat_relasi_sub_produk_dan_kategori()
    {
        $produk = $this->createProdukDenganSubProduk();

        $response = $this->controller->index();
        $data = $response->getData();

        $found = $data['produk']->firstWhere('produk_id', $produk->produk_id);
        $this->assertNotNull($found);
        $this->assertTrue($found->relationLoaded('subProduks'));
        $this->assertTrue($found->relationLoaded('kategoriProduk'));
        $this->assertGreaterThanOrEqual(2, $found->subProduks->count());
    }

    // =====================================================================
    // STORE - SATUAN TUNGGAL
    // =====================================================================

    /**
     * 3. store() - Berhasil menambahkan produk tipe satuan_tunggal
     */
    public function test_store_berhasil_menambahkan_produk_satuan_tunggal()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'nama_produk' => 'Kayu Manis ' . $uniqueSuffix,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'kg',
            'indikator_pelaporan' => 'target',
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Produk berhasil ditambahkan.', session('success'));

        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Kayu Manis ' . $uniqueSuffix,
            'tipe_produk' => 'satuan_tunggal',
            'jenis_pelaporan' => null,
        ]);

        // Pastikan sub_produk terbuat untuk satuan_tunggal
        $produk = Produk::where('nama_produk', 'Kayu Manis ' . $uniqueSuffix)->first();
        $this->assertNotNull($produk);
        $this->assertEquals(1, $produk->subProduks()->count());
        $this->assertEquals('kg', $produk->subProduks()->first()->satuan);
        $this->assertNull($produk->subProduks()->first()->nama_sub_produk);
    }

    // =====================================================================
    // STORE - PUNYA SUB PRODUK
    // =====================================================================

    /**
     * 4. store() - Berhasil menambahkan produk tipe punya_sub_produk dengan sub produk
     */
    public function test_store_berhasil_menambahkan_produk_dengan_sub_produk()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'nama_produk' => 'Hasil Hutan ' . $uniqueSuffix,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'punya_sub_produk',
            'jenis_pelaporan' => 'per_sub_produk',
            'indikator_pelaporan' => 'stup',
            'sub_produks' => [
                ['nama' => 'Madu', 'satuan' => 'liter'],
                ['nama' => 'Lebah', 'satuan' => 'kg'],
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Produk berhasil ditambahkan.', session('success'));

        $produk = Produk::where('nama_produk', 'Hasil Hutan ' . $uniqueSuffix)->first();
        $this->assertNotNull($produk);
        $this->assertEquals('punya_sub_produk', $produk->tipe_produk);
        $this->assertEquals('per_sub_produk', $produk->jenis_pelaporan);
        $this->assertEquals(2, $produk->subProduks()->count());
    }

    // =====================================================================
    // STORE - VALIDASI
    // =====================================================================

    /**
     * 5. store() - Gagal validasi jika nama_produk kosong
     */
    public function test_store_gagal_validasi_jika_nama_produk_kosong()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama_produk' => '',
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'kg',
        ]);

        $this->controller->store($request);
    }

    /**
     * 6. store() - Gagal validasi jika tipe_produk tidak valid
     */
    public function test_store_gagal_validasi_jika_tipe_produk_invalid()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama_produk' => 'Produk Invalid ' . uniqid(),
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'tipe_asal',
            'satuan' => 'kg',
        ]);

        $this->controller->store($request);
    }

    /**
     * 7. store() - Gagal validasi jika punya_sub_produk tapi sub_produks kosong
     */
    public function test_store_gagal_validasi_jika_sub_produks_kosong_untuk_tipe_sub_produk()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama_produk' => 'Produk NoSub ' . uniqid(),
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'punya_sub_produk',
            'jenis_pelaporan' => 'per_sub_produk',
            'sub_produks' => [],
        ]);

        $this->controller->store($request);
    }

    /**
     * 8. store() - Gagal validasi jika nama produk duplikat (normalisasi)
     */
    public function test_store_gagal_validasi_jika_nama_produk_duplikat_normalisasi()
    {
        $this->expectException(ValidationException::class);

        // Buat produk pertama
        $this->createProdukSatuanTunggal('Kayu Jati');

        // Coba buat produk dengan nama mirip (berbeda spasi/dash)
        $request = $this->createRequest([
            'nama_produk' => 'kayu-jati',
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'kg',
        ]);

        $this->controller->store($request);
    }

    /**
     * 9. store() - Gagal validasi jika satuan tidak valid untuk satuan_tunggal
     */
    public function test_store_gagal_validasi_jika_satuan_invalid()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama_produk' => 'Produk SatuanInvalid ' . uniqid(),
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'kwintal', // Tidak valid
        ]);

        $this->controller->store($request);
    }

    /**
     * 10. store() - Gagal validasi jika kategori_id tidak ada di database
     */
    public function test_store_gagal_validasi_jika_kategori_id_invalid()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama_produk' => 'Produk KatInvalid ' . uniqid(),
            'kategori_id' => 'KAT_TIDAK_ADA',
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'kg',
        ]);

        $this->controller->store($request);
    }

    // =====================================================================
    // UPDATE
    // =====================================================================

    /**
     * 11. update() - Berhasil memperbarui produk satuan_tunggal
     */
    public function test_update_berhasil_memperbarui_produk_satuan_tunggal()
    {
        $produk = $this->createProdukSatuanTunggal();
        $uniqueSuffix = uniqid();

        $requestData = [
            'nama_produk' => 'Produk Updated ' . $uniqueSuffix,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'ton',
            'indikator_pelaporan' => 'pengunjung',
        ];

        $request = $this->createRequest($requestData, 'PUT', '/admin/produk/' . $produk->produk_id);
        $response = $this->controller->update($request, $produk->produk_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Produk berhasil diperbarui.', session('success'));

        $produk->refresh();
        $this->assertEquals('Produk Updated ' . $uniqueSuffix, $produk->nama_produk);
        $this->assertEquals('satuan_tunggal', $produk->tipe_produk);

        // Sub produk harus di-recreate dengan satuan baru
        $this->assertEquals(1, $produk->subProduks()->count());
        $this->assertEquals('ton', $produk->subProduks()->first()->satuan);
    }

    /**
     * 12. update() - Berhasil mengubah dari satuan_tunggal ke punya_sub_produk
     */
    public function test_update_berhasil_mengubah_tipe_ke_punya_sub_produk()
    {
        $produk = $this->createProdukSatuanTunggal();
        $uniqueSuffix = uniqid();

        $requestData = [
            'nama_produk' => 'Produk Upgrade ' . $uniqueSuffix,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'punya_sub_produk',
            'jenis_pelaporan' => 'semua_sub_produk',
            'sub_produks' => [
                ['nama' => 'Variasi A', 'satuan' => 'liter'],
                ['nama' => 'Variasi B', 'satuan' => 'm3'],
            ],
        ];

        $request = $this->createRequest($requestData, 'PUT', '/admin/produk/' . $produk->produk_id);
        $response = $this->controller->update($request, $produk->produk_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $produk->refresh();
        $this->assertEquals('punya_sub_produk', $produk->tipe_produk);
        $this->assertEquals('semua_sub_produk', $produk->jenis_pelaporan);
        $this->assertEquals(2, $produk->subProduks()->count());
    }

    /**
     * 13. update() - Sub produk lama dihapus dan dibuat ulang saat update
     */
    public function test_update_menghapus_sub_produk_lama_dan_membuat_baru()
    {
        $produk = $this->createProdukDenganSubProduk();
        $oldCount = $produk->subProduks()->count();
        $this->assertEquals(2, $oldCount);

        $requestData = [
            'nama_produk' => $produk->nama_produk,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'punya_sub_produk',
            'jenis_pelaporan' => 'per_sub_produk',
            'sub_produks' => [
                ['nama' => 'Sub Baru X', 'satuan' => 'orang'],
            ],
        ];

        $request = $this->createRequest($requestData, 'PUT', '/admin/produk/' . $produk->produk_id);
        $this->controller->update($request, $produk->produk_id);

        $produk->refresh();
        // Jumlah sub produk berubah dari 2 menjadi 1
        $this->assertEquals(1, $produk->subProduks()->count());
        // Sub produk baru sesuai request
        $newSub = $produk->subProduks()->first();
        $this->assertEquals('Sub Baru X', $newSub->nama_sub_produk);
        $this->assertEquals('orang', $newSub->satuan);
        // Nama sub produk lama tidak ada lagi di produk ini
        $this->assertFalse($produk->subProduks()->where('nama_sub_produk', 'Sub A')->exists());
        $this->assertFalse($produk->subProduks()->where('nama_sub_produk', 'Sub B')->exists());
    }

    /**
     * 14. update() - Gagal validasi jika nama duplikat (normalisasi) dengan produk lain
     */
    public function test_update_gagal_validasi_jika_nama_duplikat_dengan_produk_lain()
    {
        $this->expectException(ValidationException::class);

        $produkA = $this->createProdukSatuanTunggal('Gaharu Asli');
        $produkB = $this->createProdukSatuanTunggal('Produk Lain');

        // Coba update produkB dengan nama mirip produkA
        $request = $this->createRequest([
            'nama_produk' => 'gaharu_asli',
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'kg',
        ], 'PUT', '/admin/produk/' . $produkB->produk_id);

        $this->controller->update($request, $produkB->produk_id);
    }

    /**
     * 15. update() - Berhasil update nama sendiri (tidak dianggap duplikat)
     */
    public function test_update_berhasil_jika_nama_sama_dengan_milik_sendiri()
    {
        $produk = $this->createProdukSatuanTunggal('Produk Tetap');

        $request = $this->createRequest([
            'nama_produk' => 'Produk Tetap',
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'satuan' => 'ton',
        ], 'PUT', '/admin/produk/' . $produk->produk_id);

        $response = $this->controller->update($request, $produk->produk_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Produk berhasil diperbarui.', session('success'));
    }

    // =====================================================================
    // DESTROY
    // =====================================================================

    /**
     * 16. destroy() - Berhasil menghapus produk yang tidak digunakan
     */
    public function test_destroy_berhasil_menghapus_produk()
    {
        $produk = $this->createProdukSatuanTunggal();
        $produkId = $produk->produk_id;

        $this->createRequest([], 'DELETE', '/admin/produk/' . $produkId);
        $response = $this->controller->destroy($produkId);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Produk berhasil dihapus.', session('success'));

        $this->assertDatabaseMissing('produk', ['produk_id' => $produkId]);
    }

    /**
     * 17. destroy() - Gagal menghapus produk yang digunakan oleh kelompok usaha
     */
    public function test_destroy_gagal_jika_produk_digunakan_kelompok_usaha()
    {
        $produk = $this->createProdukSatuanTunggal();
        $subProduk = $produk->subProduks()->first();

        // Buat role & user untuk kelompok usaha (role_id max 10 chars)
        $role = Role::firstOrCreate(
            ['role_name' => 'Kelompok'],
            ['role_id' => 'RKL' . rand(10, 99)]
        );

        $user = User::create([
            'nama' => 'User KLP ' . uniqid(),
            'email' => 'klp_' . uniqid() . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $role->role_id,
        ]);

        // Buat kelompok usaha dan attach sub_produk
        $kelompok = KelompokUsaha::create([
            'user_id' => $user->user_id,
            'nama_usaha' => 'Kelompok Test ' . uniqid(),
            'alamat_lengkap' => 'Alamat Test',
        ]);

        $kelompok->subProduks()->attach($subProduk->sub_produk_id, [
            'kelompok_sub_id' => 'KS' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
        ]);

        $this->createRequest([], 'DELETE', '/admin/produk/' . $produk->produk_id);
        $response = $this->controller->destroy($produk->produk_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        // Produk masih harus ada
        $this->assertDatabaseHas('produk', ['produk_id' => $produk->produk_id]);
    }

    /**
     * 18. destroy() - Menghapus produk juga cascade hapus sub_produk
     */
    public function test_destroy_cascade_menghapus_sub_produk()
    {
        $produk = $this->createProdukDenganSubProduk();
        $produkId = $produk->produk_id;
        $subProdukIds = $produk->subProduks->pluck('sub_produk_id')->toArray();

        $this->createRequest([], 'DELETE', '/admin/produk/' . $produkId);
        $this->controller->destroy($produkId);

        $this->assertDatabaseMissing('produk', ['produk_id' => $produkId]);
        foreach ($subProdukIds as $spId) {
            $this->assertDatabaseMissing('sub_produk', ['sub_produk_id' => $spId]);
        }
    }
}
