<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Laporan;
use App\Models\KelompokUsaha;
use App\Models\JadwalPelaporan;
use App\Models\Produk;
use App\Models\SubProduk;
use App\Models\KategoriProduk;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PelaporanControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected $kelompokUser;
    protected $seksiUser;
    protected $adminUser;
    protected $kelompok;
    protected $jadwal;
    protected $produk;
    protected $subProduk;

    protected function setUp(): void
    {
        parent::setUp();

        $roleKelompok = Role::whereIn('role_name', ['Kelompok Binaan', 'Kelompok Usaha'])->first();
        if (!$roleKelompok) {
            $roleKelompok = Role::create(['role_id' => 'R_KEL_' . rand(10, 99), 'role_name' => 'Kelompok Binaan']);
        }

        $roleAdmin = Role::where('role_name', 'Admin')->first();
        if (!$roleAdmin) {
            $roleAdmin = Role::create(['role_id' => 'R_ADM_' . rand(10, 99), 'role_name' => 'Admin']);
        }

        $seksiRole = Role::where('role_name', 'Seksi')->first()
            ?? Role::create(['role_id' => 'R_SEK_' . rand(10, 99), 'role_name' => 'Seksi']);

        $this->seksiUser = User::where('role_id', $seksiRole->role_id)->first()
            ?? User::factory()->create(['role_id' => $seksiRole->role_id]);

        $this->kelompokUser = User::factory()->create(['role_id' => $roleKelompok->role_id]);

        $this->adminUser = User::where('role_id', $roleAdmin->role_id)->first()
            ?? User::factory()->create(['role_id' => $roleAdmin->role_id]);

        $this->kelompok = KelompokUsaha::firstOrCreate(
            ['nama_usaha' => 'Kelompok Tani Harapan Test'],
            ['user_id' => $this->kelompokUser->user_id, 'nama_ketua' => 'Ketua Test']
        );

        $kategori = KategoriProduk::firstOrCreate(['nama_kategori' => 'Kategori Pelaporan Test']);

        $this->produk = Produk::firstOrCreate(
            ['nama_produk' => 'Madu Pinus Test'],
            ['kategori_id' => $kategori->kategori_id, 'tipe_produk' => 'satuan_tunggal', 'indikator_pelaporan' => 'target']
        );

        $this->subProduk = SubProduk::firstOrCreate(
            ['nama_sub_produk' => 'Madu Murni Test'],
            ['produk_id' => $this->produk->produk_id, 'satuan' => 'liter']
        );

        // Map subproduk to kelompok with dummy target
        \App\Models\KelompokUsahaSubProduk::updateOrCreate(
            ['kelompok_id' => $this->kelompok->kelompok_id, 'sub_produk_id' => $this->subProduk->sub_produk_id],
            ['target_sub_produk' => 100]
        );

        $this->jadwal = JadwalPelaporan::create([
            'user_id_seksi'   => $this->seksiUser->user_id,
            'subjek'          => 'Pelaporan Rutin Test',
            'is_semua'        => true,
            'tanggal_mulai'   => Carbon::now()->subDays(2)->format('Y-m-d'),
            'tanggal_selesai' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
    }

    /** 1. Cek jadwal: index() - Menampilkan status 'Belum Dimulai' jika jadwal belum mulai vs 'Aktif' jika jadwal sudah mulai */
    public function test_cek_jadwal_menampilkan_status_belum_dimulai_dan_aktif()
    {
        // Case A: Jadwal Belum Mulai (Tanggal mulai di masa depan)
        $futureJadwal = JadwalPelaporan::create([
            'user_id_seksi'   => $this->seksiUser->user_id,
            'subjek'          => 'Jadwal Masa Depan Test',
            'is_semua'        => true,
            'tanggal_mulai'   => Carbon::now()->addDays(3)->format('Y-m-d'),
            'tanggal_selesai' => Carbon::now()->addDays(10)->format('Y-m-d'),
        ]);

        $response = $this->actingAs($this->kelompokUser)->get(route('pelaporan.index'));

        $response->assertStatus(200);
        $tugas = $response->viewData('tugasPelaporan');

        // Pengecekan A: Status 'Belum Dimulai' untuk jadwal di masa depan
        $futureTugas = collect($tugas)->firstWhere('jadwal.jadwal_id', $futureJadwal->jadwal_id);
        $this->assertNotNull($futureTugas);
        $this->assertEquals('Belum Dimulai', $futureTugas['status']);

        // Pengecekan B: Status 'Aktif' untuk jadwal yang sudah mulai ($this->jadwal dimulai 2 hari yang lalu)
        $activeTugas = collect($tugas)->firstWhere('jadwal.jadwal_id', $this->jadwal->jadwal_id);
        $this->assertNotNull($activeTugas);
        $this->assertEquals('Aktif', $activeTugas['status']);
    }


    /** 2. Simpan stup awal & stup saat ini (Laporan Pertama): store() */
    public function test_store_pelaporan_pertama_kali_menyimpan_stup_awal_dan_stup_saat_ini()
    {
        $data = [
            'kelompok_id'      => $this->kelompok->kelompok_id,
            'jadwal_id'        => $this->jadwal->jadwal_id,
            'jumlah_produksi'  => [$this->subProduk->sub_produk_id => 50],
            'jumlah_stup_awal' => 50,
            'jumlah_stup'      => 50,
        ];

        $response = $this->actingAs($this->kelompokUser)->post(route('pelaporan.store'), $data);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('laporan', [
            'kelompok_id'      => $this->kelompok->kelompok_id,
            'jadwal_id'        => $this->jadwal->jadwal_id,
            'jumlah_stup_awal' => 50,
            'jumlah_stup'      => 50,
        ]);
    }

    /** 3. Simpan stup saat ini tanpa ubah stup awal (Laporan Ke-2): store() */
    public function test_store_pelaporan_kedua_hanya_menyimpan_stup_saat_ini_tanpa_mengubah_stup_awal()
    {
        // 1. Pelaporan Pertama (setup baseline stup_awal = 50)
        $this->actingAs($this->kelompokUser)->post(route('pelaporan.store'), [
            'kelompok_id'      => $this->kelompok->kelompok_id,
            'jadwal_id'        => $this->jadwal->jadwal_id,
            'jumlah_produksi'  => [$this->subProduk->sub_produk_id => 50],
            'jumlah_stup_awal' => 50,
            'jumlah_stup'      => 50,
        ]);

        // Buat jadwal ke-2
        $jadwal2 = JadwalPelaporan::create([
            'user_id_seksi'   => $this->seksiUser->user_id,
            'subjek'          => 'Pelaporan Periode 2',
            'is_semua'        => true,
            'tanggal_mulai'   => Carbon::now()->subDay()->format('Y-m-d'),
            'tanggal_selesai' => Carbon::now()->addDays(7)->format('Y-m-d'),
        ]);

        // 2. Pelaporan Kedua (stup berkurang menjadi 45)
        $dataLaporanKedua = [
            'kelompok_id'      => $this->kelompok->kelompok_id,
            'jadwal_id'        => $jadwal2->jadwal_id,
            'jumlah_produksi'  => [$this->subProduk->sub_produk_id => 40],
            'jumlah_stup_awal' => 50,
            'jumlah_stup'      => 45,
        ];

        $response = $this->actingAs($this->kelompokUser)->post(route('pelaporan.store'), $dataLaporanKedua);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Pastikan laporan kedua menyimpan stup = 45 dan stup_awal = null (baseline di laporan ke-1 tetap utuh)
        $this->assertDatabaseHas('laporan', [
            'kelompok_id'      => $this->kelompok->kelompok_id,
            'jadwal_id'        => $jadwal2->jadwal_id,
            'jumlah_stup_awal' => null,
            'jumlah_stup'      => 45,
        ]);
    }

    /** 4. Edit laporan yang statusnya masih Pending: update() */
    public function test_update_pelaporan_berhasil_saat_status_masih_pending()
    {
        $laporan = Laporan::create([
            'jadwal_id'                  => $this->jadwal->jadwal_id,
            'kelompok_id'                => $this->kelompok->kelompok_id,
            'sub_produk_id'              => $this->subProduk->sub_produk_id,
            'jumlah_produksi'            => 50,
            'status_verifikasi_penyuluh' => 'pending',
            'status_validasi_seksi'      => 'pending',
        ]);

        $updateData = [
            'jumlah_produksi' => [$this->subProduk->sub_produk_id => 120],
        ];

        $response = $this->actingAs($this->kelompokUser)
                         ->put(route('pelaporan.update', $laporan->laporan_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('laporan', [
            'kelompok_id'     => $this->kelompok->kelompok_id,
            'jumlah_produksi' => 120,
        ]);
    }

    /** 5. Proteksi edit laporan (Sudah Divalidasi Seksi): update() */
    public function test_update_pelaporan_ditolak_jika_sudah_divalidasi_seksi()
    {
        $laporan = Laporan::create([
            'jadwal_id'                  => $this->jadwal->jadwal_id,
            'kelompok_id'                => $this->kelompok->kelompok_id,
            'sub_produk_id'              => $this->subProduk->sub_produk_id,
            'jumlah_produksi'            => 50,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi'      => 'divalidasi',
        ]);

        $updateData = [
            'jumlah_produksi' => [$this->subProduk->sub_produk_id => 120],
        ];

        $response = $this->actingAs($this->kelompokUser)
                         ->put(route('pelaporan.update', $laporan->laporan_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHasErrors('error');
    }

    /** 6. Proteksi edit laporan (Sudah Diverifikasi Penyuluh): update() */
    public function test_update_pelaporan_ditolak_jika_sudah_diverifikasi_penyuluh()
    {
        $laporan = Laporan::create([
            'jadwal_id'                  => $this->jadwal->jadwal_id,
            'kelompok_id'                => $this->kelompok->kelompok_id,
            'sub_produk_id'              => $this->subProduk->sub_produk_id,
            'jumlah_produksi'            => 50,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi'      => 'pending',
        ]);

        $updateData = [
            'jumlah_produksi' => [$this->subProduk->sub_produk_id => 120],
        ];

        $response = $this->actingAs($this->kelompokUser)
                         ->put(route('pelaporan.update', $laporan->laporan_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHasErrors('error');
    }

    /** 7. Kirim ulang laporan yang sempat Ditolak Seksi: update() */
    public function test_update_pelaporan_berhasil_jika_status_ditolak_seksi()
    {
        $laporan = Laporan::create([
            'jadwal_id'                  => $this->jadwal->jadwal_id,
            'kelompok_id'                => $this->kelompok->kelompok_id,
            'sub_produk_id'              => $this->subProduk->sub_produk_id,
            'jumlah_produksi'            => 50,
            'status_verifikasi_penyuluh' => 'diverifikasi',
            'status_validasi_seksi'      => 'ditolak',
        ]);

        $updateData = [
            'jumlah_produksi' => [$this->subProduk->sub_produk_id => 150],
        ];

        $response = $this->actingAs($this->kelompokUser)
                         ->put(route('pelaporan.update', $laporan->laporan_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('laporan', [
            'kelompok_id'     => $this->kelompok->kelompok_id,
            'jumlah_produksi' => 150,
        ]);
    }

    /** 8. Ganti & hapus foto bukti pelaporan: update() */
    public function test_update_pelaporan_berhasil_mengganti_dan_menghapus_foto_bukti()
    {
        Storage::fake('public');
        $oldFile = UploadedFile::fake()->create('lama.jpg', 500, 'image/jpeg');
        $newFile = UploadedFile::fake()->create('baru.jpg', 500, 'image/jpeg');

        // Store first
        $this->actingAs($this->kelompokUser)->post(route('pelaporan.store'), [
            'kelompok_id'     => $this->kelompok->kelompok_id,
            'jadwal_id'       => $this->jadwal->jadwal_id,
            'jumlah_produksi' => [$this->subProduk->sub_produk_id => 100],
            'bukti_file'       => [$oldFile],
        ]);

        $laporan = Laporan::where('kelompok_id', $this->kelompok->kelompok_id)->first();
        $oldDokumen = $laporan->buktis()->first();

        // Update with new file and deleting old path
        $updateData = [
            'jumlah_produksi'      => [$this->subProduk->sub_produk_id => 100],
            'deleted_bukti_paths' => [$oldDokumen->file_path],
            'bukti_file'           => [$newFile],
            'bukti_keterangan'     => 'Bukti Baru Update',
        ];

        $response = $this->actingAs($this->kelompokUser)
                         ->put(route('pelaporan.update', $laporan->laporan_id), $updateData);

        $response->assertStatus(302);
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('dokumen_pelaporan', [
            'keterangan' => 'Bukti Baru Update',
        ]);
    }

    /** 9. Buka halaman riwayat (Sebagai Kelompok): riwayat() */
    public function test_riwayat_dapat_diakses_oleh_user_kelompok()
    {
        $response = $this->actingAs($this->kelompokUser)->get(route('kelompok.riwayat'));

        $response->assertStatus(200);
        $response->assertViewIs('kelompok.riwayat');
        $response->assertViewHas('pelaporans');
    }

    /** 10. Proteksi halaman riwayat (Bukan Kelompok): riwayat() */
    public function test_riwayat_ditolak_403_jika_diakses_bukan_kelompok()
    {
        $response = $this->actingAs($this->adminUser)->get(route('kelompok.riwayat'));

        $response->assertStatus(403);
    }
}
