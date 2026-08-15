<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;

class KomoditasControllerTest extends TestCase
{
    public function test_guest_cannot_access_komoditas_index()
    {
        $response = $this->get('/admin/komoditas');
        $response->assertRedirect('/login');
    }
}
