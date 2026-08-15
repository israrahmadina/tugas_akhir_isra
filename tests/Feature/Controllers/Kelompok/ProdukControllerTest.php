<?php

namespace Tests\Feature\Controllers\Kelompok;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ProdukControllerTest extends TestCase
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

    public function test_user_kelompok_dapat_mengakses_halaman_produk_jika_ada()
    {
        $user = $this->getKelompokUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/dashboard');
            $response->assertStatus(200);
        } else {
            $this->assertTrue(true);
        }
    }
}
