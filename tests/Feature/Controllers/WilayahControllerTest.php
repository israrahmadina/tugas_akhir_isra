<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;

class WilayahControllerTest extends TestCase
{
    public function test_endpoint_api_provinsi_mengembalikan_response_json()
    {
        $response = $this->get('/wilayah/provinsi');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json');
    }

    public function test_endpoint_api_kabupaten_mengembalikan_response_json()
    {
        $response = $this->get('/wilayah/kabupaten/13');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json');
    }
}
