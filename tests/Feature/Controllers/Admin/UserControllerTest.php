<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;

class UserControllerTest extends TestCase
{
    public function test_guest_cannot_access_user_routes_without_auth()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }
}
