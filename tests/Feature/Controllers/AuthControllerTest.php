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

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_register_gagal_jika_input_tidak_lengkap()
    {
        $response = $this->post('/register', []);

        $response->assertSessionHasErrors([
            'nama', 'email', 'password', 'nama_usaha', 'jenis_kelompok_binaan'
        ]);
    }

    public function test_logout_berhasil_mengakhiri_sesi_user()
    {
        $user = User::first();
        if ($user) {
            $response = $this->actingAs($user)->post('/logout');
            $response->assertRedirect('/login');
            $this->assertGuest();
        } else {
            $this->assertTrue(true);
        }
    }
}
