<?php

namespace Tests\Feature\Pelaporan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTransportasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_publik_bisa_membuka_dashboard_tanpa_login(): void
    {
        $this->get('/dashboard-transportasi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Dashboard/Index'));
    }

    public function test_dashboard_berada_di_bawah_block_ip_dan_throttle_publik(): void
    {
        $middleware = app('router')->getRoutes()->getByName('dashboard.transportasi')->gatherMiddleware();

        $this->assertContains('block.ip', $middleware);
        $this->assertContains('throttle:public', $middleware);
    }

    public function test_halaman_publik_lama_tetap_tampil(): void
    {
        $this->get('/')->assertOk();
    }
}
