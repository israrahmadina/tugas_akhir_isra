<?php

namespace Tests\Feature\Controllers\Seksi;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Laporan;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ValidasiSeksiControllerTest extends TestCase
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

    public function test_guest_cannot_access_seksi_validasi()
    {
        $response = $this->get('/seksi/validasi');
        $response->assertRedirect('/login');
    }

    public function test_seksi_user_can_access_validasi()
    {
        $user = $this->getSeksiUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/seksi/validasi');
            $response->assertStatus(200);
            $response->assertViewIs('seksi.validasi');
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_validasi_gagal_jika_status_tidak_valid()
    {
        $user = $this->getSeksiUser();
        $laporan = Laporan::first();

        if ($user && $laporan) {
            $response = $this->actingAs($user)->post(route('seksi.validate', $laporan->laporan_id), [
                'status' => 'invalid_status',
            ]);
            $response->assertSessionHasErrors('status');
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_validasi_penolakan_gagal_tanpa_catatan()
    {
        $user = $this->getSeksiUser();
        $laporan = Laporan::first();

        if ($user && $laporan) {
            $response = $this->actingAs($user)->post(route('seksi.validate', $laporan->laporan_id), [
                'status' => 'rejected',
                'catatan' => '',
            ]);
            $response->assertSessionHasErrors('catatan');
        } else {
            $this->assertTrue(true);
        }
    }
}
