<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\Admin\PenyuluhController;
use App\Models\Lembaga;
use App\Models\Penyuluh;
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

class PenyuluhControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected PenyuluhController $controller;
    protected Role $rolePenyuluh;
    protected Role $roleLembaga;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new PenyuluhController();

        $this->rolePenyuluh = Role::firstOrCreate(
            ['role_name' => 'Penyuluh'],
            ['role_id' => 2]
        );

        $this->roleLembaga = Role::firstOrCreate(
            ['role_name' => 'Lembaga'],
            ['role_id' => 6]
        );
    }

    /** Helper untuk membuat NIP valid 18 digit */
    protected function generateNip(): string
    {
        return '19850101' . str_pad((string) rand(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
    }

    /** Helper untuk membuat HTTP Request dengan session aktif */
    protected function createRequest(array $data = [], string $method = 'POST', string $uri = '/admin/penyuluh', array $files = []): Request
    {
        $request = Request::create($uri, $method, $data, [], $files);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view admin.index_penyuluh dengan list users role Penyuluh
     */
    public function test_index_mengembalikan_view_dengan_data_penyuluh()
    {
        $uniqueSuffix = uniqid();
        $user = User::create([
            'nama' => 'Penyuluh Index ' . $uniqueSuffix,
            'email' => 'index_pny_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        Penyuluh::create([
            'user_id' => $user->user_id,
            'nip_penyuluh' => $this->generateNip(),
            'kode_penyuluh' => strtoupper('P' . substr($uniqueSuffix, -4)),
            'jabatan' => 'Ahli Pertama',
        ]);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('admin.index_penyuluh', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('users', $data);
        $this->assertTrue($data['users']->contains('user_id', $user->user_id));
    }

    /**
     * 2. store() - Berhasil menambahkan penyuluh dan user baru
     */
    public function test_store_berhasil_menambahkan_penyuluh_dan_user_baru()
    {
        $uniqueSuffix = uniqid();
        $nip = $this->generateNip();
        $kodePenyuluh = strtoupper('P' . substr($uniqueSuffix, -4));

        $requestData = [
            'nama' => 'Penyuluh Baru ' . $uniqueSuffix,
            'email' => 'pny_baru_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
            'contact_person' => '081234567890',
        ];

        $request = $this->createRequest($requestData);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Penyuluh berhasil ditambahkan', session('success'));

        $this->assertDatabaseHas('user', [
            'email' => 'pny_baru_' . $uniqueSuffix . '@example.com',
            'nama' => 'Penyuluh Baru ' . $uniqueSuffix,
            'role_id' => $this->rolePenyuluh->role_id,
            'contact_person' => '081234567890',
        ]);

        $this->assertDatabaseHas('penyuluh', [
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
        ]);
    }

    /**
     * 3. store() - Berhasil menambahkan penyuluh dengan foto profil
     */
    public function test_store_berhasil_dengan_upload_foto_profil()
    {
        Storage::fake('public');

        $uniqueSuffix = uniqid();
        $nip = $this->generateNip();
        $kodePenyuluh = strtoupper('P' . substr($uniqueSuffix, -4));

        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeFoto = UploadedFile::fake()->createWithContent('avatar.png', $pngContent);

        $requestData = [
            'nama' => 'Penyuluh Foto ' . $uniqueSuffix,
            'email' => 'pny_foto_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Muda',
        ];

        $files = [
            'foto_profile' => $fakeFoto,
        ];

        $request = $this->createRequest($requestData, 'POST', '/admin/penyuluh', $files);
        $response = $this->controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $user = User::where('email', 'pny_foto_' . $uniqueSuffix . '@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->foto_profile);
        Storage::disk('public')->assertExists($user->foto_profile);
    }

    /**
     * 4. store() - Gagal validasi jika field wajib kosong
     */
    public function test_store_gagal_validasi_jika_field_wajib_kosong()
    {
        $this->expectException(ValidationException::class);

        $request = $this->createRequest([]);
        $this->controller->store($request);
    }

    /**
     * 5. store() - Gagal validasi jika NIP tidak tepat 18 angka
     */
    public function test_store_gagal_validasi_jika_nip_tidak_18_digit()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $requestData = [
            'nama' => 'Penyuluh NIP Invalid',
            'email' => 'nip_inv_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nip_penyuluh' => '12345', // Kurang dari 18 digit
            'kode_penyuluh' => 'P9999',
            'jabatan' => 'Ahli Pertama',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 6. store() - Gagal validasi jika kode penyuluh sama dengan kode lembaga yang ada
     */
    public function test_store_gagal_validasi_jika_kode_penyuluh_sama_dengan_kode_lembaga()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $kodeLembaga = strtoupper('L' . substr($uniqueSuffix, -4));

        $userLbg = User::create([
            'nama' => 'User Lembaga',
            'email' => 'lbg_kode_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleLembaga->role_id,
        ]);

        $existingPny = Penyuluh::create([
            'user_id' => $userLbg->user_id,
            'nip_penyuluh' => $this->generateNip(),
            'kode_penyuluh' => strtoupper('P' . rand(100, 999)),
            'jabatan' => 'Ahli Pertama',
        ]);

        Lembaga::create([
            'nama_lembaga' => 'Lembaga Kode Test ' . $uniqueSuffix,
            'kode_lembaga' => $kodeLembaga,
            'nip_penyuluh' => $existingPny->nip_penyuluh,
            'user_id' => $userLbg->user_id,
            'SK_penetapan' => 'SK-KODE-' . $uniqueSuffix,
        ]);

        $requestData = [
            'nama' => 'Penyuluh Kode Bentrok',
            'email' => 'bentrok_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nip_penyuluh' => $this->generateNip(),
            'kode_penyuluh' => $kodeLembaga, // Sama dengan kode lembaga
            'jabatan' => 'Ahli Pertama',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 7. store() - Gagal validasi jika konfirmasi password tidak sesuai
     */
    public function test_store_gagal_validasi_jika_konfirmasi_password_tidak_cocok()
    {
        $this->expectException(ValidationException::class);

        $uniqueSuffix = uniqid();
        $requestData = [
            'nama' => 'Penyuluh Pass Mismatch',
            'email' => 'pass_mismatch_' . $uniqueSuffix . '@example.com',
            'password' => 'password123',
            'password_confirmation' => 'passwordBeda456',
            'nip_penyuluh' => $this->generateNip(),
            'kode_penyuluh' => 'P8888',
            'jabatan' => 'Ahli Pertama',
        ];

        $request = $this->createRequest($requestData);
        $this->controller->store($request);
    }

    /**
     * 8. update() - Berhasil memperbarui data penyuluh dan akun user
     */
    public function test_update_berhasil_memperbarui_data_penyuluh()
    {
        $uniqueSuffix = uniqid();
        $nip = $this->generateNip();
        $kodePenyuluh = strtoupper('P' . substr($uniqueSuffix, -4));

        $user = User::create([
            'nama' => 'Penyuluh Awal ' . $uniqueSuffix,
            'email' => 'pny_upd_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
            'contact_person' => '081111111111',
        ]);

        Penyuluh::create([
            'user_id' => $user->user_id,
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
        ]);

        $newKode = strtoupper('P' . rand(1000, 9999));
        $updateData = [
            'nama' => 'Penyuluh Baru ' . $uniqueSuffix,
            'email' => 'pny_upd_new_' . $uniqueSuffix . '@example.com',
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $newKode,
            'jabatan' => 'Ahli Muda',
            'contact_person' => '082222222222',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/penyuluh/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Penyuluh berhasil diperbarui', session('success'));

        $this->assertDatabaseHas('user', [
            'user_id' => $user->user_id,
            'nama' => 'Penyuluh Baru ' . $uniqueSuffix,
            'email' => 'pny_upd_new_' . $uniqueSuffix . '@example.com',
            'contact_person' => '082222222222',
        ]);

        $this->assertDatabaseHas('penyuluh', [
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $newKode,
            'jabatan' => 'Ahli Muda',
        ]);
    }

    /**
     * 9. update() - Berhasil memperbarui password dan mengganti foto profil
     */
    public function test_update_berhasil_mengubah_password_dan_foto_profil()
    {
        Storage::fake('public');

        $uniqueSuffix = uniqid();
        $nip = $this->generateNip();
        $kodePenyuluh = strtoupper('P' . substr($uniqueSuffix, -4));

        $user = User::create([
            'nama' => 'Penyuluh Pass ' . $uniqueSuffix,
            'email' => 'pny_pass_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('oldpassword123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        Penyuluh::create([
            'user_id' => $user->user_id,
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
        ]);

        $pngContent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $newFoto = UploadedFile::fake()->createWithContent('new_avatar.png', $pngContent);

        $updateData = [
            'nama' => 'Penyuluh Pass ' . $uniqueSuffix,
            'email' => 'pny_pass_' . $uniqueSuffix . '@example.com',
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        $files = [
            'foto_profile' => $newFoto,
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/penyuluh/' . $user->user_id, $files);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
        $this->assertNotNull($user->foto_profile);
        Storage::disk('public')->assertExists($user->foto_profile);
    }

    /**
     * 10. update() - Berhasil menghapus foto profil saat opsi hapus_foto dicentang
     */
    public function test_update_berhasil_menghapus_foto_profil_dengan_opsi_hapus_foto()
    {
        Storage::fake('public');
        $fakePath = 'foto_profile/dummy_pny.jpg';
        Storage::disk('public')->put($fakePath, 'dummy');

        $uniqueSuffix = uniqid();
        $nip = $this->generateNip();
        $kodePenyuluh = strtoupper('P' . substr($uniqueSuffix, -4));

        $user = User::create([
            'nama' => 'Penyuluh Del Foto ' . $uniqueSuffix,
            'email' => 'pny_delfoto_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
            'foto_profile' => $fakePath,
        ]);

        Penyuluh::create([
            'user_id' => $user->user_id,
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
        ]);

        $updateData = [
            'nama' => 'Penyuluh Del Foto ' . $uniqueSuffix,
            'email' => 'pny_delfoto_' . $uniqueSuffix . '@example.com',
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
            'hapus_foto' => '1',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/penyuluh/' . $user->user_id);
        $this->controller->update($request, $user->user_id);

        $user->refresh();
        $this->assertNull($user->foto_profile);
        Storage::disk('public')->assertMissing($fakePath);
    }

    /**
     * 11. update() - Berhasil menangani perubahan primary key NIP penyuluh
     */
    public function test_update_berhasil_menangani_perubahan_nip_penyuluh()
    {
        $uniqueSuffix = uniqid();
        $nipLama = $this->generateNip();
        $nipBaru = $this->generateNip();
        $kodePenyuluh = strtoupper('P' . substr($uniqueSuffix, -4));

        $user = User::create([
            'nama' => 'Penyuluh Ganti NIP ' . $uniqueSuffix,
            'email' => 'pny_nip_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
        ]);

        Penyuluh::create([
            'user_id' => $user->user_id,
            'nip_penyuluh' => $nipLama,
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Pertama',
        ]);

        $updateData = [
            'nama' => 'Penyuluh Ganti NIP ' . $uniqueSuffix,
            'email' => 'pny_nip_' . $uniqueSuffix . '@example.com',
            'nip_penyuluh' => $nipBaru, // NIP Diubah
            'kode_penyuluh' => $kodePenyuluh,
            'jabatan' => 'Ahli Muda',
        ];

        $request = $this->createRequest($updateData, 'PUT', '/admin/penyuluh/' . $user->user_id);
        $response = $this->controller->update($request, $user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertDatabaseMissing('penyuluh', ['nip_penyuluh' => $nipLama]);
        $this->assertDatabaseHas('penyuluh', [
            'nip_penyuluh' => $nipBaru,
            'user_id' => $user->user_id,
            'jabatan' => 'Ahli Muda',
        ]);
    }

    /**
     * 12. destroy() - Berhasil menghapus user penyuluh beserta foto profilnya
     */
    public function test_destroy_berhasil_menghapus_penyuluh_dan_foto_profilnya()
    {
        Storage::fake('public');
        $fakePath = 'foto_profile/pny_to_delete.jpg';
        Storage::disk('public')->put($fakePath, 'dummy');

        $uniqueSuffix = uniqid();
        $nip = $this->generateNip();

        $user = User::create([
            'nama' => 'User Penyuluh Destroy ' . $uniqueSuffix,
            'email' => 'pny_del_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->rolePenyuluh->role_id,
            'foto_profile' => $fakePath,
        ]);

        Penyuluh::create([
            'user_id' => $user->user_id,
            'nip_penyuluh' => $nip,
            'kode_penyuluh' => strtoupper('P' . substr($uniqueSuffix, -4)),
            'jabatan' => 'Ahli Pertama',
        ]);

        $this->createRequest([], 'DELETE', '/admin/penyuluh/' . $user->user_id);
        $response = $this->controller->destroy($user->user_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Penyuluh berhasil dihapus', session('success'));

        $this->assertDatabaseMissing('user', [
            'user_id' => $user->user_id,
        ]);

        $this->assertDatabaseMissing('penyuluh', [
            'nip_penyuluh' => $nip,
        ]);

        Storage::disk('public')->assertMissing($fakePath);
    }
}
