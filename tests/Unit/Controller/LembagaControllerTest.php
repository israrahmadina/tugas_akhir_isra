<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Admin\LembagaController;
use App\Models\Lembaga;
use App\Models\Penyuluh;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LembagaControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected LembagaController $controller;
    protected Role $roleLembaga;
    protected Role $rolePenyuluh;
    protected Penyuluh $penyuluh;
    protected User $userPenyuluh;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new LembagaController();

        // 1. Roles
        $this->roleLembaga = Role::firstOrCreate(
            ['role_name' => 'Lembaga'],
            ['role_id' => 6]
        );

        $this->rolePenyuluh = Role::firstOrCreate(
            ['role_name' => 'Penyuluh'],
            ['role_id' => 2]
        );

        // 2. Penyuluh
        $uniqueSuffix = uniqid();

        $this->userPenyuluh = User::create([
            'nama' => 'Penyuluh Pendamping ' . $uniqueSuffix,
            'email' => 'penyuluh_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        $this->penyuluh = Penyuluh::create([
            'user_id' => $this->userPenyuluh->user_id,
            'nip_penyuluh' => '19880101' . rand(10000000, 99999999),
            'kode_penyuluh' => strtoupper('P' . substr($uniqueSuffix, -4)),
            'jabatan' => 'Ahli Muda',
        ]);
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/admin/lembaga'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view admin.index_lembaga dengan data lembagas dan penyuluhs
     */
    public function test_index_mengembalikan_view_dengan_data_lembaga_dan_penyuluh()
    {
        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_lembaga', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('lembagas', $data);
        $this->assertArrayHasKey('penyuluhs', $data);
    }

    /**
     * 2. store() - Berhasil menambahkan lembaga dan akun user lembaga baru
     */
    public function test_store_berhasil_menambahkan_lembaga_dan_user_baru()
    {
        $uniqueSuffix = uniqid();
        $kodeLembaga = 'L' . substr($uniqueSuffix, -4);

        $requestData = [
            'nama_lembaga' => 'Lembaga Pengelola ' . $uniqueSuffix,
            'nama_pengelola' => 'Ketua Pengelola ' . $uniqueSuffix,
            'kode_lembaga' => $kodeLembaga,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => 'SK-LBG-' . $uniqueSuffix,
            'email' => 'lembaga_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'contact_person' => '081234567890',
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Lembaga berhasil ditambahkan', session('success'));

        $this->assertDatabaseHas('user', [
            'email' => 'lembaga_' . $uniqueSuffix . '@example.com',
            'nama' => 'Ketua Pengelola ' . $uniqueSuffix,
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $this->assertDatabaseHas('lembaga', [
            'nama_lembaga' => 'Lembaga Pengelola ' . $uniqueSuffix,
            'kode_lembaga' => strtoupper($kodeLembaga),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => 'SK-LBG-' . $uniqueSuffix,
        ]);
    }

    /**
     * 3. store() - Gagal validasi jika field wajib kosong
     */
    public function test_store_gagal_validasi_jika_field_wajib_kosong()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([]);
        $this->controller->store($request);
    }

    /**
     * 4. store() - Gagal validasi jika nama lembaga sudah ada atau mirip
     */
    public function test_store_gagal_validasi_jika_nama_lembaga_duplikat()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Lembaga Existing',
            'email' => 'existing_lbg_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        Lembaga::create([
            'nama_lembaga' => 'Lembaga Hutan Lestari ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $user->user_id,
            'SK_penetapan' => 'SK-EXISTING-' . $uniqueSuffix,
        ]);

        // Coba daftarkan nama yang mirip (spasi / dash)
        $requestData = [
            'nama_lembaga' => 'Lembaga-Hutan_Lestari ' . $uniqueSuffix,
            'kode_lembaga' => 'LX999',
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => 'SK-NEW-' . uniqid(),
            'email' => 'new_lbg_' . uniqid() . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 5. store() - Gagal validasi jika kode lembaga sama dengan salah satu kode penyuluh
     */
    public function test_store_gagal_validasi_jika_kode_lembaga_sama_dengan_kode_penyuluh()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $requestData = [
            'nama_lembaga' => 'Lembaga Kode Sama ' . $uniqueSuffix,
            'kode_lembaga' => $this->penyuluh->kode_penyuluh, // Sama dengan kode penyuluh
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => 'SK-KODELBG-' . $uniqueSuffix,
            'email' => 'kodelbg_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 6. store() - Gagal validasi jika SK Penetapan sudah terdaftar
     */
    public function test_store_gagal_validasi_jika_sk_penetapan_duplikat()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Lembaga SK',
            'email' => 'sk_user_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        Lembaga::create([
            'nama_lembaga' => 'Lembaga SK Test ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $user->user_id,
            'SK_penetapan' => 'SK-DUPLIKAT-' . $uniqueSuffix,
        ]);

        $requestData = [
            'nama_lembaga' => 'Lembaga Lain ' . uniqid(),
            'kode_lembaga' => 'LX' . rand(100, 999),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => 'SK-DUPLIKAT-' . $uniqueSuffix, // Duplikat
            'email' => 'lain_' . uniqid() . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 7. store() - Gagal validasi jika konfirmasi password tidak cocok
     */
    public function test_store_gagal_validasi_jika_konfirmasi_password_tidak_cocok()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $requestData = [
            'nama_lembaga' => 'Lembaga Pass Mismatch ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => 'SK-PASS-' . $uniqueSuffix,
            'email' => 'pass_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'passwordBeda456',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 8. update() - Berhasil memperbarui data lembaga dan akun pengelola
     */
    public function test_update_berhasil_memperbarui_data_lembaga()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'Pengelola Awal ' . $uniqueSuffix,
            'email' => 'lbg_upd_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
            'contact_person' => '081111111111',
        ]);

        $lembaga = Lembaga::create([
            'nama_lembaga' => 'Lembaga Awal ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $user->user_id,
            'SK_penetapan' => 'SK-AWAL-' . $uniqueSuffix,
        ]);

        $newKode = 'L' . rand(1000, 9999);
        $updateData = [
            'nama_lembaga' => 'Lembaga Baru ' . $uniqueSuffix,
            'nama_pengelola' => 'Pengelola Baru ' . $uniqueSuffix,
            'kode_lembaga' => $newKode,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => 'SK-BARU-' . $uniqueSuffix,
            'email' => 'lbg_upd_new_' . $uniqueSuffix . '@example.com',
            'contact_person' => '082222222222',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/lembaga/' . $lembaga->lembaga_id);
        $response = $this->controller->update($request, $lembaga->lembaga_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Lembaga berhasil diperbarui', session('success'));

        $this->assertDatabaseHas('user', [
            'user_id' => $user->user_id,
            'nama' => 'Pengelola Baru ' . $uniqueSuffix,
            'email' => 'lbg_upd_new_' . $uniqueSuffix . '@example.com',
            'contact_person' => '082222222222',
        ]);

        $this->assertDatabaseHas('lembaga', [
            'lembaga_id' => $lembaga->lembaga_id,
            'nama_lembaga' => 'Lembaga Baru ' . $uniqueSuffix,
            'kode_lembaga' => strtoupper($newKode),
            'SK_penetapan' => 'SK-BARU-' . $uniqueSuffix,
        ]);
    }

    /**
     * 9. update() - Berhasil mengubah password akun lembaga jika field password diisi
     */
    public function test_update_berhasil_mengubah_password()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'Pengelola Pass ' . $uniqueSuffix,
            'email' => 'lbg_pass_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('oldpassword123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $lembaga = Lembaga::create([
            'nama_lembaga' => 'Lembaga Pass ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $user->user_id,
            'SK_penetapan' => 'SK-PASS-' . $uniqueSuffix,
        ]);

        $updateData = [
            'nama_lembaga' => 'Lembaga Pass ' . $uniqueSuffix,
            'kode_lembaga' => $lembaga->kode_lembaga,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => $lembaga->SK_penetapan,
            'email' => 'lbg_pass_' . $uniqueSuffix . '@example.com',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/lembaga/' . $lembaga->lembaga_id);
        $response = $this->controller->update($request, $lembaga->lembaga_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Lembaga berhasil diperbarui', session('success'));

        $user->refresh();
        $this->assertTrue(Hash::check('newsecret123', $user->password));
    }

    /**
     * 10. update() - Gagal validasi jika nama lembaga duplikat dengan lembaga lain
     */
    public function test_update_gagal_validasi_jika_nama_lembaga_duplikat()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix1 = uniqid();
        $uniqueSuffix2 = uniqid();

        $user1 = User::create([
            'nama' => 'User Lbg 1',
            'email' => 'lbg1_' . $uniqueSuffix1 . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        Lembaga::create([
            'nama_lembaga' => 'Lembaga Pertama ' . $uniqueSuffix1,
            'kode_lembaga' => 'L' . substr($uniqueSuffix1, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $user1->user_id,
            'SK_penetapan' => 'SK-1-' . $uniqueSuffix1,
        ]);

        $user2 = User::create([
            'nama' => 'User Lbg 2',
            'email' => 'lbg2_' . $uniqueSuffix2 . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $lembaga2 = Lembaga::create([
            'nama_lembaga' => 'Lembaga Kedua ' . $uniqueSuffix2,
            'kode_lembaga' => 'L' . substr($uniqueSuffix2, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $user2->user_id,
            'SK_penetapan' => 'SK-2-' . $uniqueSuffix2,
        ]);

        // Coba ganti nama lembaga2 menjadi nama lembaga1
        $updateData = [
            'nama_lembaga' => 'Lembaga Pertama ' . $uniqueSuffix1,
            'kode_lembaga' => $lembaga2->kode_lembaga,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'SK_penetapan' => $lembaga2->SK_penetapan,
            'email' => 'lbg2_' . $uniqueSuffix2 . '@example.com',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/lembaga/' . $lembaga2->lembaga_id);
        $this->controller->update($request, $lembaga2->lembaga_id);
    }

    /**
     * 11. destroy() - Berhasil menghapus lembaga beserta akun user terkait
     */
    public function test_destroy_berhasil_menghapus_lembaga_dan_usernya()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Hapus Lembaga ' . $uniqueSuffix,
            'email' => 'del_lbg_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $lembaga = Lembaga::create([
            'nama_lembaga' => 'Lembaga Dihapus ' . $uniqueSuffix,
            'kode_lembaga' => 'L' . substr($uniqueSuffix, -4),
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $user->user_id,
            'SK_penetapan' => 'SK-DEL-' . $uniqueSuffix,
        ]);

        $this->createRequest([], 'DELETE', '/admin/lembaga/' . $lembaga->lembaga_id);
        $response = $this->controller->destroy($lembaga->lembaga_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Lembaga beserta akunnya berhasil dihapus', session('success'));

        $this->assertDatabaseMissing('lembaga', [
            'lembaga_id' => $lembaga->lembaga_id,
        ]);

        $this->assertDatabaseMissing('user', [
            'user_id' => $user->user_id,
        ]);
    }
}
