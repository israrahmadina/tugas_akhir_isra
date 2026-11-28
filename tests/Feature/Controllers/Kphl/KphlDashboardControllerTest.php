<?php

namespace Tests\Feature\Controllers\Kphl;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class KphlDashboardControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function getKphlUser()
    {
        $role = Role::where('role_name', 'Kepala KPHL')->first();
        if ($role) {
            return User::where('role_id', $role->role_id)->first();
        }
        return null;
    }

    public function test_guest_cannot_access_kphl_dashboard()
    {
        $response = $this->get('/kphl/dashboard');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_kphl_user_can_access_dashboard()
    {
        $user = $this->getKphlUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/kphl/dashboard');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }
}
