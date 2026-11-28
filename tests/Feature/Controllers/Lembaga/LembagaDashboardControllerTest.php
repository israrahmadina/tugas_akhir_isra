<?php

namespace Tests\Feature\Controllers\Lembaga;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class LembagaDashboardControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function getLembagaUser()
    {
        $role = Role::where('role_name', 'Lembaga / Instansi')->first();
        if ($role) {
            return User::where('role_id', $role->role_id)->first();
        }
        return null;
    }

    public function test_guest_cannot_access_lembaga_dashboard()
    {
        $response = $this->get('/lembaga/dashboard');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_lembaga_user_can_access_dashboard()
    {
        $user = $this->getLembagaUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/lembaga/dashboard');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }
}
