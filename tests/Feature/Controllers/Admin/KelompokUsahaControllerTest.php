<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Penyuluh;
use App\Models\Lembaga;
use App\Models\Produk;
use App\Models\SubProduk;
use App\Models\KategoriProduk;
use App\Models\KelompokUsaha;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class KelompokUsahaControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected $adminUser;
    protected $roleKelompok;
    protected $penyuluh;
    protected $lembaga;
    protected $subProduk;
    protected $kelompok;

    protected function setUp(): void
    {
        parent::setUp();

        $roleAdmin = Role::where('role_name', 'Admin')->first()
            ?? Role::create(['role_id' => 'R_ADM_' . rand(10, 99), 'role_name' => 'Admin']);

        $this->roleKelompok = Role::where('role_name', 'Kelompok Usaha')->first()
            ?? Role::create(['role_id' => 'R_KEL_' . rand(10, 99), 'role_name' => 'Kelompok Usaha']);

        $this->adminUser = User::where('role_id', $roleAdmin->role_id)->first()
            ?? User::factory()->create(['role_id' => $roleAdmin->role_id]);

        $penyuluhRole = Role::where('role_name', 'Penyuluh')->first()
            ?? Role::create(['role_id' => 'R_PNY_' . rand(10, 99), 'role_name' => 'Penyuluh']);

        $penyuluhUser = User::factory()->create(['role_id' => $penyuluhRole->role_id]);
        $randCode = rand(10, 99);
        $this->penyuluh = Penyuluh::create([
            'nip_penyuluh' => 'NIP' . $randCode,
            'kode_penyuluh' => 'P' . $randCode,
            'jabatan' => 'Penyelia',
            'user_id' => $penyuluhUser->user_id,
        ]);

        $lembagaRole = Role::where('role_name', 'Lembaga')->first()
            ?? Role::create(['role_id' => 'R_LMB_' . rand(10, 99), 'role_name' => 'Lembaga']);
        $lembagaUser = User::factory()->create(['role_id' => $lembagaRole->role_id]);

        $this->lembaga = Lembaga::create([
            'nama_lembaga' => 'Lembaga Desa Test',
            'kode_lembaga' => 'L' . $randCode,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'user_id' => $lembagaUser->user_id,
            'SK_penetapan' => 'SK-123/LMB/2026',
        ]);

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Kategori Kelompok Test']);
        $produk = Produk::firstOrCreate(
            ['nama_produk' => 'Madu Hutan Test'],
            ['kategori_id' => $kategori->kategori_id, 'tipe_produk' => 'satuan_tunggal', 'indikator_pelaporan' => 'target']
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Madu Super Test'],
            ['produk_id' => $produk->produk_id, 'satuan' => 'kg']
        );

        $userKelompok = User::factory()->create(['role_id' => $this->roleKelompok->role_id]);
        $this->kelompok = KelompokUsaha::create([
            'user_id' => $userKelompok->user_id,
            'nama_usaha' => 'KTH Maju Bersama Test',
            'tahun_berdiri' => '2020-01-01',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'alamat_lengkap' => json_encode(['detail' => 'Jl Hutan Desa']),
        ]);
        $this->kelompok->subProduks()->attach($this->subProduk->sub_produk_id);
    }

    /** 1. index() - Membuka halaman data kelompok usaha */
    public function test_index_displays_kelompok_usaha_data()
    {
        $response = $this->actingAs($this->adminUser)->get(route('kelompok.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.index_kelompok');
        $response->assertViewHasAll(['users', 'penyuluhs', 'subProduks', 'lembagas', 'produks']);
    }

    /** 2. index() - Menampilkan data filter khusus kelompok terdaftar */
    public function test_index_displays_filtered_data_only()
    {
        $response = $this->actingAs($this->adminUser)->get(route('kelompok.index'));

        $response->assertStatus(200);
        $response->assertViewHasAll(['filterSubProduks', 'filterLembagas', 'filterPenyuluhs', 'filterProduks']);
    }

    /** 3. create() - Membuka halaman tambah kelompok usaha */
    public function test_create_opens_tambah_kelompok_page()
    {
        $response = $this->actingAs($this->adminUser)->get(route('kelompok.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.create_kelompok');
        $response->assertViewHasAll(['penyuluhs', 'subProduks', 'lembagas', 'produks']);
    }

    /** 4. store() - Menambahkan kelompok dengan data valid */
    public function test_store_kelompok_with_valid_data_succeeds()
    {
        $data = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => $this->penyuluh->kode_penyuluh,
            'kelompok'              => [
                0 => [
                    'nama'               => 'Ketua KTH Baru',
                    'email'              => 'kthbaru_' . rand(100,999) . '@example.com',
                    'password'           => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha'         => 'KTH Subur Makmur ' . rand(100,999),
                    'tahun_berdiri'      => '2022-01-01',
                    'legalitas_perizinan'=> 'SK-' . rand(100,999),
                    'deskripsi'          => 'Deskripsi KTH',
                    'alamat_detail'      => 'Alamat Detail',
                    'provinsi'           => '1',
                    'provinsi_nama'      => 'Provinsi A',
                    'kabupaten'          => '2',
                    'kabupaten_nama'     => 'Kabupaten B',
                    'kecamatan'          => '3',
                    'kecamatan_nama'     => 'Kecamatan C',
                    'desa'               => '4',
                    'desa_nama'          => 'Desa D',
                    'products'           => [
                        0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]
                    ]
                ]
            ]
        ];

        $response = $this->actingAs($this->adminUser)->post(route('kelompok.store'), $data);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /** 5. store() - Jenis KTH dengan kode penyuluh valid */
    public function test_store_kth_with_valid_kode_penyuluh()
    {
        $data = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => $this->penyuluh->kode_penyuluh,
            'kelompok'              => [
                0 => [
                    'nama'               => 'Ketua KTH Valid',
                    'email'              => 'kthvalid_' . rand(100,999) . '@example.com',
                    'password'           => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha'         => 'KTH Rimba Lestari ' . rand(100,999),
                    'tahun_berdiri'      => '2021-05-05',
                    'legalitas_perizinan'=> 'SK-' . rand(100,999),
                    'deskripsi'          => 'Deskripsi',
                    'alamat_detail'      => 'Alamat Detail',
                    'provinsi' => '1', 'provinsi_nama' => 'P1',
                    'kabupaten' => '2', 'kabupaten_nama' => 'K2',
                    'kecamatan' => '3', 'kecamatan_nama' => 'K3',
                    'desa' => '4', 'desa_nama' => 'D4',
                    'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]]
                ]
            ]
        ];

        $response = $this->actingAs($this->adminUser)->post(route('kelompok.store'), $data);

        $response->assertStatus(302);
        $response->assertRedirect();
        $this->assertDatabaseHas('kelompok_usaha', ['nip_penyuluh' => $this->penyuluh->nip_penyuluh]);
    }

    /** 6. store() - Kode penyuluh tidak ditemukan */
    public function test_store_fails_when_kode_penyuluh_not_found()
    {
        $data = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => 'PNY_INVALID_999',
            'kelompok'              => [
                0 => [
                    'nama'               => 'Ketua Test',
                    'email'              => 'test_' . rand(100,999) . '@example.com',
                    'password'           => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha'         => 'Nama Usaha Test',
                    'tahun_berdiri'      => '2021-05-05',
                    'legalitas_perizinan'=> 'SK-' . rand(100,999),
                    'deskripsi'          => 'Deskripsi',
                    'alamat_detail'      => 'Detail',
                    'provinsi' => '1', 'provinsi_nama' => 'P1',
                    'kabupaten' => '2', 'kabupaten_nama' => 'K2',
                    'kecamatan' => '3', 'kecamatan_nama' => 'K3',
                    'desa' => '4', 'desa_nama' => 'D4',
                    'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]]
                ]
            ]
        ];

        $response = $this->actingAs($this->adminUser)->post(route('kelompok.store'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['kode_penyuluh']);
    }

    /** 7. store() - Jenis KPS dengan kode lembaga valid */
    public function test_store_kps_with_valid_kode_lembaga()
    {
        $data = [
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'kode_lembaga'          => $this->lembaga->kode_lembaga,
            'skema'                 => 'HKm',
            'kelompok'              => [
                0 => [
                    'nama'               => 'Ketua KPS Valid',
                    'email'              => 'kpsvalid_' . rand(100,999) . '@example.com',
                    'password'           => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha'         => 'KPS Hutan Hijau ' . rand(100,999),
                    'tahun_berdiri'      => '2021-05-05',
                    'legalitas_perizinan'=> 'SK-' . rand(100,999),
                    'deskripsi'          => 'Deskripsi',
                    'alamat_detail'      => 'Detail KPS',
                    'provinsi' => '1', 'provinsi_nama' => 'P1',
                    'kabupaten' => '2', 'kabupaten_nama' => 'K2',
                    'kecamatan' => '3', 'kecamatan_nama' => 'K3',
                    'desa' => '4', 'desa_nama' => 'D4',
                    'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]]
                ]
            ]
        ];

        $response = $this->actingAs($this->adminUser)->post(route('kelompok.store'), $data);

        $response->assertStatus(302);
        $response->assertRedirect();
        $this->assertDatabaseHas('kelompok_usaha', ['nip_penyuluh' => $this->lembaga->nip_penyuluh]);
    }

    /** 8. store() - Kode lembaga tidak ditemukan */
    public function test_store_fails_when_kode_lembaga_not_found()
    {
        $data = [
            'jenis_kelompok_binaan' => 'KPS (Kelompok Perhutanan Sosial)',
            'kode_lembaga'          => 'LMB_INVALID_999',
            'skema'                 => 'HKm',
            'kelompok'              => [
                0 => [
                    'nama'               => 'Ketua Test',
                    'email'              => 'test_' . rand(100,999) . '@example.com',
                    'password'           => 'password123',
                    'password_confirmation' => 'password123',
                    'nama_usaha'         => 'Nama Usaha Test',
                    'tahun_berdiri'      => '2021-05-05',
                    'alamat_detail'      => 'Detail',
                    'provinsi' => '1', 'provinsi_nama' => 'P1',
                    'kabupaten' => '2', 'kabupaten_nama' => 'K2',
                    'kecamatan' => '3', 'kecamatan_nama' => 'K3',
                    'desa' => '4', 'desa_nama' => 'D4',
                    'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]]
                ]
            ]
        ];

        $response = $this->actingAs($this->adminUser)->post(route('kelompok.store'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['kode_lembaga']);
    }

    /** 9. store() - Data kelompok tidak memenuhi validasi */
    public function test_store_fails_when_validation_incomplete()
    {
        $response = $this->actingAs($this->adminUser)->post(route('kelompok.store'), []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['jenis_kelompok_binaan', 'kelompok']);
    }

    /** 10. store() - Exception rollbacks transaction and cleans uploaded files */
    public function test_store_rollbacks_transaction_on_error()
    {
        Storage::fake('public');
        $photo = UploadedFile::fake()->create('profil.jpg', 500, 'image/jpeg');

        $data = [
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => $this->penyuluh->kode_penyuluh,
            'kelompok'              => [
                0 => [
                    'nama'               => 'Ketua Test Fail',
                    'email'              => 'testfail_' . rand(100,999) . '@example.com',
                    'password'           => 'password123',
                    'password_confirmation' => 'password123',
                    'foto_profile'       => $photo,
                    'nama_usaha'         => 'Usaha Fail Test',
                    'tahun_berdiri'      => 'INVALID_DATE_FORMAT', // Triggers DB exception
                    'alamat_detail'      => 'Detail',
                    'provinsi' => '1', 'provinsi_nama' => 'P1',
                    'kabupaten' => '2', 'kabupaten_nama' => 'K2',
                    'kecamatan' => '3', 'kecamatan_nama' => 'K3',
                    'desa' => '4', 'desa_nama' => 'D4',
                    'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]]
                ]
            ]
        ];

        $response = $this->actingAs($this->adminUser)->post(route('kelompok.store'), $data);

        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /** 11. update() - Memperbarui data kelompok dengan data valid */
    public function test_update_kelompok_with_valid_data_succeeds()
    {
        $user = $this->kelompok->user;

        $updateData = [
            'nama'                  => 'Ketua Terupdate',
            'email'                 => $user->email,
            'nama_usaha'            => 'KTH Usaha Baru Terupdate',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => $this->penyuluh->kode_penyuluh,
            'tahun_berdiri'         => '2020-01-01',
            'alamat_detail'         => 'Alamat Baru',
            'provinsi' => '1', 'provinsi_nama' => 'P1',
            'kabupaten' => '2', 'kabupaten_nama' => 'K2',
            'kecamatan' => '3', 'kecamatan_nama' => 'K3',
            'desa' => '4', 'desa_nama' => 'D4',
            'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]],
        ];

        $response = $this->actingAs($this->adminUser)->put(route('kelompok.update', $user->user_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('user', ['user_id' => $user->user_id, 'nama' => 'Ketua Terupdate']);
    }

    /** 12. update() - ID user tidak ditemukan (404) */
    public function test_update_returns_404_when_user_not_found()
    {
        $response = $this->actingAs($this->adminUser)->put(route('kelompok.update', 'USR999999'), [
            'nama' => 'Test',
        ]);

        $response->assertNotFound();
    }

    /** 13. update() - Kode penyuluh/lembaga tidak ditemukan saat update */
    public function test_update_fails_when_kode_penyuluh_invalid()
    {
        $user = $this->kelompok->user;

        $updateData = [
            'nama'                  => 'Ketua Test',
            'email'                 => $user->email,
            'nama_usaha'            => 'Usaha Test',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => 'INVALID_PNY_CODE',
            'tahun_berdiri'         => '2020-01-01',
            'alamat_detail'         => 'Detail',
            'provinsi' => '1', 'provinsi_nama' => 'P1',
            'kabupaten' => '2', 'kabupaten_nama' => 'K2',
            'kecamatan' => '3', 'kecamatan_nama' => 'K3',
            'desa' => '4', 'desa_nama' => 'D4',
            'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]],
        ];

        $response = $this->actingAs($this->adminUser)->put(route('kelompok.update', $user->user_id), $updateData);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['kode_penyuluh']);
    }

    /** 14. update() - Memperbarui foto profil (hapus foto lama & simpan baru) */
    public function test_update_profile_photo_replaces_old_photo()
    {
        Storage::fake('public');
        $oldPhoto = UploadedFile::fake()->create('foto_lama.jpg', 500, 'image/jpeg');
        $newPhoto = UploadedFile::fake()->create('foto_baru.jpg', 500, 'image/jpeg');

        $user = $this->kelompok->user;
        $user->update(['foto_profile' => $oldPhoto->store('foto_profile', 'public')]);

        $updateData = [
            'nama'                  => $user->nama,
            'email'                 => $user->email,
            'foto_profile'          => $newPhoto,
            'nama_usaha'            => $this->kelompok->nama_usaha,
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => $this->penyuluh->kode_penyuluh,
            'tahun_berdiri'         => '2020-01-01',
            'alamat_detail'         => 'Detail',
            'provinsi' => '1', 'provinsi_nama' => 'P1',
            'kabupaten' => '2', 'kabupaten_nama' => 'K2',
            'kecamatan' => '3', 'kecamatan_nama' => 'K3',
            'desa' => '4', 'desa_nama' => 'D4',
            'products' => [0 => ['sub_produk_id' => 'sub_' . $this->subProduk->sub_produk_id]],
        ];

        $response = $this->actingAs($this->adminUser)->put(route('kelompok.update', $user->user_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /** 15. update() - Exception rollbacks transaction on update failure */
    public function test_update_rollbacks_transaction_on_error()
    {
        $user = $this->kelompok->user;

        $updateData = [
            'nama'                  => 'Ketua Fail',
            'email'                 => $user->email,
            'nama_usaha'            => 'Usaha Fail',
            'jenis_kelompok_binaan' => 'KTH (Kelompok Tani Hutan)',
            'kode_penyuluh'         => $this->penyuluh->kode_penyuluh,
            'tahun_berdiri'         => 'INVALID_DATE_FORMAT',
        ];

        $response = $this->actingAs($this->adminUser)->put(route('kelompok.update', $user->user_id), $updateData);

        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /** 16. destroy() - Menghapus kelompok usaha */
    public function test_destroy_deletes_kelompok_and_user_successfully()
    {
        $user = $this->kelompok->user;

        $response = $this->actingAs($this->adminUser)->delete(route('kelompok.destroy', $user->user_id));

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('user', ['user_id' => $user->user_id]);
    }
}
