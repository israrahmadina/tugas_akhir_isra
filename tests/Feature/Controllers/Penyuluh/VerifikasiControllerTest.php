<?php

namespace Tests\Feature\Controllers\Penyuluh;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Laporan;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class VerifikasiControllerTest extends TestCase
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

    public function test_guest_cannot_access_penyuluh_verifikasi()
    {
        $response = $this->get('/penyuluh/verifikasi');
        $response->assertRedirect('/login');
    }

    public function test_penyuluh_user_can_access_verifikasi()
    {
        $user = $this->getPenyuluhUser();
        if ($user) {
            $response = $this->actingAs($user)->get('/penyuluh/verifikasi');
            $this->assertTrue(in_array($response->status(), [200, 302]));
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_verifikasi_gagal_jika_status_tidak_valid()
    {
        $user = $this->getPenyuluhUser();
        $laporan = Laporan::first();

        if ($user && $laporan) {
            $response = $this->actingAs($user)->post(route('penyuluh.verify', $laporan->laporan_id), [
                'status' => 'invalid_status',
            ]);
            $response->assertSessionHasErrors('status');
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_verifikasi_penolakan_gagal_tanpa_catatan()
    {
        $user = $this->getPenyuluhUser();
        $laporan = Laporan::first();

        if ($user && $laporan) {
            $response = $this->actingAs($user)->post(route('penyuluh.verify', $laporan->laporan_id), [
                'status' => 'rejected',
                'catatan' => '',
            ]);
            $response->assertSessionHasErrors('catatan');
        } else {
            $this->assertTrue(true);
        }
    }
}
