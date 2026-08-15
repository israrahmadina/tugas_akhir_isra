<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_admin_dashboard_loads_with_correct_data(): void
    {
        $admin = User::whereHas('role', function($q) {
            $q->where('role_name', 'Admin');
        })->first();

        $response = $this->actingAs($admin)
            ->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('allValidReports');
        $response->assertViewHas('registeredProducts');
        $response->assertViewHas('availableYears');
    }

    public function test_kphl_dashboard_loads_with_correct_data(): void
    {
        $kphl = User::whereHas('role', function($q) {
            $q->where('role_name', 'Kepala KPHL');
        })->first();

        $response = $this->actingAs($kphl)
            ->get('/kphl/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('laporanPerProduk');
        $response->assertViewHas('availableYears');
    }

    public function test_lembaga_dashboard_loads_with_correct_data(): void
    {
        $lembaga = User::whereHas('role', function($q) {
            $q->where('role_name', 'Lembaga');
        })->first();

        $response = $this->actingAs($lembaga)
            ->get('/lembaga/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('allValidReports');
        $response->assertViewHas('registeredProducts');
        $response->assertViewHas('availableYears');
    }
}
