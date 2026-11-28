<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Admin\SeksiController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SeksiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected SeksiController $controller;
    protected Role $roleSeksi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new SeksiController();

        // Siapkan role Seksi
        $this->roleSeksi = Role::firstOrCreate(
            ['role_name' => 'Seksi'],
            ['role_id' => 'ROLE_SKS_' . uniqid()]
        );
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/admin/seksi'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    // =====================================================================
    // INDEX
    // =====================================================================

    /**
     * 1. index() - Mengembalikan view admin.index_seksi beserta data users Seksi
     */
    public function test_index_mengembalikan_view_dengan_data_users_seksi()
    {
        $uniqueSuffix = uniqid();
        User::create([
            'nama' => 'Petugas Seksi ' . $uniqueSuffix,
            'email' => 'seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_seksi', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('users', $data);
        $this->assertTrue($data['users']->contains('email', 'seksi_' . $uniqueSuffix . '@example.com'));
    }

    /**
     * 2. index() - Hanya menampilkan user dengan role Seksi
     */
    public function test_index_hanya_menampilkan_user_role_seksi()
    {
        $uniqueSuffix = uniqid();

        // Buat user Seksi
        User::create([
            'nama' => 'Seksi User ' . $uniqueSuffix,
            'email' => 'seksi_only_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        // Buat user dengan role lain
        $roleAdmin = Role::firstOrCreate(
            ['role_name' => 'Admin'],
            ['role_id' => 'ROLE_ADM_' . uniqid()]
        );
        User::create([
            'nama' => 'Admin User ' . $uniqueSuffix,
            'email' => 'admin_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $roleAdmin->role_id,
        ]);

        $response = $this->controller->index();
        $data = $response->getData();

        $this->assertTrue($data['users']->contains('email', 'seksi_only_' . $uniqueSuffix . '@example.com'));
        $this->assertFalse($data['users']->contains('email', 'admin_' . $uniqueSuffix . '@example.com'));
    }

    // =====================================================================
    // STORE
    // =====================================================================

    /**
     * 3. store() - Berhasil menambahkan akun Seksi baru
     */
    public function test_store_berhasil_menambahkan_akun_seksi()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'nama' => 'Budi Seksi ' . $uniqueSuffix,
            'email' => 'budi_seksi_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Akun Seksi berhasil ditambahkan', session('success'));

        $this->assertDatabaseHas('user', [
            'email' => 'budi_seksi_' . $uniqueSuffix . '@example.com',
            'nama' => 'Budi Seksi ' . $uniqueSuffix,
            'role_id' => $this->roleSeksi->role_id,
        ]);
    }

    /**
     * 4. store() - Password di-hash saat penyimpanan
     */
    public function test_store_password_di_hash()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'nama' => 'Hashed User ' . $uniqueSuffix,
            'email' => 'hash_' . $uniqueSuffix . '@example.com',
            'password' => 'mypassword123',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);

        $user = User::where('email', 'hash_' . $uniqueSuffix . '@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('mypassword123', $user->password));
        $this->assertNotEquals('mypassword123', $user->password);
    }

    /**
     * 5. store() - User ID dihasilkan otomatis dengan format USRxxx
     */
    public function test_store_menghasilkan_user_id_otomatis()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'nama' => 'ID Auto ' . $uniqueSuffix,
            'email' => 'idauto_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);

        $user = User::where('email', 'idauto_' . $uniqueSuffix . '@example.com')->first();
        $this->assertNotNull($user);
        $this->assertMatchesRegularExpression('/^USR\d{3,}$/', $user->user_id);
    }

    /**
     * 6. store() - Gagal validasi jika field wajib kosong
     */
    public function test_store_gagal_validasi_jika_field_wajib_kosong()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama' => '',
            'email' => '',
            'password' => '',
        ]);

        $this->controller->store($request);
    }

    /**
     * 7. store() - Gagal validasi jika email sudah digunakan
     */
    public function test_store_gagal_validasi_jika_email_sudah_digunakan()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        User::create([
            'nama' => 'Existing Seksi',
            'email' => 'existing_seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $request = $this->createRequest([
            'nama' => 'Duplikat Seksi',
            'email' => 'existing_seksi_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
        ]);

        $this->controller->store($request);
    }

    /**
     * 8. store() - Gagal validasi jika password kurang dari 6 karakter
     */
    public function test_store_gagal_validasi_jika_password_kurang_dari_6_karakter()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama' => 'Short Pass Seksi',
            'email' => 'shortpass_' . uniqid() . '@example.com',
            'password' => '12345', // 5 karakter, minimal 6
        ]);

        $this->controller->store($request);
    }

    /**
     * 9. store() - Gagal validasi jika format email tidak valid
     */
    public function test_store_gagal_validasi_jika_format_email_invalid()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama' => 'Email Invalid',
            'email' => 'bukan-email-valid',
            'password' => 'password123',
        ]);

        $this->controller->store($request);
    }

    // =====================================================================
    // UPDATE
    // =====================================================================

    /**
     * 10. update() - Berhasil memperbarui nama dan email akun Seksi
     */
    public function test_update_berhasil_memperbarui_data_seksi()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'Nama Lama ' . $uniqueSuffix,
            'email' => 'old_seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $updateData = [
            'nama' => 'Nama Baru ' . $uniqueSuffix,
            'email' => 'new_seksi_' . $uniqueSuffix . '@example.com',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/seksi/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Akun Seksi berhasil diperbarui', session('success'));

        $this->assertDatabaseHas('user', [
            'user_id' => $user->user_id,
            'nama' => 'Nama Baru ' . $uniqueSuffix,
            'email' => 'new_seksi_' . $uniqueSuffix . '@example.com',
        ]);
    }

    /**
     * 11. update() - Berhasil mengubah password jika diisi
     */
    public function test_update_berhasil_mengubah_password()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Pass ' . $uniqueSuffix,
            'email' => 'pass_seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('old_password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $updateData = [
            'nama' => 'User Pass ' . $uniqueSuffix,
            'email' => 'pass_seksi_' . $uniqueSuffix . '@example.com',
            'password' => 'new_password456',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/seksi/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Akun Seksi berhasil diperbarui', session('success'));

        $user->refresh();
        $this->assertTrue(Hash::check('new_password456', $user->password));
    }

    /**
     * 12. update() - Password lama tidak berubah jika field password tidak diisi
     */
    public function test_update_password_tidak_berubah_jika_tidak_diisi()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'No Change Pass ' . $uniqueSuffix,
            'email' => 'nochange_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('old_password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $updateData = [
            'nama' => 'Updated Nama ' . $uniqueSuffix,
            'email' => 'nochange_' . $uniqueSuffix . '@example.com',
            // password TIDAK diisi
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/seksi/' . $user->user_id);
        $this->controller->update($request, $user->user_id);

        $user->refresh();
        $this->assertTrue(Hash::check('old_password123', $user->password));
    }

    /**
     * 13. update() - Gagal validasi jika email duplikat dengan user lain
     */
    public function test_update_gagal_validasi_jika_email_duplikat()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix1 = uniqid();
        $uniqueSuffix2 = uniqid();

        User::create([
            'nama' => 'Seksi One',
            'email' => 'seksi1_' . $uniqueSuffix1 . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $user2 = User::create([
            'nama' => 'Seksi Two',
            'email' => 'seksi2_' . $uniqueSuffix2 . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        // Coba ubah email user2 menjadi email user1
        $request = $this->createRequest([
            'nama' => 'Seksi Two Update',
            'email' => 'seksi1_' . $uniqueSuffix1 . '@example.com',
        ], 'PUT', '/admin/seksi/' . $user2->user_id);

        $this->controller->update($request, $user2->user_id);
    }

    /**
     * 14. update() - Berhasil update email sendiri (tidak dianggap duplikat)
     */
    public function test_update_berhasil_dengan_email_sama_milik_sendiri()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'Self Update ' . $uniqueSuffix,
            'email' => 'self_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $request = $this->createRequest([
            'nama' => 'Self Updated Nama ' . $uniqueSuffix,
            'email' => 'self_' . $uniqueSuffix . '@example.com',
        ], 'PUT', '/admin/seksi/' . $user->user_id);

        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Akun Seksi berhasil diperbarui', session('success'));
    }

    /**
     * 15. update() - Gagal validasi jika password baru kurang dari 6 karakter
     */
    public function test_update_gagal_validasi_jika_password_baru_kurang_dari_6_karakter()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'Pass Invalid ' . $uniqueSuffix,
            'email' => 'invalid_pass_seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $request = $this->createRequest([
            'nama' => 'Pass Invalid ' . $uniqueSuffix,
            'email' => 'invalid_pass_seksi_' . $uniqueSuffix . '@example.com',
            'password' => 'short', // 5 karakter
        ], 'PUT', '/admin/seksi/' . $user->user_id);

        $this->controller->update($request, $user->user_id);
    }

    // =====================================================================
    // DESTROY
    // =====================================================================

    /**
     * 16. destroy() - Berhasil menghapus akun Seksi
     */
    public function test_destroy_berhasil_menghapus_akun_seksi()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Destroy ' . $uniqueSuffix,
            'email' => 'destroy_seksi_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleSeksi->role_id,
        ]);

        $this->createRequest([], 'DELETE', '/admin/seksi/' . $user->user_id);
        $response = $this->controller->destroy($user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Akun Seksi berhasil dihapus', session('success'));

        $this->assertDatabaseMissing('user', [
            'user_id' => $user->user_id,
        ]);
    }
}
