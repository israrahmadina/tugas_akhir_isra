<?php

namespace Tests\Feature\Controllers\Seksi;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Penyuluh;
use App\Models\Lembaga;
use App\Models\KelompokUsaha;
use App\Models\JadwalPelaporan;
use App\Models\Laporan;
use App\Models\RiwayatVerifikasi;
use App\Models\Notifikasi;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\SubProduk;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ValidasiSeksiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected $seksiUser;
    protected $penyuluhUser;
    protected $penyuluh;
    protected $kelompokUser;
    protected $kelompokUsaha;
    protected $lembagaUser;
    protected $lembaga;
    protected $kphlUser;
    protected $laporan;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Role
        $roleSeksi    = Role::firstOrCreate(['role_name' => 'Seksi'],       ['role_id' => 'R_SKS_' . rand(100, 999)]);
        $rolePenyuluh = Role::firstOrCreate(['role_name' => 'Penyuluh'],    ['role_id' => 'R_PNY_' . rand(100, 999)]);
        $roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok'],    ['role_id' => 'R_KLP_' . rand(100, 999)]);
        $roleLembaga  = Role::firstOrCreate(['role_name' => 'Lembaga'],     ['role_id' => 'R_LMB_' . rand(100, 999)]);
        $roleKphl     = Role::firstOrCreate(['role_name' => 'Kepala KPHL'], ['role_id' => 'R_KPH_' . rand(100, 999)]);

        // 2. User Seksi
        $this->seksiUser = User::factory()->create(['role_id' => $roleSeksi->role_id]);

        // 3. User & Profil Penyuluh
        $this->penyuluhUser = User::factory()->create(['role_id' => $rolePenyuluh->role_id]);
        $this->penyuluh = Penyuluh::create([
            'nip_penyuluh'  => '198501012010011002',
            'user_id'       => $this->penyuluhUser->user_id,
            'kode_penyuluh' => 'PNY01',
            'jabatan'       => 'Ahli Muda',
        ]);

        // 4. User & Lembaga
        $this->lembagaUser = User::factory()->create(['role_id' => $roleLembaga->role_id]);
        $this->lembaga = Lembaga::create([
            'lembaga_id'   => 'LBG01',
            'kode_lembaga' => 'LMB01',
            'user_id'      => $this->lembagaUser->user_id,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'nama_lembaga' => 'Lembaga Binaan Seksi Test',
            'SK_penetapan' => 'SK/123/2026',
        ]);

        // 5. User & Kelompok Usaha
        $this->kelompokUser = User::factory()->create(['role_id' => $roleKelompok->role_id]);
        $this->kelompokUsaha = KelompokUsaha::create([
            'kelompok_id'  => 'KLP_' . rand(1000, 9999),
            'user_id'      => $this->kelompokUser->user_id,
            'nip_penyuluh' => $this->penyuluh->nip_penyuluh,
            'lembaga_id'   => $this->lembaga->lembaga_id,
            'nama_usaha'   => 'Kelompok Madu Seksi Test',
        ]);

        // 6. User Kepala KPHL
        $this->kphlUser = User::factory()->create(['role_id' => $roleKphl->role_id]);

        // 7. Data SubProduk, Jadwal & Laporan Dummy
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
            'subjek'          => 'Laporan Rutin Seksi',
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
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi'      => 'pending',
        ]);

        // 8. Buat Riwayat Verifikasi Awal
        RiwayatVerifikasi::create([
            'laporan_id'                 => $this->laporan->laporan_id,
            'user_id'                    => $this->penyuluhUser->user_id,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'tanggal_verifikasi'        => now(),
        ]);
    }

    /** Test 1: Mencegah user non-Seksi mengakses halaman validasi */
    public function test_index_redirect_jika_user_bukan_seksi()
    {
        $roleKelompok = Role::firstOrCreate(['role_name' => 'Kelompok'], ['role_id' => 'R_KLP_' . rand(100, 999)]);
        $userBiasa = User::factory()->create(['role_id' => $roleKelompok->role_id]);

        $response = $this->actingAs($userBiasa)->get(route('seksi.validasi'));

        $response->assertStatus(403); // Atau assertRedirect jika pakai middleware redirect
    }

    /** Test 2: Index menampilkan halaman validasi Seksi dengan laporan yang sudah diverifikasi */
    public function test_index_menampilkan_halaman_validasi_seksi()
    {
        $response = $this->actingAs($this->seksiUser)->get(route('seksi.validasi'));

        $response->assertStatus(200);
        $response->assertViewIs('seksi.validasi');
        $response->assertViewHas(['pelaporans', 'months', 'selectedMonth']);
    }

    /** Test 3: Menyetujui validasi laporan (approved) */
    public function test_validate_report_berhasil_menyetujui_laporan()
    {
        $payload = [
            'status'  => 'approved',
            'catatan' => 'Laporan valid dan disetujui Seksi',
        ];

        $response = $this->actingAs($this->seksiUser)->post(
            route('seksi.validate', $this->laporan->laporan_id),
            $payload
        );

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check Update Status Laporan
        $this->assertDatabaseHas('laporan', [
            'laporan_id'            => $this->laporan->laporan_id,
            'status_validasi_seksi' => 'divalidasi',
        ]);

        // Check Update Riwayat Verifikasi
        $this->assertDatabaseHas('riwayat_verifikasi', [
            'laporan_id'            => $this->laporan->laporan_id,
            'status_validasi_seksi' => 'divalidasi',
            'catatan_validasi_seksi' => 'Laporan valid dan disetujui Seksi',
        ]);

        // Check Notifikasi Terkirim ke Kelompok
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->kelompokUser->user_id,
        ]);

        // Check Notifikasi Terkirim ke Penyuluh
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->penyuluhUser->user_id,
        ]);

        // Check Notifikasi Terkirim ke Lembaga
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->lembagaUser->user_id,
        ]);

        // Check Notifikasi Terkirim ke Kepala KPHL
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->kphlUser->user_id,
        ]);
    }

    /** Test 4: Menolak validasi laporan dengan catatan (rejected) */
    public function test_validate_report_berhasil_menolak_laporan_dengan_catatan()
    {
        $payload = [
            'status'  => 'rejected',
            'catatan' => 'Data produksi kelompok belum sinkron',
        ];

        $response = $this->actingAs($this->seksiUser)->post(
            route('seksi.validate', $this->laporan->laporan_id),
            $payload
        );

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check Update Status Laporan
        $this->assertDatabaseHas('laporan', [
            'laporan_id'            => $this->laporan->laporan_id,
            'status_validasi_seksi' => 'ditolak',
        ]);

        // Check Riwayat Verifikasi Memuat Catatan Penolakan Seksi
        $this->assertDatabaseHas('riwayat_verifikasi', [
            'laporan_id'             => $this->laporan->laporan_id,
            'catatan_validasi_seksi' => 'Data produksi kelompok belum sinkron',
        ]);
    }

    /** Test 5: Gagal menolak validasi jika catatan kosong */
    public function test_validate_report_gagal_menolak_laporan_tanpa_catatan()
    {
        $payload = [
            'status'  => 'rejected',
            'catatan' => null,
        ];

        $response = $this->actingAs($this->seksiUser)->post(
            route('seksi.validate', $this->laporan->laporan_id),
            $payload
        );

        $response->assertStatus(302);
        $response->assertSessionHasErrors('catatan');
    }
}