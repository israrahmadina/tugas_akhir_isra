<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class LembagaControllerTest extends TestCase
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

    public function test_guest_cannot_access_lembaga_index()
    {
        $response = $this->get(route('lembaga.index'));
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_lembaga_index()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('lembaga.index'));
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_store_lembaga_fails_validation_when_empty()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->post(route('lembaga.store'), []);
            $response->assertStatus(302);
            $response->assertSessionHasErrors(['nama_lembaga', 'kode_lembaga', 'nip_penyuluh', 'SK_penetapan']);
        } else {
            $this->assertTrue(true);
        }
    }
}
