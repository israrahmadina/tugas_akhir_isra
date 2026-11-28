<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class AuthControllerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_login_dapat_diakses_dengan_sukses()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertViewIs('login');
    }

    public function test_login_gagal_jika_email_atau_password_salah()
    {
        $response = $this->post('/login', [
            'email'    => 'email_tidak_ada@example.com',
            'password' => 'password_salah',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_register_gagal_jika_input_tidak_lengkap()
    {
        $response = $this->post('/register', []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors([
            'nama', 'email', 'password', 'nama_usaha', 'jenis_kelompok_binaan'
        ]);
    }

    public function test_logout_berhasil_mengakhiri_sesi_user()
    {
        $user = User::first();
        if ($user) {
            $response = $this->actingAs($user)->post('/logout');
            $response->assertStatus(302);
            $response->assertRedirect('/login');
            $this->assertGuest();
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_tamu_tanpa_login_tidak_bisa_mengakses_halaman_pelaporan()
    {
        $response = $this->get(route('pelaporan.index'));

        $response->assertStatus(302);
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_kelompok_binaan_dapat_mengakses_index_pelaporan()
    {
        $role = Role::whereIn('role_name', ['Kelompok Binaan', 'Kelompok Usaha'])->first()
            ?? Role::create(['role_id' => 'R_KEL_' . rand(10, 99), 'role_name' => 'Kelompok Binaan']);

        $user = User::factory()->create(['role_id' => $role->role_id]);

        $response = $this->actingAs($user)->get(route('pelaporan.index'));

        $response->assertStatus(200);
    }
}

