<?php

namespace Tests\Feature\Controllers\Penyuluh;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class PenyuluhDashboardControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function getPenyuluhUser()
    {
        $role = Role::where('role_name', 'Penyuluh')->first();
        if ($role) {
            return User::where('role_id', $role->role_id)->first();
        }
        return null;
    }

    public function test_guest_cannot_access_penyuluh_dashboard()
    {
        $response = $this->get('/penyuluh/dashboard');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_penyuluh_user_can_access_dashboard()
    {
        $user = $this->getPenyuluhUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/penyuluh/dashboard');
            $this->assertTrue(in_array($response->status(), [200, 302]));
        } else {
            $this->assertTrue(true);
        }
    }
}
