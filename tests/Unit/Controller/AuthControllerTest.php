<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\AuthController;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use App\Models\KelompokUsahaSubProduk;
use App\Models\Lembaga;
use App\Models\Penyuluh;
use App\Models\Produk;
use App\Models\Role;
use App\Models\SubProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected AuthController $controller;
    protected Role $roleKelompok;
    protected Role $rolePenyuluh;
    protected Role $roleLembaga;
    protected Role $roleAdmin;

    protected User $userKelompok;
    protected User $userPenyuluh;
    protected User $userLembaga;
    protected User $userAdmin;

    protected Penyuluh $penyuluh;
    protected Lembaga $lembaga;
    protected KelompokUsaha $kelompok;
    protected SubProduk $subProduk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new AuthController();

        // 1. Roles
        $this->roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok Usaha'], ['role_id' => 3]);
        $this->rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'], ['role_id' => 2]);
        $this->roleLembaga = Role::firstOrCreate(['role_name' => 'Lembaga'], ['role_id' => 6]);
        $this->roleAdmin = Role::firstOrCreate(['role_name' => 'Admin'], ['role_id' => 1]);

        $uniqueSuffix = uniqid();

        // 2. Users
        $this->userPenyuluh = User::create([
            'nama' => 'Penyuluh Auth ' . $uniqueSuffix,
            'email' => 'penyuluh_auth_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        $this->userLembaga = User::create([
            'nama' => 'Lembaga Auth ' . $uniqueSuffix,
            'email' => 'lembaga_auth_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $this->userAdmin = User::create([
            'nama' => 'Admin Auth ' . $uniqueSuffix,
            'email' => 'admin_auth_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleAdmin->role_id,
        ]);

        $this->userKelompok = User::create([
            'nama' => 'Ketua Kelompok Auth ' . $uniqueSuffix,
            'email' => 'kelompok_auth_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
            'contact_person' => '081234567890',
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
            'nama_lembaga' => 'Lembaga Auth ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'SK_penetapan' => 'SK-AUTH-' . $uniqueSuffix,
        ]);

        // 5. Produk & Sub Produk
        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Madu Hutan']);
        $produk = Produk::firstOrCreate(
            ['nama_produk' => 'Madu Auth ' . $uniqueSuffix],
            [
                'kategori_id' => $kategori->kategori_id,
                'tipe_produk' => 'punya_sub_produk',
                'jenis_pelaporan' => 'per_sub_produk',
            ]
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Madu Liar 500ml ' . $uniqueSuffix],
            [
                'produk_id' => $produk->produk_id,
                'satuan' => 'liter',
            ]
        );

        // 6. Kelompok Usaha
        $this->kelompok = KelompokUsaha::create([
            'user_id' => $this->userKelompok->user_id,
            'lembaga_id' => $this->lembaga->lembaga_id,
            'nama_usaha' => 'Kelompok Auth ' . $uniqueSuffix,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'tahun_berdiri' => '2021-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'alamat_lengkap' => json_encode(['detail' => 'Alamat Auth Test']),
        ]);

        $this->kelompok->subProduks()->sync([$this->subProduk->sub_produk_id]);
    }

    /** Helper untuk membuat HTTP Request dengan session */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/login', array $files = []): Request
    {
        $request = Request::create($uri, $method, $data, [], $files);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. showLoginForm() - Mengembalikan view login
     */
    public function test_show_login_form_mengembalikan_view_login()
    {
        $response = $this->controller->showLoginForm();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('login', $response->name());
    }

    /**
     * 2. login() - Berhasil login dengan kredensial yang benar dan redirect ke route dashboard
     */
    public function test_login_berhasil_dengan_kredensial_valid()
    {
        $request = $this->createRequest([
            'email' => $this->userAdmin->email,
            'password' => 'password123',
        ]);

        $response = $this->controller->login($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(route('dashboard'), $response->getTargetUrl());
        $this->assertTrue(Auth::check());
        $this->assertEquals($this->userAdmin->user_id, Auth::id());
    }

    /**
     * 3. login() - Gagal login dengan password salah dan mengembalikan error
     */
    public function test_login_gagal_dengan_password_salah()
    {
        $request = $this->createRequest([
            'email' => $this->userAdmin->email,
            'password' => 'wrongpassword',
        ]);

        $response = $this->controller->login($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertEquals('Email atau password salah', session('errors')->first('email'));
        $this->assertFalse(Auth::check());
    }

    /**
     * 4. login() - Gagal validasi jika email atau password kosong
     */
    public function test_login_gagal_validasi_jika_data_kosong()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([]);
        $this->controller->login($request);
    }

    /**
     * 5. register() - Berhasil mendaftarkan kelompok usaha jenis KTH dengan token penyuluh yang valid
     */
    public function test_register_berhasil_jenis_kth_dengan_token_penyuluh()
    {
        $uniqueSuffix = uniqid();
        $email = 'register_kth_' . $uniqueSuffix . '@example.com';

        $requestData = [
            'nama' => 'Ketua KTH ' . $uniqueSuffix,
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nama_usaha' => 'KTH Maju Bersama ' . $uniqueSuffix,
            'tahun_berdiri' => '2022-01-01',
            'legalitas' => 'SK KTH No 123',
            'deskripsi' => 'Kelompok tani penghasil madu',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'token' => $this->penyuluh->kode_penyuluh,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'provinsi' => '64',
            'provinsi_nama' => 'Kalimantan Timur',
            'kabupaten' => '6401',
            'kabupaten_nama' => 'Paser',
            'kecamatan' => '640101',
            'kecamatan_nama' => 'Batu Sopang',
            'desa' => '6401012001',
            'desa_nama' => 'Songka',
            'alamat_detail' => 'RT 01 Desa Songka',
        ];

        $request = $this->createRequest($requestData, 'POST', '/register');
        $response = $this->controller->register($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(route('login'), $response->getTargetUrl());
        $this->assertStringContainsString('Registrasi berhasil', session('success'));

        $this->assertDatabaseHas('user', [
            'email' => $email,
            'nama' => 'Ketua KTH ' . $uniqueSuffix,
            'role_id' => $this->roleKelompok->role_id,
        ]);

        $this->assertDatabaseHas('kelompok_usaha', [
            'nama_usaha' => 'KTH Maju Bersama ' . $uniqueSuffix,
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'lembaga_id' => null,
        ]);
    }

    /**
     * 6. register() - Berhasil mendaftarkan kelompok usaha jenis KPS dengan token lembaga yang valid
     */
    public function test_register_berhasil_jenis_kps_dengan_token_lembaga()
    {
        $uniqueSuffix = uniqid();
        $email = 'register_kps_' . $uniqueSuffix . '@example.com';

        $requestData = [
            'nama' => 'Ketua KPS ' . $uniqueSuffix,
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nama_usaha' => 'KPS Hutan Sejahtera ' . $uniqueSuffix,
            'tahun_berdiri' => '2023-01-01',
            'legalitas' => 'SK KPS No 456',
            'deskripsi' => 'Kelompok perhutanan sosial',
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'skema' => 'HD/HN',
            'token' => $this->lembaga->kode_lembaga,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'provinsi' => '64',
            'provinsi_nama' => 'Kalimantan Timur',
            'kabupaten' => '6401',
            'kabupaten_nama' => 'Paser',
            'kecamatan' => '640102',
            'kecamatan_nama' => 'Muara Samu',
            'desa' => '6401022001',
            'desa_nama' => 'Muser',
            'alamat_detail' => 'RT 02 Desa Muser',
        ];

        $request = $this->createRequest($requestData, 'POST', '/register');
        $response = $this->controller->register($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(route('login'), $response->getTargetUrl());

        $this->assertDatabaseHas('kelompok_usaha', [
            'nama_usaha' => 'KPS Hutan Sejahtera ' . $uniqueSuffix,
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'skema' => 'HD/HN',
            'nip_penyuluh' => $this->lembaga->nip_penyuluh,
            'lembaga_id' => $this->lembaga->lembaga_id,
        ]);
    }

    /**
     * 7. register() - Berhasil menyimpan berkas foto profil dan foto produk
     */
    public function test_register_berhasil_dengan_upload_foto()
    {
        Storage::fake('public');

        $uniqueSuffix = uniqid();
        $email = 'register_foto_' . $uniqueSuffix . '@example.com';

        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeProfile = UploadedFile::fake()->createWithContent('profile.png', $pngContent);
        $fakeProduk = UploadedFile::fake()->createWithContent('produk.png', $pngContent);

        $requestData = [
            'nama' => 'Ketua Foto ' . $uniqueSuffix,
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nama_usaha' => 'KTH Foto ' . $uniqueSuffix,
            'tahun_berdiri' => '2022-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'token' => $this->penyuluh->kode_penyuluh,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'provinsi' => '64',
            'provinsi_nama' => 'Kalimantan Timur',
            'kabupaten' => '6401',
            'kabupaten_nama' => 'Paser',
            'kecamatan' => '640101',
            'kecamatan_nama' => 'Batu Sopang',
            'desa' => '6401012001',
            'desa_nama' => 'Songka',
            'alamat_detail' => 'RT 01',
        ];

        $files = [
            'foto_profile' => $fakeProfile,
            'foto_produk' => $fakeProduk,
        ];

        $request = $this->createRequest($requestData, 'POST', '/register', $files);
        $response = $this->controller->register($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->foto_profile);

        $kelompok = KelompokUsaha::where('user_id', $user->user_id)->first();
        $this->assertNotNull($kelompok);
        $pivot = DB::table('kelompok_usaha_sub_produk')
            ->where('kelompok_id', $kelompok->kelompok_id)
            ->where('sub_produk_id', $this->subProduk->sub_produk_id)
            ->first();
        $this->assertNotNull($pivot);
        $this->assertNotNull($pivot->foto_produk);
    }

    /**
     * 8. register() - Gagal jika token penyuluh tidak valid pada jenis KTH
     */
    public function test_register_gagal_jika_token_penyuluh_tidak_valid()
    {
        $requestData = [
            'nama' => 'Ketua Test',
            'email' => 'invalid_penyuluh_' . uniqid() . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nama_usaha' => 'KTH Test',
            'tahun_berdiri' => '2022-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'token' => 'INVALID_TOKEN_P',
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'provinsi' => '64',
            'provinsi_nama' => 'Kalimantan Timur',
            'kabupaten' => '6401',
            'kabupaten_nama' => 'Paser',
            'kecamatan' => '640101',
            'kecamatan_nama' => 'Batu Sopang',
            'desa' => '6401012001',
            'desa_nama' => 'Songka',
            'alamat_detail' => 'RT 01',
        ];

        $request = $this->createRequest($requestData, 'POST', '/register');
        $response = $this->controller->register($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('Token Penyuluh tidak valid', session('errors')->first('token'));
    }

    /**
     * 9. register() - Gagal jika token lembaga tidak valid pada jenis KPS
     */
    public function test_register_gagal_jika_token_lembaga_tidak_valid()
    {
        $requestData = [
            'nama' => 'Ketua Test',
            'email' => 'invalid_lbg_' . uniqid() . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nama_usaha' => 'KPS Test',
            'tahun_berdiri' => '2022-01-01',
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'skema' => 'HD/HN',
            'token' => 'INVALID_TOKEN_LBG',
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'provinsi' => '64',
            'provinsi_nama' => 'Kalimantan Timur',
            'kabupaten' => '6401',
            'kabupaten_nama' => 'Paser',
            'kecamatan' => '640101',
            'kecamatan_nama' => 'Batu Sopang',
            'desa' => '6401012001',
            'desa_nama' => 'Songka',
            'alamat_detail' => 'RT 01',
        ];

        $request = $this->createRequest($requestData, 'POST', '/register');
        $response = $this->controller->register($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('Token Lembaga tidak valid', session('errors')->first('token'));
    }

    /**
     * 10. register() - Gagal validasi jika email sudah terdaftar
     */
    public function test_register_gagal_validasi_jika_email_duplikat()
    {
        $this->expectException(ValidationException::class);

        $requestData = [
            'nama' => 'Ketua Test',
            'email' => $this->userAdmin->email, // Duplikat email admin
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nama_usaha' => 'KTH Test',
            'tahun_berdiri' => '2022-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'token' => $this->penyuluh->kode_penyuluh,
            'sub_produk_id' => $this->subProduk->sub_produk_id,
            'provinsi' => '64',
            'provinsi_nama' => 'Kalimantan Timur',
            'kabupaten' => '6401',
            'kabupaten_nama' => 'Paser',
            'kecamatan' => '640101',
            'kecamatan_nama' => 'Batu Sopang',
            'desa' => '6401012001',
            'desa_nama' => 'Songka',
            'alamat_detail' => 'RT 01',
        ];

        $request = $this->createRequest($requestData, 'POST', '/register');
        $this->controller->register($request);
    }

    /**
     * 11. editProfile() - Mengembalikan view profile dengan data user yang sedang login
     */
    public function test_edit_profile_mengembalikan_view_profile()
    {
        $this->actingAs($this->userKelompok);

        $response = $this->controller->editProfile();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('profile', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('user', $data);
        $this->assertEquals($this->userKelompok->user_id, $data['user']->user_id);
    }

    /**
     * 12. updateProfile() - Berhasil memperbarui data profil dasar untuk akun Admin
     */
    public function test_update_profile_berhasil_untuk_admin()
    {
        $this->actingAs($this->userAdmin);

        $newNama = 'Admin Updated ' . uniqid();
        $newEmail = 'admin_upd_' . uniqid() . '@example.com';

        $requestData = [
            'nama' => $newNama,
            'email' => $newEmail,
            'contact_person' => '081112223334',
        ];

        $request = $this->createRequest($requestData, 'POST', '/profile');
        $response = $this->controller->updateProfile($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Profil berhasil diperbarui.', session('success'));

        $this->assertDatabaseHas('user', [
            'user_id' => $this->userAdmin->user_id,
            'nama' => $newNama,
            'email' => $newEmail,
            'contact_person' => '081112223334',
        ]);
    }

    /**
     * 13. updateProfile() - Berhasil memperbarui data profil dan data usaha untuk akun Kelompok Usaha
     */
    public function test_update_profile_berhasil_untuk_kelompok_usaha()
    {
        $this->actingAs($this->userKelompok);

        $newNama = 'Ketua Baru ' . uniqid();
        $newUsaha = 'Usaha Madu Hebat ' . uniqid();

        $requestData = [
            'nama' => $newNama,
            'email' => $this->userKelompok->email,
            'contact_person' => '089998887776',
            'nama_usaha' => $newUsaha,
            'legalitas_perizinan' => 'P-IRT 12345',
            'deskripsi' => 'Madu hutan murni lebah apis dorsata',
        ];

        $request = $this->createRequest($requestData, 'POST', '/profile');
        $response = $this->controller->updateProfile($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Profil berhasil diperbarui.', session('success'));

        $this->assertDatabaseHas('user', [
            'user_id' => $this->userKelompok->user_id,
            'nama' => $newNama,
            'contact_person' => '089998887776',
        ]);

        $this->assertDatabaseHas('kelompok_usaha', [
            'kelompok_id' => $this->kelompok->kelompok_id,
            'nama_usaha' => $newUsaha,
            'legalitas_perizinan' => 'P-IRT 12345',
        ]);
    }

    /**
     * 14. updateProfile() - Berhasil mengganti password jika old_password valid
     */
    public function test_update_profile_berhasil_ubah_password()
    {
        $this->actingAs($this->userKelompok);

        $requestData = [
            'nama' => $this->userKelompok->nama,
            'email' => $this->userKelompok->email,
            'nama_usaha' => $this->kelompok->nama_usaha,
            'old_password' => 'password123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ];

        $request = $this->createRequest($requestData, 'POST', '/profile');
        $response = $this->controller->updateProfile($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Profil berhasil diperbarui.', session('success'));

        $this->userKelompok->refresh();
        $this->assertTrue(Hash::check('newpassword456', $this->userKelompok->password));
    }

    /**
     * 15. updateProfile() - Gagal mengganti password jika old_password salah
     */
    public function test_update_profile_gagal_jika_old_password_salah()
    {
        $this->actingAs($this->userKelompok);

        $requestData = [
            'nama' => $this->userKelompok->nama,
            'email' => $this->userKelompok->email,
            'nama_usaha' => $this->kelompok->nama_usaha,
            'old_password' => 'passwordsalah',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ];

        $request = $this->createRequest($requestData, 'POST', '/profile');
        $response = $this->controller->updateProfile($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertTrue(session()->has('errors'));
        $this->assertStringContainsString('Password lama tidak sesuai', session('errors')->first('old_password'));
    }

    /**
     * 16. updateProfile() - Berhasil mengunggah dan menghapus foto profil
     */
    public function test_update_profile_upload_dan_hapus_foto()
    {
        Storage::fake('public');
        $this->actingAs($this->userAdmin);

        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeProfile = UploadedFile::fake()->createWithContent('profile_upd.png', $pngContent);

        // 1. Upload Foto
        $requestData = [
            'nama' => $this->userAdmin->nama,
            'email' => $this->userAdmin->email,
        ];
        $files = ['foto_profile' => $fakeProfile];

        $request = $this->createRequest($requestData, 'POST', '/profile', $files);
        $this->controller->updateProfile($request);

        $this->userAdmin->refresh();
        $this->assertNotNull($this->userAdmin->foto_profile);

        // 2. Hapus Foto
        $requestHapus = $this->createRequest([
            'nama' => $this->userAdmin->nama,
            'email' => $this->userAdmin->email,
            'hapus_foto' => '1',
        ], 'POST', '/profile');

        $this->controller->updateProfile($requestHapus);

        $this->userAdmin->refresh();
        $this->assertNull($this->userAdmin->foto_profile);
    }

    /**
     * 17. logout() - Berhasil logout dan redirect ke halaman /login
     */
    public function test_logout_berhasil_mengakhiri_sesi()
    {
        $this->actingAs($this->userAdmin);
        $this->assertTrue(Auth::check());

        $request = $this->createRequest([], 'POST', '/logout');
        $response = $this->controller->logout($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals(url('/login'), $response->getTargetUrl());
        $this->assertFalse(Auth::check());
    }
}
