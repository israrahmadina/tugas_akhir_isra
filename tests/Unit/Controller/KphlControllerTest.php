<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Admin\KphlController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KphlControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected KphlController $controller;
    protected Role $roleKphl;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new KphlController();

        // Siapkan role Kepala KPHL
        $this->roleKphl = Role::firstOrCreate(
            ['role_name' => 'Kepala KPHL'],
            ['role_id' => 5]
        );
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/admin/kphl'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view admin.index_kphl beserta data list user Kepala KPHL
     */
    public function test_index_mengembalikan_view_dengan_data_users()
    {
        $uniqueSuffix = uniqid();
        User::create([
            'nama' => 'Petugas KPHL ' . $uniqueSuffix,
            'email' => 'kphl_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_kphl', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('users', $data);
        $this->assertTrue($data['users']->contains('email', 'kphl_' . $uniqueSuffix . '@example.com'));
    }

    /**
     * 2. store() - Berhasil menambahkan petugas KPHL baru
     */
    public function test_store_berhasil_menambahkan_petugas_kphl()
    {
        $uniqueSuffix = uniqid();
        $requestData = [
            'nama' => 'Budi KPHL ' . $uniqueSuffix,
            'email' => 'budi_kphl_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Petugas KPHL berhasil ditambahkan', session('success'));

        $this->assertDatabaseHas('user', [
            'email' => 'budi_kphl_' . $uniqueSuffix . '@example.com',
            'nama' => 'Budi KPHL ' . $uniqueSuffix,
            'role_id' => $this->roleKphl->role_id,
        ]);

        $createdUser = User::where('email', 'budi_kphl_' . $uniqueSuffix . '@example.com')->first();
        $this->assertTrue(Hash::check('password123', $createdUser->password));
    }

    /**
     * 3. store() - Gagal validasi jika data wajib kosong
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
     * 4. store() - Gagal validasi jika email sudah terdaftar
     */
    public function test_store_gagal_validasi_jika_email_sudah_digunakan()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        User::create([
            'nama' => 'Existing User',
            'email' => 'existing_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        $request = $this->createRequest([
            'nama' => 'Duplikat User',
            'email' => 'existing_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
        ]);

        $this->controller->store($request);
    }

    /**
     * 5. store() - Gagal validasi jika password kurang dari 8 karakter
     */
    public function test_store_gagal_validasi_jika_password_kurang_dari_8_karakter()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([
            'nama' => 'Short Pass',
            'email' => 'shortpass_' . uniqid() . '@example.com',
            'password' => '1234567', // 7 karakter
        ]);

        $this->controller->store($request);
    }

    /**
     * 6. update() - Berhasil memperbarui nama dan email petugas KPHL
     */
    public function test_update_berhasil_memperbarui_data_kphl()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'Nama Lama ' . $uniqueSuffix,
            'email' => 'old_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        $updateData = [
            'nama' => 'Nama Baru ' . $uniqueSuffix,
            'email' => 'new_' . $uniqueSuffix . '@example.com',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/kphl/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Petugas KPHL berhasil diperbarui', session('success'));

        $this->assertDatabaseHas('user', [
            'user_id' => $user->user_id,
            'nama' => 'Nama Baru ' . $uniqueSuffix,
            'email' => 'new_' . $uniqueSuffix . '@example.com',
        ]);
    }

    /**
     * 7. update() - Berhasil memperbarui password jika diisi
     */
    public function test_update_berhasil_mengubah_password()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Password ' . $uniqueSuffix,
            'email' => 'pass_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('old_password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        $updateData = [
            'nama' => 'User Password ' . $uniqueSuffix,
            'email' => 'pass_' . $uniqueSuffix . '@example.com',
            'password' => 'new_password1234',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/kphl/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Petugas KPHL berhasil diperbarui', session('success'));

        $user->refresh();
        $this->assertTrue(Hash::check('new_password1234', $user->password));
    }

    /**
     * 8. update() - Gagal validasi jika email duplikat dengan user lain
     */
    public function test_update_gagal_validasi_jika_email_duplikat()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix1 = uniqid();
        $uniqueSuffix2 = uniqid();

        User::create([
            'nama' => 'User One',
            'email' => 'user1_' . $uniqueSuffix1 . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        $user2 = User::create([
            'nama' => 'User Two',
            'email' => 'user2_' . $uniqueSuffix2 . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        // Coba ubah email user2 menjadi email user1
        $request = $this->createRequest([
            'nama' => 'User Two Update',
            'email' => 'user1_' . $uniqueSuffix1 . '@example.com',
        ], 'PUT', '/admin/kphl/' . $user2->user_id);

        $this->controller->update($request, $user2->user_id);
    }

    /**
     * 9. update() - Gagal validasi jika password baru kurang dari 8 karakter
     */
    public function test_update_gagal_validasi_jika_password_baru_kurang_dari_8_karakter()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Pass Invalid ' . $uniqueSuffix,
            'email' => 'invalid_pass_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        $request = $this->createRequest([
            'nama' => 'User Pass Invalid ' . $uniqueSuffix,
            'email' => 'invalid_pass_' . $uniqueSuffix . '@example.com',
            'password' => 'pendek', // 6 karakter
        ], 'PUT', '/admin/kphl/' . $user->user_id);

        $this->controller->update($request, $user->user_id);
    }

    /**
     * 10. destroy() - Berhasil menghapus petugas KPHL
     */
    public function test_destroy_berhasil_menghapus_petugas_kphl()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'User Destroy ' . $uniqueSuffix,
            'email' => 'destroy_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKphl->role_id,
        ]);

        $this->createRequest([], 'DELETE', '/admin/kphl/' . $user->user_id);
        $response = $this->controller->destroy($user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Petugas KPHL berhasil dihapus', session('success'));

        $this->assertDatabaseMissing('user', [
            'user_id' => $user->user_id,
        ]);
    }
}
