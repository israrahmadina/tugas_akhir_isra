<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Admin\KategoriProdukController;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Mockery;


class KategoriProdukControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/admin/kategori'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Memastikan method index mengembalikan View admin.index_kategori_produk beserta data kategori
     */
    public function test_index_mengembalikan_view_dengan_data_kategori()
    {
        // Arrange (Persiapan mock model dan query builder di memori)
        $mockModel = Mockery::mock(KategoriProduk::class);
        $mockBuilder = Mockery::mock(\Illuminate\Database\Eloquent\Builder::class);

        $mockModel->shouldReceive('withCount')
            ->once()
            ->with('produks')
            ->andReturn($mockBuilder);

        $mockBuilder->shouldReceive('orderBy')
            ->once()
            ->with('kategori_id', 'desc')
            ->andReturn($mockBuilder);

        $mockBuilder->shouldReceive('get')
            ->once()
            ->andReturn(collect([
                (object)['kategori_id' => 1, 'nama_kategori' => 'Madu', 'produks_count' => 5],
            ]));

        $controller = new KategoriProdukController($mockModel);

        // Act (Eksekusi fungsi controller)
        $response = $controller->index();

        // Assert (Verifikasi hasil tanpa database)
        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_kategori_produk', $response->name());
        $this->assertArrayHasKey('kategori', $response->getData());
    }

    /**
     * 2. store() - Berhasil menyimpan kategori baru jika input valid
     */
    public function test_store_berhasil_menambahkan_kategori_baru()
    {
        // Arrange
        $mockModel = Mockery::mock(KategoriProduk::class);
        $mockBuilder = Mockery::mock(\Illuminate\Database\Eloquent\Builder::class);

        // Mock pengecekan duplikasi query
        $mockModel->shouldReceive('whereRaw')
            ->once()
            ->andReturn($mockBuilder);
        $mockBuilder->shouldReceive('exists')
            ->once()
            ->andReturn(false);

        // Mock pembuatan record baru
        $mockModel->shouldReceive('create')
            ->once()
            ->with(['nama_kategori' => 'Madu Hutan'])
            ->andReturn(new KategoriProduk());

        $controller = new KategoriProdukController($mockModel);
        $request = $this->createRequest(['nama_kategori' => 'Madu Hutan']);

        // Act
        $response = $controller->store($request);

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Kategori produk berhasil ditambahkan.', session('success'));
    }

    /**
     * 3. store() - Gagal validasi jika nama_kategori kosong
     */
    public function test_store_gagal_validasi_jika_nama_kategori_kosong()
    {
        $this->expectException(ValidationException::class);

        $mockModel = Mockery::mock(KategoriProduk::class);
        $controller = new KategoriProdukController($mockModel);

        $request = $this->createRequest(['nama_kategori' => '']);
        $controller->store($request);
    }

    /**
     * 4. store() - Gagal validasi jika nama_kategori duplikat
     */
    public function test_store_gagal_validasi_jika_nama_kategori_duplikat()
    {
        $this->expectException(ValidationException::class);

        $mockModel = Mockery::mock(KategoriProduk::class);
        $mockBuilder = Mockery::mock(\Illuminate\Database\Eloquent\Builder::class);

        // Simulasikan database mengembalikan true (sudah ada)
        $mockModel->shouldReceive('whereRaw')
            ->once()
            ->andReturn($mockBuilder);
        $mockBuilder->shouldReceive('exists')
            ->once()
            ->andReturn(true);

        $controller = new KategoriProdukController($mockModel);
        $request = $this->createRequest(['nama_kategori' => 'Madu Hutan']);

        $controller->store($request);
    }

    /**
     * 5. update() - Berhasil memperbarui nama kategori jika data valid
     */
    public function test_update_berhasil_mengubah_nama_kategori()
    {
        // Arrange
        $mockModel = Mockery::mock(KategoriProduk::class);
        $mockKategoriInstance = Mockery::mock(KategoriProduk::class);
        $mockBuilder = Mockery::mock(\Illuminate\Database\Eloquent\Builder::class);

        // Mock findOrFail
        $mockModel->shouldReceive('findOrFail')
            ->once()
            ->with(1)
            ->andReturn($mockKategoriInstance);

        // Mock custom validation uniqueness check
        $mockModel->shouldReceive('whereRaw')
            ->once()
            ->andReturn($mockBuilder);
        $mockBuilder->shouldReceive('where')
            ->once()
            ->with('kategori_id', '!=', 1)
            ->andReturn($mockBuilder);
        $mockBuilder->shouldReceive('exists')
            ->once()
            ->andReturn(false);

        // Mock method update pada instance
        $mockKategoriInstance->shouldReceive('update')
            ->once()
            ->with(['nama_kategori' => 'Madu Hutan Super'])
            ->andReturn(true);

        $controller = new KategoriProdukController($mockModel);
        $request = $this->createRequest(['nama_kategori' => 'Madu Hutan Super'], 'PUT', '/admin/kategori/1');

        // Act
        $response = $controller->update($request, 1);

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Kategori produk berhasil diperbarui.', session('success'));
    }

    /**
     * 6. destroy() - Berhasil menghapus kategori jika tidak memiliki produk terkait
     */
    public function test_destroy_berhasil_menghapus_kategori_tanpa_produk()
    {
        // Arrange
        $mockModel = Mockery::mock(KategoriProduk::class);
        $mockKategoriInstance = Mockery::mock(KategoriProduk::class);
        $mockRelation = Mockery::mock();

        $mockModel->shouldReceive('findOrFail')
            ->once()
            ->with(1)
            ->andReturn($mockKategoriInstance);

        // Simulasikan produk terkait berjumlah 0
        $mockRelation->shouldReceive('count')
            ->once()
            ->andReturn(0);

        $mockKategoriInstance->shouldReceive('produks')
            ->once()
            ->andReturn($mockRelation);

        $mockKategoriInstance->shouldReceive('delete')
            ->once()
            ->andReturn(true);

        $controller = new KategoriProdukController($mockModel);
        $this->createRequest([], 'DELETE', '/admin/kategori/1');

        // Act
        $response = $controller->destroy(1);

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Kategori produk berhasil dihapus.', session('success'));
    }

    /**
     * 7. destroy() - Gagal menghapus kategori jika masih digunakan oleh produk
     */
    public function test_destroy_gagal_jika_kategori_masih_memiliki_produk()
    {
        // Arrange
        $mockModel = Mockery::mock(KategoriProduk::class);
        $mockKategoriInstance = Mockery::mock(KategoriProduk::class);
        $mockRelation = Mockery::mock();

        $mockModel->shouldReceive('findOrFail')
            ->once()
            ->with(1)
            ->andReturn($mockKategoriInstance);

        // Simulasikan kategori masih memiliki 3 produk (dipanggil 2x: untuk pengecekan if dan pesan error)
        $mockRelation->shouldReceive('count')
            ->twice()
            ->andReturn(3);

        $mockKategoriInstance->shouldReceive('produks')
            ->twice()
            ->andReturn($mockRelation);

        // Pastikan delete() TIDAK dipanggil sama sekali
        $mockKategoriInstance->shouldNotReceive('delete');

        $controller = new KategoriProdukController($mockModel);
        $this->createRequest([], 'DELETE', '/admin/kategori/1');

        // Act
        $response = $controller->destroy(1);

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
    }
}