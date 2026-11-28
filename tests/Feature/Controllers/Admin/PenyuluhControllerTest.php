<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Penyuluh;
use App\Models\Lembaga;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class PenyuluhControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected $adminUser;
    protected $rolePenyuluh;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Inisialisasi Role Admin & Pengguna Admin untuk Login
        $roleAdmin = Role::where('role_name', 'Admin')->first()
            ?? Role::create([
                'role_id'   => 'R_ADM_' . rand(100, 999), 
                'role_name' => 'Admin'
            ]);

        $this->adminUser = User::where('role_id', $roleAdmin->role_id)->first()
            ?? User::factory()->create([
                'role_id'  => $roleAdmin->role_id,
                'password' => Hash::make('password123'),
            ]);

        // 2. Inisialisasi Role Penyuluh
        $this->rolePenyuluh = Role::where('role_name', 'Penyuluh')->first()
            ?? Role::create([
                'role_id'   => 'R_PNY_' . rand(100, 999), 
                'role_name' => 'Penyuluh'
            ]);
    }

    /**
     * Test 1: Menampilkan halaman daftar penyuluh (index)
     */
    public function test_index_menampilkan_halaman_daftar_penyuluh()
    {
        $response = $this->actingAs($this->adminUser)->get(route('penyuluh.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.index_penyuluh');
        $response->assertViewHas('users');
    }

    /**
     * Test 2: Membuat data penyuluh baru dengan sukses (store)
     */
    public function test_store_berhasil_menambahkan_penyuluh_baru()
    {
        Storage::fake('public');
        $foto = UploadedFile::fake()->create('profile_penyuluh.jpg', 100, 'image/jpeg');

        $data = [
            'nama'                  => 'Penyuluh Lapangan Test',
            'email'                 => 'penyuluh.test@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'nip_penyuluh'          => '199001012022011001',
            'kode_penyuluh'         => 'PNY01',
            'jabatan'               => 'Ahli Pertama',
            'contact_person'        => '081234567890',
            'foto_profile'          => $foto,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('penyuluh.store'), $data);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Memastikan data tersimpan di tabel user
        $this->assertDatabaseHas('user', [
            'email' => 'penyuluh.test@example.com',
            'nama'  => 'Penyuluh Lapangan Test',
        ]);

        // Memastikan data tersimpan di tabel penyuluh
        $this->assertDatabaseHas('penyuluh', [
            'nip_penyuluh'  => '199001012022011001',
            'kode_penyuluh' => 'PNY01',
            'jabatan'       => 'Ahli Pertama',
        ]);
    }

    /**
     * Test 3: Gagal menambahkan penyuluh jika NIP atau Email sudah terdaftar (store validation)
     */
    public function test_store_gagal_jika_nip_atau_email_sudah_terdaftar()
    {
        $existingUser = User::factory()->create([
            'email'   => 'duplikat@example.com', 
            'role_id' => $this->rolePenyuluh->role_id
        ]);
        
        Penyuluh::create([
            'nip_penyuluh'  => '199001012022011002',
            'user_id'       => $existingUser->user_id,
            'kode_penyuluh' => 'PNY02',
            'jabatan'       => 'Pemula',
        ]);

        $data = [
            'nama'                  => 'Penyuluh Duplikat',
            'email'                 => 'duplikat@example.com', // Email sama
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'nip_penyuluh'          => '199001012022011002', // NIP sama
            'kode_penyuluh'         => 'PNY03',
            'jabatan'               => 'Mahir',
        ];

        $response = $this->actingAs($this->adminUser)->post(route('penyuluh.store'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['email', 'nip_penyuluh']);
    }

    /**
     * Test 4: Gagal menambahkan penyuluh jika kode penyuluh sama dengan kode lembaga (custom validation)
     */
    public function test_store_gagal_jika_kode_penyuluh_sama_dengan_kode_lembaga()
    {
        $penyuluhUser = User::factory()->create(['role_id' => $this->rolePenyuluh->role_id]);
        $penyuluh = Penyuluh::create([
            'nip_penyuluh'  => '199001012022019991',
            'user_id'       => $penyuluhUser->user_id,
            'kode_penyuluh' => 'PNY99',
            'jabatan'       => 'Pemula',
        ]);
        $lembagaUser = User::factory()->create(['role_id' => $this->rolePenyuluh->role_id]);
        Lembaga::firstOrCreate(
            ['kode_lembaga' => 'LMB01'], 
            [
                'nama_lembaga' => 'Lembaga Tes',
                'user_id'      => $lembagaUser->user_id,
                'nip_penyuluh' => $penyuluh->nip_penyuluh,
                'SK_penetapan' => 'SK/123/2026',
            ]
        );

        $data = [
            'nama'                  => 'Penyuluh Bentrok',
            'email'                 => 'bentrok@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'nip_penyuluh'          => '199001012022011003',
            'kode_penyuluh'         => 'LMB01', // Sama dengan kode lembaga
            'jabatan'               => 'Terampil',
        ];

        $response = $this->actingAs($this->adminUser)->post(route('penyuluh.store'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('kode_penyuluh');
    }

    /**
     * Test 5: Berhasil memperbarui data penyuluh tanpa mengubah NIP (update)
     */
    public function test_update_berhasil_mengubah_data_penyuluh_tanpa_ubah_nip()
    {
        $user = User::factory()->create(['role_id' => $this->rolePenyuluh->role_id]);
        
        Penyuluh::create([
            'nip_penyuluh'  => '199001012022011004',
            'user_id'       => $user->user_id,
            'kode_penyuluh' => 'PNY04',
            'jabatan'       => 'Pemula',
        ]);

        $updateData = [
            'nama'           => 'Nama Penyuluh Diubah',
            'email'          => $user->email,
            'nip_penyuluh'   => '199001012022011004', // NIP Tetap
            'kode_penyuluh'  => 'PNY04',
            'jabatan'        => 'Penyelia', // Jabatan Berubah
            'contact_person' => '089999999999',
        ];

        $response = $this->actingAs($this->adminUser)->put(route('penyuluh.update', $user->user_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('user', [
            'user_id' => $user->user_id,
            'nama'    => 'Nama Penyuluh Diubah',
        ]);

        $this->assertDatabaseHas('penyuluh', [
            'nip_penyuluh' => '199001012022011004',
            'jabatan'      => 'Penyelia',
        ]);
    }

    /**
     * Test 6: Berhasil memperbarui NIP penyuluh (update dengan ubah Primary Key NIP)
     */
    public function test_update_berhasil_mengubah_nip_penyuluh()
    {
        $user = User::factory()->create(['role_id' => $this->rolePenyuluh->role_id]);
        
        Penyuluh::create([
            'nip_penyuluh'  => '199001012022011005',
            'user_id'       => $user->user_id,
            'kode_penyuluh' => 'PNY05',
            'jabatan'       => 'Pemula',
        ]);

        $updateData = [
            'nama'           => $user->nama,
            'email'          => $user->email,
            'nip_penyuluh'   => '199001012022019999', // NIP Baru
            'kode_penyuluh'  => 'PNY05',
            'jabatan'        => 'Pemula',
        ];

        $response = $this->actingAs($this->adminUser)->put(route('penyuluh.update', $user->user_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        // Memastikan record dengan NIP lama terhapus dan NIP baru tersimpan
        $this->assertDatabaseMissing('penyuluh', ['nip_penyuluh' => '199001012022011005']);
        $this->assertDatabaseHas('penyuluh', ['nip_penyuluh' => '199001012022019999']);
    }

    /**
     * Test 7: Berhasil menghapus foto profil saat proses update (update)
     */
    public function test_update_berhasil_menghapus_foto_profil()
    {
        Storage::fake('public');
        $oldFoto = UploadedFile::fake()->create('foto_lama.jpg', 100, 'image/jpeg')->store('foto_profile', 'public');

        $user = User::factory()->create([
            'role_id'      => $this->rolePenyuluh->role_id,
            'foto_profile' => $oldFoto
        ]);
        
        Penyuluh::create([
            'nip_penyuluh'  => '199001012022011006',
            'user_id'       => $user->user_id,
            'kode_penyuluh' => 'PNY06',
            'jabatan'       => 'Pemula',
        ]);

        $updateData = [
            'nama'           => $user->nama,
            'email'          => $user->email,
            'nip_penyuluh'   => '199001012022011006',
            'kode_penyuluh'  => 'PNY06',
            'jabatan'        => 'Pemula',
            'hapus_foto'     => true, // Permintaan hapus foto
        ];

        $response = $this->actingAs($this->adminUser)->put(route('penyuluh.update', $user->user_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        // Memastikan berkas foto fisik hilang dari storage dan database diset null
        Storage::disk('public')->assertMissing($oldFoto);
        $this->assertDatabaseHas('user', [
            'user_id'      => $user->user_id,
            'foto_profile' => null
        ]);
    }

    /**
     * Test 8: Berhasil menghapus penyuluh beserta foto profilnya (destroy)
     */
    public function test_destroy_berhasil_menghapus_penyuluh_dan_foto()
    {
        Storage::fake('public');
        $foto = UploadedFile::fake()->create('profile.jpg', 100, 'image/jpeg')->store('foto_profile', 'public');

        $user = User::factory()->create([
            'role_id'      => $this->rolePenyuluh->role_id,
            'foto_profile' => $foto
        ]);
        
        Penyuluh::create([
            'nip_penyuluh'  => '199001012022011007',
            'user_id'       => $user->user_id,
            'kode_penyuluh' => 'PNY07',
            'jabatan'       => 'Pemula',
        ]);

        $response = $this->actingAs($this->adminUser)->delete(route('penyuluh.destroy', $user->user_id));

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        // Memastikan foto dari disk terhapus dan record user hilang dari DB
        Storage::disk('public')->assertMissing($foto);
        $this->assertDatabaseMissing('user', ['user_id' => $user->user_id]);
    }
}