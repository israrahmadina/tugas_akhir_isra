<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Kphl\TargetKphlController;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\KelompokUsahaSubProduk;
use App\Models\Produk;
use App\Models\Role;
use App\Models\SubProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TargetKphlControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected TargetKphlController $controller;
    protected KategoriProduk $kategori;
    protected Role $roleKelompok;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new TargetKphlController();

        $this->kategori = KategoriProduk::firstOrCreate(
            ['nama_kategori' => 'Kategori Target Test'],
            ['kategori_id' => 'KAT' . str_pad(rand(900, 999), 3, '0', STR_PAD_LEFT)]
        );

        $this->roleKelompok = Role::firstOrCreate(
            ['role_name' => 'Kelompok'],
            ['role_id' => 'RKL' . rand(10, 99)]
        );
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/kphl/target'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /** Helper: buat produk dengan indikator_pelaporan = 'target' beserta sub_produk */
    protected function createProdukTarget(?string $nama = null): Produk
    {
        $nama = $nama ?? 'Produk Target ' . uniqid();
        $produk = Produk::create([
            'nama_produk' => $nama,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'jenis_pelaporan' => null,
            'indikator_pelaporan' => 'target',
        ]);

        $produk->subProduks()->create([
            'nama_sub_produk' => null,
            'satuan' => 'kg',
        ]);

        return $produk;
    }

    /** Helper: buat produk TANPA indikator target (misal stup) */
    protected function createProdukNonTarget(?string $nama = null): Produk
    {
        $nama = $nama ?? 'Produk Non Target ' . uniqid();
        $produk = Produk::create([
            'nama_produk' => $nama,
            'kategori_id' => $this->kategori->kategori_id,
            'tipe_produk' => 'satuan_tunggal',
            'jenis_pelaporan' => null,
            'indikator_pelaporan' => 'stup',
        ]);

        $produk->subProduks()->create([
            'nama_sub_produk' => null,
            'satuan' => 'kg',
        ]);

        return $produk;
    }

    /** Helper: buat kelompok usaha lengkap (user + kelompok) */
    protected function createKelompokUsaha(): KelompokUsaha
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Kelompok ' . $uniqueSuffix,
            'email' => 'klp_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        return KelompokUsaha::create([
            'user_id' => $user->user_id,
            'nama_usaha' => 'Usaha ' . $uniqueSuffix,
            'alamat_lengkap' => 'Alamat Test',
        ]);
    }

    /** Helper: attach sub_produk ke kelompok usaha, return pivot */
    protected function attachSubProdukKeKelompok(KelompokUsaha $kelompok, SubProduk $subProduk, float $target = 0): KelompokUsahaSubProduk
    {
        $kelompok->subProduks()->attach($subProduk->sub_produk_id);

        return KelompokUsahaSubProduk::where('kelompok_id', $kelompok->kelompok_id)
            ->where('sub_produk_id', $subProduk->sub_produk_id)
            ->firstOrFail();
    }

    // =====================================================================
    // INDEX
    // =====================================================================

    /**
     * 1. index() - Mengembalikan view kphl.target beserta data targetData
     */
    public function test_index_mengembalikan_view_dengan_target_data()
    {
        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('kphl.target', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('targetData', $data);
    }

    /**
     * 2. index() - Hanya menampilkan produk dengan indikator_pelaporan = 'target'
     */
    public function test_index_hanya_menampilkan_produk_dengan_indikator_target()
    {
        $produkTarget = $this->createProdukTarget('Kayu Target');
        $produkNon = $this->createProdukNonTarget('Madu Non Target');

        // Buat kelompok dan attach ke produk target
        $kelompok = $this->createKelompokUsaha();
        $subProduk = $produkTarget->subProduks()->first();
        $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        $response = $this->controller->index();
        $data = $response->getData();

        // Pastikan targetData mengandung produk target
        $produkIds = collect($data['targetData'])->pluck('produk_id')->toArray();
        $this->assertContains($produkTarget->produk_id, $produkIds);
        $this->assertNotContains($produkNon->produk_id, $produkIds);
    }

    /**
     * 3. index() - targetData berisi kelompok usaha yang terhubung dengan sub produk
     */
    public function test_index_target_data_berisi_data_kelompok_usaha()
    {
        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $pivot = $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        $response = $this->controller->index();
        $data = $response->getData();

        $found = collect($data['targetData'])->firstWhere('produk_id', $produk->produk_id);
        $this->assertNotNull($found);
        $this->assertNotEmpty($found['kelompoks']);

        $row = $found['kelompoks'][0];
        $this->assertEquals($kelompok->kelompok_id, $row['kelompok_id']);
        $this->assertEquals($kelompok->nama_usaha, $row['nama_usaha']);
        $this->assertEquals($pivot->kelompok_sub_id, $row['kelompok_sub_id']);
    }

    /**
     * 4. index() - Produk target tanpa kelompok usaha tidak muncul di targetData
     */
    public function test_index_produk_tanpa_kelompok_tidak_muncul()
    {
        $produk = $this->createProdukTarget('Produk Orphan');

        $response = $this->controller->index();
        $data = $response->getData();

        $produkIds = collect($data['targetData'])->pluck('produk_id')->toArray();
        $this->assertNotContains($produk->produk_id, $produkIds);
    }

    /**
     * 5. index() - targetData menampilkan nama kategori produk
     */
    public function test_index_target_data_menampilkan_kategori()
    {
        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        $response = $this->controller->index();
        $data = $response->getData();

        $found = collect($data['targetData'])->firstWhere('produk_id', $produk->produk_id);
        $this->assertNotNull($found);
        $this->assertEquals($this->kategori->nama_kategori, $found['kategori']);
    }

    /**
     * 6. index() - targetData menampilkan satuan dari sub produk
     */
    public function test_index_target_data_menampilkan_satuan()
    {
        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        $response = $this->controller->index();
        $data = $response->getData();

        $found = collect($data['targetData'])->firstWhere('produk_id', $produk->produk_id);
        $this->assertEquals('kg', $found['kelompoks'][0]['satuan']);
    }

    // =====================================================================
    // UPDATE
    // =====================================================================

    /**
     * 7. update() - Berhasil menetapkan target produksi jika belum ada target
     */
    public function test_update_berhasil_menetapkan_target()
    {
        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $pivot = $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        // Pastikan target awal 0/null
        $this->assertTrue(empty($pivot->target_sub_produk) || $pivot->target_sub_produk == 0);

        $request = $this->createRequest(
            ['target' => 100.5],
            'PUT',
            '/kphl/target/' . $pivot->kelompok_sub_id
        );
        $response = $this->controller->update($request, $pivot->kelompok_sub_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Target produksi berhasil ditetapkan.', session('success'));

        $pivot->refresh();
        $this->assertEquals(100.5, $pivot->target_sub_produk);
    }

    /**
     * 8. update() - Gagal mengubah target yang sudah ditetapkan (target > 0)
     */
    public function test_update_gagal_jika_target_sudah_ditetapkan()
    {
        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $pivot = $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        // Set target awal > 0
        $pivot->update(['target_sub_produk' => 50]);
        $pivot->refresh();
        $this->assertEquals(50, $pivot->target_sub_produk);

        $request = $this->createRequest(
            ['target' => 200],
            'PUT',
            '/kphl/target/' . $pivot->kelompok_sub_id
        );
        $response = $this->controller->update($request, $pivot->kelompok_sub_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        // Harus mendapat pesan error, bukan success
        $this->assertEquals(
            'Target produksi yang telah ditetapkan bersifat acuan tahunan dan tidak dapat diubah kembali.',
            session('error')
        );

        // Target tidak berubah
        $pivot->refresh();
        $this->assertEquals(50, $pivot->target_sub_produk);
    }

    /**
     * 9. update() - Gagal validasi jika target kosong
     */
    public function test_update_gagal_validasi_jika_target_kosong()
    {
        $this->expectException(ValidationException::class);

        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $pivot = $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        $request = $this->createRequest(
            ['target' => ''],
            'PUT',
            '/kphl/target/' . $pivot->kelompok_sub_id
        );

        $this->controller->update($request, $pivot->kelompok_sub_id);
    }

    /**
     * 10. update() - Gagal validasi jika target bukan angka
     */
    public function test_update_gagal_validasi_jika_target_bukan_angka()
    {
        $this->expectException(ValidationException::class);

        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $pivot = $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        $request = $this->createRequest(
            ['target' => 'bukan-angka'],
            'PUT',
            '/kphl/target/' . $pivot->kelompok_sub_id
        );

        $this->controller->update($request, $pivot->kelompok_sub_id);
    }

    /**
     * 11. update() - Gagal validasi jika target kurang dari 0.01
     */
    public function test_update_gagal_validasi_jika_target_kurang_dari_minimum()
    {
        $this->expectException(ValidationException::class);

        $produk = $this->createProdukTarget();
        $subProduk = $produk->subProduks()->first();
        $kelompok = $this->createKelompokUsaha();
        $pivot = $this->attachSubProdukKeKelompok($kelompok, $subProduk);

        $request = $this->createRequest(
            ['target' => 0],
            'PUT',
            '/kphl/target/' . $pivot->kelompok_sub_id
        );

        $this->controller->update($request, $pivot->kelompok_sub_id);
    }

    /**
     * 12. update() - Gagal jika pivot ID tidak ditemukan (findOrFail)
     */
    public function test_update_gagal_jika_id_tidak_ditemukan()
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $request = $this->createRequest(
            ['target' => 100],
            'PUT',
            '/kphl/target/ID_TIDAK_ADA'
        );

        $this->controller->update($request, 'ID_TIDAK_ADA');
    }
}
