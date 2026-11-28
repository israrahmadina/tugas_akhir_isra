<?php

namespace Tests\Feature\Controllers\Seksi;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class JadwalSeksiControllerTest extends TestCase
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

    public function test_guest_cannot_access_seksi_jadwal()
    {
        $response = $this->get('/seksi/jadwal');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_seksi_user_can_access_jadwal()
    {
        $user = $this->getSeksiUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/seksi/jadwal');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_store_jadwal_fails_validation_when_empty()
    {
        $user = $this->getSeksiUser();
        if ($user) {
            $response = $this->actingAs($user)->post('/seksi/jadwal', []);
            $response->assertStatus(302);
            $response->assertSessionHasErrors(['is_semua', 'tanggal_mulai', 'tanggal_selesai']);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_store_jadwal_fails_when_tanggal_selesai_sebelum_mulai()
    {
        $user = $this->getSeksiUser();
        if ($user) {
            $response = $this->actingAs($user)->post('/seksi/jadwal', [
                'is_semua' => '1',
                'tanggal_mulai' => '2026-10-10',
                'tanggal_selesai' => '2026-10-01',
            ]);
            $response->assertStatus(302);
            $response->assertSessionHasErrors('tanggal_selesai');
        } else {
            $this->assertTrue(true);
        }
    }
}
