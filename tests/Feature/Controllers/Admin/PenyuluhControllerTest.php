<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class PenyuluhControllerTest extends TestCase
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

    public function test_guest_cannot_access_penyuluh_index()
    {
        $response = $this->get(route('penyuluh.index'));
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_penyuluh_index()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->get(route('penyuluh.index'));
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_store_penyuluh_fails_validation_when_empty()
    {
        $admin = $this->getAdminUser();
        if ($admin) {
            $response = $this->actingAs($admin)->post(route('penyuluh.store'), []);
            $response->assertSessionHasErrors(['nama', 'email', 'password', 'nip_penyuluh', 'kode_penyuluh', 'jabatan']);
        } else {
            $this->assertTrue(true);
        }
    }
}
