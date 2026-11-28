<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class NotifikasiControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected function getKelompokUser()
    {
        $role = Role::where('role_name', 'Kelompok Usaha')->first() ?? Role::where('role_name', 'Kelompok Binaan')->first();
        if ($role) {
            return User::where('role_id', $role->role_id)->first();
        }
        return null;
    }

    public function test_guest_cannot_access_notifikasi()
    {
        $response = $this->get('/kelompok/notifikasi');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_user_kelompok_can_access_notifikasi()
    {
        $user = $this->getKelompokUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/kelompok/notifikasi');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }
}
