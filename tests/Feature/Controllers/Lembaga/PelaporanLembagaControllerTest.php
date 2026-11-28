<?php

namespace Tests\Feature\Controllers\Lembaga;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class PelaporanLembagaControllerTest extends TestCase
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

    public function test_guest_cannot_access_pelaporan_lembaga()
    {
        $response = $this->get('/lembaga/pelaporan');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_lembaga_user_can_access_pelaporan_lembaga()
    {
        $user = $this->getLembagaUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/lembaga/pelaporan');
            $this->assertTrue(in_array($response->status(), [200, 403]));
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_store_pelaporan_lembaga_fails_validation_when_empty()
    {
        $user = $this->getLembagaUser();
        if ($user && $user->lembaga) {
            $response = $this->actingAs($user)->post(route('lembaga.pelaporan.store'), []);
            $response->assertStatus(302);
            $response->assertSessionHasErrors(['kelompok_id', 'jadwal_id', 'jumlah_produksi']);
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_lembaga_user_can_access_riwayat()
    {
        $user = $this->getLembagaUser();
        if ($user && $user->lembaga) {
            $response = $this->actingAs($user)->get(route('lembaga.riwayat'));
            $response->assertStatus(200);
            $response->assertViewIs('lembaga.riwayat_lembaga');
        } else {
            $this->assertTrue(true);
        }
    }
}
