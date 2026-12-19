<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Cctv;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardCctvTest extends TestCase
{
    use RefreshDatabase;

    private const RUTE_OTORISASI = '/internal/relay/otorisasi';

    public function test_prop_cctv_hanya_berisi_cctv_aktif_terurut_tanpa_url(): void
    {
        Cctv::factory()->create(['nama' => 'Zebra', 'urutan' => 2]);
        $b = Cctv::factory()->create(['nama' => 'Beta', 'urutan' => 1]);
        $a = Cctv::factory()->create(['nama' => 'Alfa', 'urutan' => 1]);
        Cctv::factory()->nonaktif()->create(['nama' => 'Mati', 'urutan' => 0]);

        $this->get('/dashboard-transportasi')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('cctv', 3)
                ->where('cctv.0.id', $a->id)
                ->where('cctv.1.id', $b->id)
                ->where('cctv.2.nama', 'Zebra')
                ->has('cctv.0', fn (Assert $c) => $c
                    ->where('nama', 'Alfa')
                    ->where('latitude', -2.21)
                    ->where('longitude', 113.92)
                    ->where('transcode_h264', false)
                    ->etc())
                ->missing('cctv.0.url_sub')
                ->missing('cctv.0.ringkasan'));
    }

    public function test_prop_cctv_membawa_flag_transcode(): void
    {
        Cctv::factory()->create(['transcode_h264' => true]);

        $this->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $page) => $page->where('cctv.0.transcode_h264', true));
    }

    public function test_prop_cctv_tidak_bergantung_pada_filter(): void
    {
        Cctv::factory()->count(2)->create();

        $this->get('/dashboard-transportasi?moda=darat&dari=2020-01-01&sampai=2020-01-02')
            ->assertInertia(fn (Assert $page) => $page->has('cctv', 2));
    }

    public function test_prop_cctv_kosong_bila_belum_ada_cctv_aktif(): void
    {
        Cctv::factory()->nonaktif()->create();

        $this->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $page) => $page->has('cctv', 0));
    }

    public function test_alamat_dasar_relay_dikirim_dari_konfigurasi(): void
    {
        config(['services.relay_cctv.base_url' => '/relay']);

        $this->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $page) => $page->where('relayUrl', '/relay'));
    }

    public function test_read_cctv_aktif_diizinkan(): void
    {
        $cctv = Cctv::factory()->create();

        $this->otorisasi(['action' => 'read', 'path' => 'cctv-'.$cctv->id, 'ip' => '203.0.113.9'])
            ->assertOk();
    }

    public function test_read_cctv_nonaktif_ditolak(): void
    {
        $cctv = Cctv::factory()->nonaktif()->create();

        $this->otorisasi(['action' => 'read', 'path' => 'cctv-'.$cctv->id, 'ip' => '203.0.113.9'])
            ->assertUnauthorized();
    }

    public function test_read_path_yang_bukan_cctv_atau_tidak_ada_ditolak(): void
    {
        $this->otorisasi(['action' => 'read', 'path' => 'cctv-99999', 'ip' => '203.0.113.9'])->assertUnauthorized();
        $this->otorisasi(['action' => 'read', 'path' => 'lain', 'ip' => '203.0.113.9'])->assertUnauthorized();
        $this->otorisasi(['action' => 'read', 'path' => 'cctv-1x', 'ip' => '203.0.113.9'])->assertUnauthorized();
    }

    public function test_publish_dari_ip_luar_ditolak_dan_dari_localhost_diizinkan(): void
    {
        $cctv = Cctv::factory()->create();

        $this->otorisasi(['action' => 'publish', 'path' => 'cctv-'.$cctv->id, 'ip' => '203.0.113.9'])->assertUnauthorized();
        $this->otorisasi(['action' => 'publish', 'path' => 'cctv-'.$cctv->id, 'ip' => '127.0.0.1'])->assertOk();
    }

    public function test_api_hanya_diizinkan_dari_localhost(): void
    {
        $this->otorisasi(['action' => 'api', 'path' => '', 'ip' => '203.0.113.9'])->assertUnauthorized();
        $this->otorisasi(['action' => 'api', 'path' => '', 'ip' => '127.0.0.1'])->assertOk();
    }

    public function test_aksi_lain_ditolak_walau_dari_localhost(): void
    {
        $this->otorisasi(['action' => 'playback', 'path' => 'cctv-1', 'ip' => '127.0.0.1'])->assertUnauthorized();
        $this->otorisasi(['path' => 'cctv-1', 'ip' => '127.0.0.1'])->assertUnauthorized();
    }

    public function test_pemanggil_selain_localhost_ditolak(): void
    {
        $cctv = Cctv::factory()->create();

        $this->otorisasi(['action' => 'read', 'path' => 'cctv-'.$cctv->id, 'ip' => '127.0.0.1'], '203.0.113.9')
            ->assertForbidden();
    }

    private function otorisasi(array $isi, string $pemanggil = '127.0.0.1')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $pemanggil])->postJson(self::RUTE_OTORISASI, $isi);
    }
}
