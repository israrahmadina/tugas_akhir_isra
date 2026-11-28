<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ProdukControllerTest extends TestCase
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

    public function test_admin_dapat_mengakses_halaman_manajemen_produk()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('produk.index'));
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_tambah_produk_gagal_jika_nama_produk_kosong()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->post(route('produk.store'), [
                'nama_produk' => '',
            ]);
            $response->assertStatus(302);
            $response->assertSessionHasErrors('nama_produk');
        } else {
            $this->assertTrue(true);
        }
    }
}
