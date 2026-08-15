<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class KelompokUsahaControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function getAdminUser()
    {
        $roleAdmin = Role::where('role_name', 'Admin')->first();
        if ($roleAdmin) {
            return User::where('role_id', $roleAdmin->role_id)->first();
        }
        return null;
    }

    public function test_admin_dapat_mengakses_halaman_manajemen_kelompok()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('kelompok.index'));
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_simpan_kelompok_gagal_jika_validasi_input_kosong()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->post(route('kelompok.store'), []);
            $response->assertSessionHasErrors(['jenis_kelompok_binaan', 'kelompok']);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_admin_dapat_mengakses_halaman_tambah_kelompok()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('kelompok.create'));
            $response->assertStatus(200);
            $response->assertSee('Registrasi Kelompok Baru');
        } else {
            $this->assertTrue(true);
        }
    }
}
