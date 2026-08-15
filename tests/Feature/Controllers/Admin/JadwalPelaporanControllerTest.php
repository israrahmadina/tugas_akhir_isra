<?php

namespace Tests\Feature\Controllers\Admin;

use Tests\TestCase;

class JadwalPelaporanControllerTest extends TestCase
{
    public function test_guest_cannot_access_jadwal_pelaporan_index()
    {
        $response = $this->get('/seksi/jadwal');
        $response->assertRedirect('/login');
    }
}
