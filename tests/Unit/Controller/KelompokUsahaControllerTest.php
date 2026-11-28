<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Admin\KelompokUsahaController;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\Lembaga;
use App\Models\Penyuluh;
use App\Models\Produk;
use App\Models\SubProduk;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KelompokUsahaControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected KelompokUsahaController $controller;
    protected Role $roleKelompok;
    protected Role $rolePenyuluh;
    protected Penyuluh $penyuluh;
    protected Lembaga $lembaga;
    protected SubProduk $subProduk;
    protected Produk $produk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new KelompokUsahaController();

        // 1. Role
        $this->roleKelompok = Role::firstOrCreate(
            ['role_name' => 'Kelompok Usaha'],
            ['role_id' => 3]
        );

        $this->rolePenyuluh = Role::firstOrCreate(
            ['role_name' => 'Penyuluh'],
            ['role_id' => 2]
        );

        // 2. Penyuluh
        $userPenyuluh = User::firstOrCreate(
            ['email' => 'penyuluh_test@example.com'],
            [
                'nama' => 'Penyuluh Testing',
                'password' => Hash::make('password'),
                'role_id' => $this->rolePenyuluh->role_id,
            ]
        );

        $this->penyuluh = Penyuluh::firstOrCreate(
            ['kode_penyuluh' => 'PNY01'],
            [
                'nip_penyuluh' => '198501012010011001',
                'user_id' => $userPenyuluh->user_id,
                'jabatan' => 'Ahli Pertama',
            ]
        );

        // 3. Lembaga
        $userLembaga = User::firstOrCreate(
            ['email' => 'lembaga_test@example.com'],
            [
                'nama' => 'User Lembaga Test',
                'password' => Hash::make('password'),
                'role_id' => $this->rolePenyuluh->role_id,
            ]
        );

        $this->lembaga = Lembaga::firstOrCreate(
            ['kode_lembaga' => 'LBG01'],
            [
                'nama_lembaga' => 'Lembaga Uji Coba',
                'user_id' => $userLembaga->user_id,
                'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
                'SK_penetapan' => 'SK-TEST-001',
            ]
        );

        // 4. Produk & Sub Produk
        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Madu Hutan']);

        $this->produk = Produk::firstOrCreate(
            ['nama_produk' => 'Madu Hutan Test'],
            [
                'kategori_id' => $kategori->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
            ]
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Madu Test 250ml'],
            [
                'produk_id' => $this->produk->produk_id,
                'satuan' => 'liter',
            ]
        );
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/admin/kelompok', array $files = []): Request
    {
        $request = Request::create($uri, $method, $data, [], $files);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view admin.index_kelompok beserta seluruh data yang diperlukan
     */
    public function test_index_mengembalikan_view_dengan_data_yang_lengkap()
    {
        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_kelompok', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('users', $data);
        $this->assertArrayHasKey('penyuluhs', $data);
        $this->assertArrayHasKey('subProduks', $data);
        $this->assertArrayHasKey('lembagas', $data);
        $this->assertArrayHasKey('produks', $data);
        $this->assertArrayHasKey('filterSubProduks', $data);
        $this->assertArrayHasKey('filterLembagas', $data);
        $this->assertArrayHasKey('filterPenyuluhs', $data);
        $this->assertArrayHasKey('filterProduks', $data);
    }

    /**
     * 2. create() - Mengembalikan view admin.create_kelompok beserta data pendukung
     */
    public function test_create_mengembalikan_view_create_kelompok()
    {
        $response = $this->controller->create();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.create_kelompok', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('penyuluhs', $data);
        $this->assertArrayHasKey('subProduks', $data);
        $this->assertArrayHasKey('lembagas', $data);
        $this->assertArrayHasKey('produks', $data);
    }

    /**
     * 3. store() - Berhasil menyimpan kelompok usaha tipe KTH (Kelompok Tani Hutan)
     */
    public function test_store_berhasil_menambahkan_kelompok_tipe_kth()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh' => $this->penyuluh->kode_penyuluh,
            'kelompok' => [
                0 => [
                    'nama' => 'Ketua Kelompok ' . $uniqueSuffix,
                    'email' => 'kth_' . $uniqueSuffix . '@example.com',
                    'password' => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha' => 'KTH Berkah Jaya ' . $uniqueSuffix,
                    'tahun_berdiri' => '2022-01-01',
                    'legalitas_perizinan' => 'SK-KTH-' . $uniqueSuffix,
                    'deskripsi' => 'Deskripsi KTH uji coba',
                    'contact_person' => '081234567890',
                    'alamat_detail' => 'Jl. Hutan Lindung No. 12',
                    'provinsi' => '13',
                    'provinsi_nama' => 'Sumatera Barat',
                    'kabupaten' => '1301',
                    'kabupaten_nama' => 'Pesisir Selatan',
                    'kecamatan' => '130101',
                    'kecamatan_nama' => 'Pancung Soal',
                    'desa' => '1301012001',
                    'desa_nama' => 'Inderapura',
                    'products' => [
                        0 => [
                            'sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id,
                        ],
                    ],
                ],
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(route('kelompok.index'), $response->getTargetUrl());
        $this->assertEquals('Data Kelompok Usaha berhasil didaftarkan!', session('success'));

        // Pastikan User dan KelompokUsaha tersimpan di database
        $this->assertDatabaseHas('user', [
            'email' => 'kth_' . $uniqueSuffix . '@example.com',
            'role_id' => $this->roleKelompok->role_id,
        ]);

        $this->assertDatabaseHas('kelompok_usaha', [
            'nama_usaha' => 'KTH Berkah Jaya ' . $uniqueSuffix,
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
        ]);
    }

    /**
     * 4. store() - Berhasil menyimpan kelompok usaha tipe KPS (Kelompok Perhutanan Sosial) beserta lembaga dan skema
     */
    public function test_store_berhasil_menambahkan_kelompok_tipe_kps()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'kode_lembaga' => $this->lembaga->kode_lembaga,
            'skema' => 'HKm',
            'kelompok' => [
                0 => [
                    'nama' => 'Ketua KPS ' . $uniqueSuffix,
                    'email' => 'kps_' . $uniqueSuffix . '@example.com',
                    'password' => 'secret123',
                    'password_confirmation' => 'secret123',
                    'nama_usaha' => 'KPS Hutan Lestari ' . $uniqueSuffix,
                    'tahun_berdiri' => '2021-05-10',
                    'legalitas_perizinan' => 'SK-KPS-' . $uniqueSuffix,
                    'deskripsi' => 'Deskripsi KPS uji coba',
                    'contact_person' => '082198765432',
                    'alamat_detail' => 'Desa Rimba Indah',
                    'provinsi' => '13',
                    'provinsi_nama' => 'Sumatera Barat',
                    'kabupaten' => '1302',
                    'kabupaten_nama' => 'Solok',
                    'kecamatan' => '130201',
                    'kecamatan_nama' => 'Pantai Cermin',
                    'desa' => '1302012001',
                    'desa_nama' => 'Surian',
                    'products' => [
                        0 => [
                            'sub_produk_id' => 'prod_' . $this->produk->produk_id,
                        ],
                    ],
                ],
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(route('kelompok.index'), $response->getTargetUrl());

        $this->assertDatabaseHas('kelompok_usaha', [
            'nama_usaha' => 'KPS Hutan Lestari ' . $uniqueSuffix,
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'skema' => 'HKm',
            'lembaga_id' => $this->lembaga->lembaga_id,
        ]);
    }

    /**
     * 5. store() - Berhasil mengunggah foto profil dan foto produk
     */
    public function test_store_berhasil_upload_foto_profil_dan_foto_produk()
    {
        Storage::fake('public');

        $uniqueSuffix = uniqid();
        $jpegContent = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fotoProfile = UploadedFile::fake()->createWithContent('profile.jpg', $jpegContent);
        $fotoProduk = UploadedFile::fake()->createWithContent('product.png', $pngContent);

        $requestData = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh' => $this->penyuluh->kode_penyuluh,
            'kelompok' => [
                0 => [
                    'nama' => 'Ketua Foto ' . $uniqueSuffix,
                    'email' => 'foto_' . $uniqueSuffix . '@example.com',
                    'password' => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha' => 'Kelompok Foto ' . $uniqueSuffix,
                    'tahun_berdiri' => '2023-01-01',
                    'legalitas_perizinan' => 'SK-FOTO-' . $uniqueSuffix,
                    'deskripsi' => 'Deskripsi Foto',
                    'contact_person' => '081234567890',
                    'alamat_detail' => 'Alamat Foto',
                    'provinsi' => '13',
                    'provinsi_nama' => 'Sumbar',
                    'kabupaten' => '1301',
                    'kabupaten_nama' => 'Pessel',
                    'kecamatan' => '130101',
                    'kecamatan_nama' => 'Pancung',
                    'desa' => '1301012001',
                    'desa_nama' => 'Desa 1',
                    'products' => [
                        0 => [
                            'sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id,
                        ],
                    ],
                ],
            ],
        ];

        $files = [
            'kelompok' => [
                0 => [
                    'foto_profile' => $fotoProfile,
                    'products' => [
                        0 => [
                            'foto_produk' => $fotoProduk,
                        ],
                    ],
                ],
            ],
        ];

        $request = $this->createRequest($requestData, 'POST', '/admin/kelompok', $files);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(route('kelompok.index'), $response->getTargetUrl());
        $user = User::where('email', 'foto_' . $uniqueSuffix . '@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->foto_profile);
        Storage::disk('public')->assertExists($user->foto_profile);
    }

    /**
     * 6. store() - Gagal validasi jika data wajib kosong
     */
    public function test_store_gagal_validasi_jika_data_wajib_kosong()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kelompok' => [],
        ]);

        $this->controller->store($request);
    }

    /**
     * 7. store() - Gagal validasi jika nama_usaha sudah ada / mirip
     */
    public function test_store_gagal_validasi_jika_nama_usaha_duplikat()
    {
        $this->expectException(ValidationException::class);

        $existingSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Existing',
            'email' => 'existing_' . $existingSuffix . '@example.com',
            'password' => Hash::make('password'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        KelompokUsaha::create([
            'user_id' => $user->user_id,
            'nama_usaha' => 'KTH Maju Bersama ' . $existingSuffix,
            'tahun_berdiri' => '2020-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
        ]);

        // Coba daftarkan nama usaha dengan variasi spasi / strip
        $requestData = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh' => $this->penyuluh->kode_penyuluh,
            'kelompok' => [
                0 => [
                    'nama' => 'Ketua Duplikat',
                    'email' => 'dup_' . uniqid() . '@example.com',
                    'password' => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha' => 'KTH-Maju_Bersama ' . $existingSuffix,
                    'tahun_berdiri' => '2022-01-01',
                    'alamat_detail' => 'Alamat',
                    'provinsi' => '13',
                    'provinsi_nama' => 'Sumbar',
                    'kabupaten' => '1301',
                    'kabupaten_nama' => 'Pessel',
                    'kecamatan' => '130101',
                    'kecamatan_nama' => 'Pancung',
                    'desa' => '1301012001',
                    'desa_nama' => 'Desa 1',
                    'products' => [
                        0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id],
                    ],
                ],
            ],
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 8. store() - Gagal jika kode penyuluh KTH tidak ditemukan
     */
    public function test_store_gagal_jika_kode_penyuluh_tidak_ditemukan()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh' => 'XXX99',
            'kelompok' => [
                0 => [
                    'nama' => 'Ketua ' . $uniqueSuffix,
                    'email' => 'kth_err_' . $uniqueSuffix . '@example.com',
                    'password' => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha' => 'KTH Usaha ' . $uniqueSuffix,
                    'tahun_berdiri' => '2022-01-01',
                    'alamat_detail' => 'Alamat',
                    'provinsi' => '13',
                    'provinsi_nama' => 'Sumbar',
                    'kabupaten' => '1301',
                    'kabupaten_nama' => 'Pessel',
                    'kecamatan' => '130101',
                    'kecamatan_nama' => 'Pancung',
                    'desa' => '1301012001',
                    'desa_nama' => 'Desa 1',
                    'products' => [
                        0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id],
                    ],
                ],
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertTrue(session('errors')->has('kode_penyuluh'));
    }

    /**
     * 9. store() - Gagal jika kode lembaga KPS tidak ditemukan
     */
    public function test_store_gagal_jika_kode_lembaga_kps_tidak_ditemukan()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'kode_lembaga' => 'XXX99',
            'skema' => 'HD/HN',
            'kelompok' => [
                0 => [
                    'nama' => 'Ketua ' . $uniqueSuffix,
                    'email' => 'kps_err_' . $uniqueSuffix . '@example.com',
                    'password' => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha' => 'KPS Usaha ' . $uniqueSuffix,
                    'tahun_berdiri' => '2022-01-01',
                    'alamat_detail' => 'Alamat',
                    'provinsi' => '13',
                    'provinsi_nama' => 'Sumbar',
                    'kabupaten' => '1301',
                    'kabupaten_nama' => 'Pessel',
                    'kecamatan' => '130101',
                    'kecamatan_nama' => 'Pancung',
                    'desa' => '1301012001',
                    'desa_nama' => 'Desa 1',
                    'products' => [
                        0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id],
                    ],
                ],
            ],
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertTrue(session('errors')->has('kode_lembaga'));
    }

    /**
     * 10. update() - Berhasil memperbarui data kelompok usaha dan user
     */
    public function test_update_berhasil_memperbarui_data_kelompok_usaha()
    {
        $uniqueSuffix = uniqid();

        $user = User::create([
            'nama' => 'Nama Awal ' . $uniqueSuffix,
            'email' => 'user_update_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
            'contact_person' => '081234567890',
        ]);

        $kelompok = KelompokUsaha::create([
            'user_id' => $user->user_id,
            'nama_usaha' => 'Nama Usaha Awal ' . $uniqueSuffix,
            'tahun_berdiri' => '2020-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'alamat_lengkap' => json_encode(['detail' => 'Alamat lama']),
        ]);

        $updateData = [
            'nama' => 'Nama Baru ' . $uniqueSuffix,
            'email' => 'user_update_' . $uniqueSuffix . '@example.com',
            'nama_usaha' => 'Nama Usaha Baru ' . $uniqueSuffix,
            'tahun_berdiri' => '2021-02-02',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh' => $this->penyuluh->kode_penyuluh,
            'contact_person' => '089876543210',
            'alamat_detail' => 'Alamat Baru No. 99',
            'provinsi' => '13',
            'provinsi_nama' => 'Sumatera Barat',
            'kabupaten' => '1301',
            'kabupaten_nama' => 'Pesisir Selatan',
            'kecamatan' => '130101',
            'kecamatan_nama' => 'Pancung Soal',
            'desa' => '1301012001',
            'desa_nama' => 'Inderapura',
            'products' => [
                0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id],
            ],
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/kelompok/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Kelompok Usaha berhasil diperbarui.', session('success'));

        $this->assertDatabaseHas('user', [
            'user_id' => $user->user_id,
            'nama' => 'Nama Baru ' . $uniqueSuffix,
            'contact_person' => '089876543210',
        ]);

        $this->assertDatabaseHas('kelompok_usaha', [
            'kelompok_id' => $kelompok->kelompok_id,
            'nama_usaha' => 'Nama Usaha Baru ' . $uniqueSuffix,
            'tahun_berdiri' => '2021-02-02',
        ]);
    }

    /**
     * 11. update() - Berhasil memperbarui password jika diisi
     */
    public function test_update_berhasil_mengubah_password()
    {
        $uniqueSuffix = uniqid();

        $user = User::create([
            'nama' => 'User Pass ' . $uniqueSuffix,
            'email' => 'pass_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('old_password'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        KelompokUsaha::create([
            'user_id' => $user->user_id,
            'nama_usaha' => 'Usaha Pass ' . $uniqueSuffix,
            'tahun_berdiri' => '2020-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
        ]);

        $updateData = [
            'nama' => 'User Pass ' . $uniqueSuffix,
            'email' => 'pass_' . $uniqueSuffix . '@example.com',
            'password' => 'new_password123',
            'password_confirmation' => 'new_password123',
            'nama_usaha' => 'Usaha Pass ' . $uniqueSuffix,
            'tahun_berdiri' => '2020-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh' => $this->penyuluh->kode_penyuluh,
            'alamat_detail' => 'Alamat',
            'provinsi' => '13',
            'provinsi_nama' => 'Sumbar',
            'kabupaten' => '1301',
            'kabupaten_nama' => 'Pessel',
            'kecamatan' => '130101',
            'kecamatan_nama' => 'Pancung',
            'desa' => '1301012001',
            'desa_nama' => 'Desa 1',
            'products' => [
                0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id],
            ],
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/kelompok/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $user->refresh();
        $this->assertTrue(Hash::check('new_password123', $user->password));
    }

    /**
     * 12. update() - Berhasil menghapus foto profil jika opsi hapus_foto dicentang
     */
    public function test_update_berhasil_menghapus_foto_profil()
    {
        Storage::fake('public');
        $fakePath = 'foto_profile/dummy_avatar.jpg';
        Storage::disk('public')->put($fakePath, 'dummy content');

        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Hapus Foto ' . $uniqueSuffix,
            'email' => 'hapus_foto_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password'),
            'role_id' => $this->roleKelompok->role_id,
            'foto_profile' => $fakePath,
        ]);

        KelompokUsaha::create([
            'user_id' => $user->user_id,
            'nama_usaha' => 'Usaha Hapus Foto ' . $uniqueSuffix,
            'tahun_berdiri' => '2020-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
        ]);

        $updateData = [
            'nama' => 'User Hapus Foto ' . $uniqueSuffix,
            'email' => 'hapus_foto_' . $uniqueSuffix . '@example.com',
            'nama_usaha' => 'Usaha Hapus Foto ' . $uniqueSuffix,
            'tahun_berdiri' => '2020-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh' => $this->penyuluh->kode_penyuluh,
            'hapus_foto' => '1',
            'alamat_detail' => 'Alamat',
            'provinsi' => '13',
            'provinsi_nama' => 'Sumbar',
            'kabupaten' => '1301',
            'kabupaten_nama' => 'Pessel',
            'kecamatan' => '130101',
            'kecamatan_nama' => 'Pancung',
            'desa' => '1301012001',
            'desa_nama' => 'Desa 1',
            'products' => [
                0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id],
            ],
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/kelompok/' . $user->user_id);
        $this->controller->update($request, $user->user_id);

        $user->refresh();
        $this->assertNull($user->foto_profile);
        Storage::disk('public')->assertMissing($fakePath);
    }

    /**
     * 13. destroy() - Berhasil menghapus user dan foto profil terkait
     */
    public function test_destroy_berhasil_menghapus_user_kelompok_usaha()
    {
        Storage::fake('public');
        $fakePath = 'foto_profile/to_delete.jpg';
        Storage::disk('public')->put($fakePath, 'dummy');

        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Destroy ' . $uniqueSuffix,
            'email' => 'destroy_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password'),
            'role_id' => $this->roleKelompok->role_id,
            'foto_profile' => $fakePath,
        ]);

        $this->createRequest([], 'DELETE', '/admin/kelompok/' . $user->user_id);
        $response = $this->controller->destroy($user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Kelompok Usaha berhasil dihapus.', session('success'));

        $this->assertDatabaseMissing('user', [
            'user_id' => $user->user_id,
        ]);

        Storage::disk('public')->assertMissing($fakePath);
    }
}
