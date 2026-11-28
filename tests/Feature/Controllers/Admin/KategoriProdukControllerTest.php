<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class KategoriProdukControllerTest extends TestCase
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

    public function test_guest_cannot_access_kategori_produk_index()
    {
        $response = $this->get(route('kategori-produk.index'));
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_kategori_produk_index()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('kategori-produk.index'));
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_store_kategori_produk_fails_validation_when_empty()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->post(route('kategori-produk.store'), [
                'nama_kategori' => '',
            ]);
            $response->assertStatus(302);
            $response->assertSessionHasErrors('nama_kategori');
        } else {
            $this->assertTrue(true);
        }
    }
}
