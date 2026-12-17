<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    /** Username berbeda tiap kali, supaya hanya batas per IP yang kena. */
    private function cobaLogin(int $n): \Illuminate\Testing\TestResponse
    {
        return $this->post('/login-pelaporan', ['username' => "pengguna{$n}", 'password' => 'salah']);
    }

    public function test_login_dibatasi_15_per_menit_per_ip_dan_pelanggaran_dicatat(): void
    {
        foreach (range(1, 15) as $n) {
            $this->cobaLogin($n)->assertStatus(302);
        }

        $this->cobaLogin(16)->assertStatus(429);

        $this->assertDatabaseHas('rate_limit_logs', ['type' => 'login']);
    }

    public function test_login_dibatasi_5_per_menit_per_username(): void
    {
        foreach (range(1, 5) as $_) {
            $this->post('/login-pelaporan', ['username' => 'sama', 'password' => 'salah'])->assertStatus(302);
        }

        $this->post('/login-pelaporan', ['username' => 'sama', 'password' => 'salah'])->assertStatus(429);
    }

    public function test_ip_diblokir_setelah_10_pelanggaran_dan_mendapat_halaman_blokir(): void
    {
        foreach (range(1, 15) as $n) {
            $this->cobaLogin($n);
        }
        foreach (range(16, 26) as $n) {
            $this->cobaLogin($n)->assertStatus(429);
        }

        $this->assertTrue(DB::table('rate_limit_logs')->whereNotNull('blocked_until')->exists());

        $this->get('/login-pelaporan')
            ->assertStatus(429)
            ->assertSee('Akses Diblokir Sementara');
    }
}
