<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class CatalogControllerTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_katalog_publik_dapat_diakses_bebas()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}
