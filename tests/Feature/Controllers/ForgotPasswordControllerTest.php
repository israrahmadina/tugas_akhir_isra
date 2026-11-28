<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ForgotPasswordControllerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_lupa_password_dapat_diakses()
    {
        $response = $this->get(route('forgot.password'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.forgot-password');
    }

    public function test_send_otp_gagal_jika_email_tidak_terdaftar()
    {
        $response = $this->post(route('forgot.password.post'), [
            'email' => 'tidakada@example.com',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('email');
    }

    public function test_show_otp_form_redirects_jika_tidak_ada_sesi_email()
    {
        $response = $this->get(route('forgot.otp'));
        $response->assertStatus(302);
        $response->assertRedirect(route('forgot.password'));
    }

    public function test_show_reset_form_redirects_jika_tidak_ada_sesi_verified()
    {
        $response = $this->get(route('forgot.reset'));
        $response->assertStatus(302);
        $response->assertRedirect(route('forgot.password'));
    }
}
