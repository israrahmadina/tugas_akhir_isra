<?php

namespace Tests\Unit\Controller;

use Tests\TestCase;
use App\Http\Controllers\NotifikasiController;
use App\Models\Notifikasi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class NotifikasiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected NotifikasiController $controller;
    protected Role $roleKelompok;
    protected User $user1;
    protected User $user2;

    protected function setUp(): void
    {
        parent::setUp();

        // Fake event broadcasting agar tidak memicu broadcaster real
        Event::fake([\App\Events\NotificationSent::class]);

        $this->controller = new NotifikasiController();

        $this->roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok Usaha'], ['role_id' => 3]);

        $uniqueSuffix = uniqid();

        $this->user1 = User::create([
            'nama' => 'User Notif 1 ' . $uniqueSuffix,
            'email' => 'user_notif1_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
        ]);

        $this->user2 = User::create([
            'nama' => 'User Notif 2 ' . $uniqueSuffix,
            'email' => 'user_notif2_' . $uniqueSuffix . '@example.com',
            'password' => Hash::make('password123'),
            'role_id' => $this->roleKelompok->role_id,
        ]);
    }

    /** Helper untuk membuat HTTP Request dengan session */
    protected function createRequest(array $data = [], string $method = 'GET', string $uri = '/notifikasi'): Request
    {
        $request = Request::create($uri, $method, $data);
        $session = $this->app['session.store'];
        $request->setLaravelSession($session);
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);
        return $request;
    }

    /**
     * 1. index() - Mengembalikan view kelompok.notifikasi dengan data notifikasis terpaginasi
     */
    public function test_index_mengembalikan_view_notifikasi_dengan_data_user()
    {
        $this->actingAs($this->user1);

        // Buat notifikasi untuk user1
        Notifikasi::create([
            'user_id' => $this->user1->user_id,
            'pesan' => 'Notifikasi Pengujian User 1',
            'is_read' => false,
        ]);

        $response = $this->controller->index();

        $this->assertInstanceOf(View::class, $response);
        $this->assertEquals('kelompok.notifikasi', $response->name());

        $data = $response->getData();
        $this->assertArrayHasKey('notifikasis', $data);
        $this->assertCount(1, $data['notifikasis']);
    }

    /**
     * 2. index() - Hanya menampilkan notifikasi milik user yang sedang login
     */
    public function test_index_hanya_menampilkan_notifikasi_milik_user_login()
    {
        $this->actingAs($this->user1);

        // Notifikasi user 1
        $notifUser1 = Notifikasi::create([
            'user_id' => $this->user1->user_id,
            'pesan' => 'Pesan untuk User 1',
            'is_read' => false,
        ]);

        // Notifikasi user 2
        $notifUser2 = Notifikasi::create([
            'user_id' => $this->user2->user_id,
            'pesan' => 'Pesan untuk User 2',
            'is_read' => false,
        ]);

        $response = $this->controller->index();
        $data = $response->getData();

        $notifikasiIds = collect($data['notifikasis']->items())->pluck('notifikasi_id')->all();

        $this->assertContains($notifUser1->notifikasi_id, $notifikasiIds);
        $this->assertNotContains($notifUser2->notifikasi_id, $notifikasiIds);
    }

    /**
     * 3. markAsRead() - Berhasil menandai notifikasi sebagai dibaca (is_read = true)
     */
    public function test_mark_as_read_berhasil_menandai_notifikasi()
    {
        $this->actingAs($this->user1);

        $notif = Notifikasi::create([
            'user_id' => $this->user1->user_id,
            'pesan' => 'Notifikasi Belum Dibaca',
            'is_read' => false,
        ]);

        $this->createRequest([], 'POST', '/notifikasi/' . $notif->notifikasi_id . '/read');
        $response = $this->controller->markAsRead($notif->notifikasi_id);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Notifikasi telah ditandai dibaca.', session('success'));

        $this->assertDatabaseHas('notifikasi', [
            'notifikasi_id' => $notif->notifikasi_id,
            'is_read' => true,
        ]);
    }

    /**
     * 4. markAsRead() - Gagal jika mencoba menandai notifikasi milik user lain
     */
    public function test_mark_as_read_gagal_jika_notifikasi_milik_user_lain()
    {
        $this->expectException(ModelNotFoundException::class);

        $this->actingAs($this->user1);

        // Notifikasi milik user 2
        $notifUser2 = Notifikasi::create([
            'user_id' => $this->user2->user_id,
            'pesan' => 'Pesan User 2',
            'is_read' => false,
        ]);

        $this->createRequest([], 'POST', '/notifikasi/' . $notifUser2->notifikasi_id . '/read');
        $this->controller->markAsRead($notifUser2->notifikasi_id);
    }

    /**
     * 5. markAsRead() - Gagal jika ID notifikasi tidak ditemukan
     */
    public function test_mark_as_read_gagal_jika_id_tidak_ditemukan()
    {
        $this->expectException(ModelNotFoundException::class);

        $this->actingAs($this->user1);

        $this->createRequest([], 'POST', '/notifikasi/NTF999999/read');
        $this->controller->markAsRead('NTF999999');
    }

    /**
     * 6. markAllAsRead() - Berhasil menandai semua notifikasi milik user yang login menjadi dibaca
     */
    public function test_mark_all_as_read_berhasil_menandai_semua_notifikasi_milik_user()
    {
        $this->actingAs($this->user1);

        // Buat 2 notifikasi untuk user 1
        $notif1 = Notifikasi::create([
            'user_id' => $this->user1->user_id,
            'pesan' => 'Notif 1 User 1',
            'is_read' => false,
        ]);

        $notif2 = Notifikasi::create([
            'user_id' => $this->user1->user_id,
            'pesan' => 'Notif 2 User 1',
            'is_read' => false,
        ]);

        // Buat 1 notifikasi untuk user 2 (tidak boleh berubah jadi dibaca)
        $notifUser2 = Notifikasi::create([
            'user_id' => $this->user2->user_id,
            'pesan' => 'Notif User 2',
            'is_read' => false,
        ]);

        $this->createRequest([], 'POST', '/notifikasi/read-all');
        $response = $this->controller->markAllAsRead();

        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('Semua notifikasi telah ditandai dibaca.', session('success'));

        // Cek user 1 sudah dibaca semua
        $this->assertDatabaseHas('notifikasi', [
            'notifikasi_id' => $notif1->notifikasi_id,
            'is_read' => true,
        ]);

        $this->assertDatabaseHas('notifikasi', [
            'notifikasi_id' => $notif2->notifikasi_id,
            'is_read' => true,
        ]);

        // Cek notifikasi user 2 tetap belum dibaca (is_read = false)
        $this->assertDatabaseHas('notifikasi', [
            'notifikasi_id' => $notifUser2->notifikasi_id,
            'is_read' => false,
        ]);
    }
}
