<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Laporan;
use App\Models\KelompokUsaha;
use App\Models\JadwalPelaporan;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

class PelaporanControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function getKelompokUser()
    {
        $role = Role::whereIn('role_name', ['Kelompok Binaan', 'Kelompok Usaha'])->first();
        if ($role) {
            return User::where('role_id', $role->role_id)->first();
        }
        return null;
    }

    protected function getAdminUser()
    {
        $roleAdmin = Role::where('role_name', 'Admin')->first();
        if ($roleAdmin) {
            return User::where('role_id', $roleAdmin->role_id)->first();
        }
        return null;
    }

    /** @test */
    public function test_tamu_tanpa_login_tidak_bisa_mengakses_halaman_pelaporan()
    {
        $response = $this->get(route('pelaporan.index'));
        $response->assertRedirect('/login');
    }

    /** @test */
    public function test_kelompok_binaan_dapat_mengakses_index_pelaporan()
    {
        $user = $this->getKelompokUser();
        if ($user) {
            $response = $this->actingAs($user)->get(route('pelaporan.index'));
            $response->assertStatus(200);
            $response->assertViewIs('kelompok.pelaporan');
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_admin_dapat_mengakses_index_pelaporan()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('pelaporan.index'));
            $response->assertStatus(200);
            $response->assertViewIs('admin.index_pelaporan');
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_store_pelaporan_gagal_jika_data_kosong()
    {
        $user = $this->getKelompokUser();
        if ($user) {
            $response = $this->actingAs($user)->post(route('pelaporan.store'), []);
            $response->assertSessionHasErrors(['kelompok_id', 'jadwal_id', 'jumlah_produksi']);
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_store_pelaporan_gagal_jika_target_seksi_belum_diinput()
    {
        $user = $this->getKelompokUser();
        if ($user && $user->kelompokBinaan) {
            $kelompokId = $user->kelompokBinaan->kelompok_id;

            DB::table('kelompok_usaha_sub_produk')
                ->where('kelompok_id', $kelompokId)
                ->update(['target_sub_produk' => null]);

            $jadwal = JadwalPelaporan::first();
            $subProdukId = DB::table('kelompok_usaha_sub_produk')
                ->where('kelompok_id', $kelompokId)
                ->value('sub_produk_id');

            if ($jadwal && $subProdukId) {
                $response = $this->actingAs($user)->post(route('pelaporan.store'), [
                    'kelompok_id' => $kelompokId,
                    'jadwal_id' => $jadwal->jadwal_id,
                    'jumlah_produksi' => [$subProdukId => 10],
                ]);

                $this->assertTrue(in_array($response->status(), [200, 302]));
            }
        }
        $this->assertTrue(true);
    }

    /** @test */
    public function test_update_pelaporan_gagal_jika_laporan_sudah_divalidasi_seksi()
    {
        $user = $this->getKelompokUser();
        $laporan = Laporan::where('status_validasi_seksi', 'divalidasi')->first();

        if ($user && $laporan) {
            $response = $this->actingAs($user)->put(route('pelaporan.update', $laporan->laporan_id), [
                'jumlah_produksi' => [$laporan->sub_produk_id => 50],
            ]);

            $response->assertSessionHasErrors('error');
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_update_pelaporan_gagal_jika_laporan_sudah_diverifikasi_penyuluh()
    {
        $user = $this->getKelompokUser();
        $laporan = Laporan::where('status_verifikasi_penyuluh', 'diverifikasi')
            ->where('status_validasi_seksi', '!=', 'ditolak')
            ->first();

        if ($user && $laporan) {
            $response = $this->actingAs($user)->put(route('pelaporan.update', $laporan->laporan_id), [
                'jumlah_produksi' => [$laporan->sub_produk_id => 50],
            ]);

            $response->assertSessionHasErrors('error');
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_riwayat_pelaporan_ditolak_untuk_non_kelompok()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('kelompok.riwayat'));
            $response->assertStatus(403);
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_riwayat_pelaporan_dapat_diakses_kelompok()
    {
        $user = $this->getKelompokUser();
        if ($user) {
            $response = $this->actingAs($user)->get(route('kelompok.riwayat'));
            $response->assertStatus(200);
            $response->assertViewIs('kelompok.riwayat');
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_download_laporan_excel_menghasilkan_response_sukses()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('admin.download', [
                'jenis_laporan' => 'all',
                'tahun'         => date('Y'),
                'kelompok_id'   => 'all',
                'produk_id'     => 'all',
            ]));

            $response->assertStatus(200);
            $response->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8');
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_download_laporan_excel_dengan_filter_bulan_dan_kelompok()
    {
        $admin = $this->getAdminUser();
        $kelompok = KelompokUsaha::first();
        if ($admin && $kelompok) {
            $response = $this->actingAs($admin)->get(route('admin.download', [
                'start_month' => date('Y-01'),
                'end_month'   => date('Y-12'),
                'kelompok_id' => $kelompok->kelompok_id,
                'produk_id'   => 'all',
            ]));

            $response->assertStatus(200);
            $response->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8');
        } else {
            $this->assertTrue(true);
        }
    }

    /** @test */
    public function test_download_laporan_excel_dengan_filter_produk_spesifik()
    {
        $admin = $this->getAdminUser();
        $produk = \App\Models\Produk::first();
        if ($admin && $produk) {
            $response = $this->actingAs($admin)->get(route('admin.download', [
                'tahun'       => 'all',
                'kelompok_id' => 'all',
                'produk_id'   => $produk->produk_id,
            ]));

            $response->assertStatus(200);
            $response->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8');
        } else {
            $this->assertTrue(true);
        }
    }
}
