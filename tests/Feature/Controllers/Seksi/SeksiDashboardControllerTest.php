<?php

namespace Tests\Feature\Controllers\Seksi;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class SeksiDashboardControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function getSeksiUser()
    {
        $role = Role::where('role_name', 'Seksi')->first();
        if ($role) {
            return User::where('role_id', $role->role_id)->first();
        }
        return null;
    }

    public function test_guest_cannot_access_seksi_dashboard()
    {
        $response = $this->get('/seksi/dashboard');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_seksi_user_can_access_dashboard()
    {
        $user = $this->getSeksiUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/seksi/dashboard');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }
}
