<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Penyuluh;
use App\Models\Lembaga;
use App\Models\KelompokUsaha;
use App\Models\JadwalPelaporan;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\RiwayatVerifikasi;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\SubProduk;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class VerifikasiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected $penyuluhUser;
    protected $penyuluh;
    protected $kelompokUser;
    protected $kelompokUsaha;
    protected $lembagaUser;
    protected $lembaga;
    protected $seksiUser;
    protected $laporan;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Role
        $rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'], ['role_id' => 'R_PNY_' . rand(100, 999)]);
        $roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok'], ['role_id' => 'R_KLP_' . rand(100, 999)]);
        $roleLembaga  = Role::firstOrCreate(['role_name' => 'Lembaga'],  ['role_id' => 'R_LMB_' . rand(100, 999)]);
        $roleSeksi    = Role::firstOrCreate(['role_name' => 'Seksi'],    ['role_id' => 'R_SKS_' . rand(100, 999)]);

        // 2. User & Profil Penyuluh
        $this->penyuluhUser = User::factory()->create(['role_id' => $rolePenyuluh->role_id]);
        $this->penyuluh = Penyuluh::create([
            'nip_penyuluh'  => '198501012010011001',
            'user_id'       => $this->penyuluhUser->user_id,
            'kode_penyuluh' => 'PNY01',
            'jabatan'       => 'Ahli Muda',
        ]);

        // 3. User & Lembaga
        $this->lembagaUser = User::factory()->create(['role_id' => $roleLembaga->role_id]);
        $this->lembaga = Lembaga::create([
            'lembaga_id'   => 'LBG01',
            'kode_lembaga' => 'LMB01',
            'user_id'      => $this->lembagaUser->user_id,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'nama_lembaga' => 'Lembaga Binaan Test',
            'SK_penetapan' => 'SK/123/2026',
        ]);

        // 4. User & Kelompok Usaha (Dibina oleh Penyuluh di atas)
        $this->kelompokUser = User::factory()->create(['role_id' => $roleKelompok->role_id]);
        $this->kelompokUsaha = KelompokUsaha::create([
            'kelompok_id'  => 'KLP_' . rand(1000, 9999),
            'user_id'      => $this->kelompokUser->user_id,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'lembaga_id'   => $this->lembaga->lembaga_id,
            'nama_usaha'   => 'Kelompok Madu Test',
        ]);

        // 5. User Seksi
        $this->seksiUser = User::factory()->create(['role_id' => $roleSeksi->role_id]);

        // 6. Data SubProduk, Jadwal & Laporan Dummy
        $kategori = KategoriProduk::create(['kategori_id' => 'KAT' . rand(100, 999), 'nama_kategori' => 'Hasil Hutan']);
        $produk = Produk::create([
            'produk_id'   => 'PRD' . rand(100, 999),
            'kategori_id' => $kategori->kategori_id,
            'nama_produk' => 'Madu',
        ]);
        $subProduk = SubProduk::create([
            'sub_produk_id'   => 'SUB' . rand(100, 999),
            'produk_id'       => $produk->produk_id,
            'nama_sub_produk' => 'Madu Hutan',
            'satuan'          => 'kg',
        ]);

        $jadwal = JadwalPelaporan::create([
            'jadwal_id'       => 'JDW' . rand(100, 999),
            'user_id_seksi'   => $this->seksiUser->user_id,
            'subjek'          => 'Laporan Rutin',
            'tanggal_mulai'   => date('Y-m-01'),
            'tanggal_selesai' => date('Y-m-t'),
        ]);

        $this->laporan = Laporan::create([
            'laporan_id'                 => 'LAP_' . rand(1000, 9999),
            'kelompok_id'                => $this->kelompokUsaha->kelompok_id,
            'jadwal_id'                  => $jadwal->jadwal_id,
            'sub_produk_id'              => $subProduk->sub_produk_id,
            'jumlah_stup_awal'           => 10,
            'jumlah_stup'                => 15,
            'jumlah_wna'                 => 0,
            'jumlah_wni'                 => 5,
            'status_verifikasi_penyuluh' => 'pending',
        ]);
    }

    /** Test 1: Index me-redirect jika user login tidak memiliki profil penyuluh */
    public function test_index_redirect_jika_user_bukan_penyuluh()
    {
        $roleSeksi = Role::firstOrCreate(['role_name' => 'Seksi'], ['role_id' => 'R_SKS_' . rand(100, 999)]);
        $userBiasa = User::factory()->create(['role_id' => $roleSeksi->role_id]);

        $response = $this->actingAs($userBiasa)->get(route('penyuluh.verifikasi'));

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHasErrors(['error' => 'Data Penyuluh tidak ditemukan.']);
    }

    /** Test 2: Index menampilkan halaman verifikasi dengan data laporan kelompok binaan */
    public function test_index_menampilkan_halaman_verifikasi_penyuluh()
    {
        $response = $this->actingAs($this->penyuluhUser)->get(route('penyuluh.verifikasi'));

        $response->assertStatus(200);
        $response->assertViewIs('penyuluh.verifikasi');
        $response->assertViewHas(['pelaporans', 'months', 'selectedMonth']);
    }

    /** Test 3: Menyukai/Menyetujui laporan (approved) */
    public function test_verify_berhasil_menyetujui_laporan()
    {
        $payload = [
            'status'  => 'approved',
            'catatan' => 'Semua data telah sesuai',
        ];

        $response = $this->actingAs($this->penyuluhUser)->post(
            route('penyuluh.verify', $this->laporan->laporan_id),
            $payload
        );

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check Update Status Laporan
        $this->assertDatabaseHas('laporan', [
            'laporan_id'                 => $this->laporan->laporan_id,
            'status_verifikasi_penyuluh' => 'diverifikasi',
        ]);

        // Check Entry Riwayat Verifikasi
        $this->assertDatabaseHas('riwayat_verifikasi', [
            'laporan_id'                 => $this->laporan->laporan_id,
            'user_id'                    => $this->penyuluhUser->user_id,
            'status_verifikasi_penyuluh' => 'diverifikasi',
        ]);

        // Check Notifikasi Terkirim Ke Kelompok
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->kelompokUser->user_id,
        ]);

        // Check Notifikasi Terkirim Ke Seksi
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->seksiUser->user_id,
        ]);

        // Check Notifikasi Terkirim Ke Lembaga
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->lembagaUser->user_id,
        ]);
    }

    /** Test 4: Menolak laporan dengan memberikan alasan (rejected) */
    public function test_verify_berhasil_menolak_laporan_dengan_catatan()
    {
        $payload = [
            'status'  => 'rejected',
            'catatan' => 'Jumlah stup tidak sesuai dengan foto lampiran',
        ];

        $response = $this->actingAs($this->penyuluhUser)->post(
            route('penyuluh.verify', $this->laporan->laporan_id),
            $payload
        );

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check Update Status Laporan
        $this->assertDatabaseHas('laporan', [
            'laporan_id'                 => $this->laporan->laporan_id,
            'status_verifikasi_penyuluh' => 'ditolak',
        ]);

        // Check Entry Riwayat Verifikasi Memuat Catatan Penolakan
        $this->assertDatabaseHas('riwayat_verifikasi', [
            'laporan_id'                  => $this->laporan->laporan_id,
            'catatan_verifikasi_penyuluh' => 'Jumlah stup tidak sesuai dengan foto lampiran',
        ]);
    }

    /** Test 5: Gagal menolak laporan jika catatan kosong */
    public function test_verify_gagal_menolak_laporan_tanpa_catatan()
    {
        $payload = [
            'status'  => 'rejected',
            'catatan' => null,
        ];

        $response = $this->actingAs($this->penyuluhUser)->post(
            route('penyuluh.verify', $this->laporan->laporan_id),
            $payload
        );

        $response->assertStatus(302);
        $response->assertSessionHasErrors('catatan');
    }
}