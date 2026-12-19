<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Cctv;
use App\Models\KabupatenKota;
use App\Models\User;
use App\Support\TokenMainStream;
use Database\Seeders\RoleSeeder;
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

    public function test_prop_cctv_menandai_punya_main_stream_tanpa_membocorkan_url(): void
    {
        Cctv::factory()->create(['urutan' => 1, 'url_main' => 'rtsp://u:s@contoh.test/101']);
        Cctv::factory()->create(['urutan' => 2]);

        $respons = $this->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $page) => $page
                ->where('cctv.0.punya_main_stream', true)
                ->where('cctv.1.punya_main_stream', false)
                ->missing('cctv.0.url_main'));
        $this->assertStringNotContainsString('contoh.test/101', $respons->getContent());
    }

    public function test_token_main_hanya_untuk_akun_pelaporan_yang_login_dan_cctv_bermain_stream(): void
    {
        $this->seed(RoleSeeder::class);
        $dgMain = Cctv::factory()->create(['urutan' => 1, 'url_main' => 'rtsp://u:s@contoh.test/101']);
        Cctv::factory()->create(['urutan' => 2]);

        $this->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $page) => $page->missing('cctv.0.token_main')->missing('cctv.1.token_main'));

        foreach (['admin-pelaporan', 'superadmin', 'operator-posko'] as $role) {
            $this->actingAs($this->akunPelaporan($role))->get('/dashboard-transportasi')
                ->assertInertia(fn (Assert $page) => $page
                    ->where('cctv.0.token_main', fn ($t) => is_string($t) && $t !== '')
                    ->missing('cctv.1.token_main'));
        }
    }

    public function test_akun_tanpa_peran_pelaporan_tidak_mendapat_token_main(): void
    {
        $this->seed(RoleSeeder::class);
        Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);

        $this->actingAs(User::factory()->create())->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $page) => $page->missing('cctv.0.token_main'));
    }

    public function test_read_main_ditolak_tanpa_token(): void
    {
        $cctv = Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);

        $this->otorisasi(['action' => 'read', 'path' => "cctv-{$cctv->id}-main", 'ip' => '203.0.113.9'])->assertUnauthorized();
        $this->otorisasi(['action' => 'read', 'path' => "cctv-{$cctv->id}-main", 'ip' => '203.0.113.9', 'query' => 'token='])->assertUnauthorized();
    }

    public function test_read_main_diizinkan_dengan_token_sah(): void
    {
        $cctv = Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);

        $this->otorisasi(['action' => 'read', 'path' => "cctv-{$cctv->id}-main", 'ip' => '203.0.113.9', 'query' => 'token='.urlencode(TokenMainStream::buat($cctv))])
            ->assertOk();
    }

    public function test_token_dari_dashboard_dipakai_langsung_di_relay(): void
    {
        $this->seed(RoleSeeder::class);
        $cctv = Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);
        $token = null;
        $this->actingAs($this->akunPelaporan('admin-pelaporan'))->get('/dashboard-transportasi')
            ->assertInertia(function (Assert $page) use (&$token) {
                $token = $page->toArray()['props']['cctv'][0]['token_main'];
            });

        $this->otorisasi(['action' => 'read', 'path' => "cctv-{$cctv->id}-main", 'ip' => '203.0.113.9', 'query' => 'token='.urlencode($token)])
            ->assertOk();
    }

    public function test_read_main_ditolak_dengan_token_kedaluwarsa(): void
    {
        $cctv = Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);
        $token = TokenMainStream::buat($cctv);

        $this->travel(3)->hours();

        $this->otorisasi(['action' => 'read', 'path' => "cctv-{$cctv->id}-main", 'ip' => '203.0.113.9', 'query' => 'token='.urlencode($token)])
            ->assertUnauthorized();
    }

    public function test_read_main_ditolak_dengan_token_dirusak_atau_dari_cctv_lain(): void
    {
        $cctv = Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);
        $lain = Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/201']);
        $path = "cctv-{$cctv->id}-main";

        $rusak = TokenMainStream::buat($cctv);
        $rusak = substr($rusak, 0, -1).(str_ends_with($rusak, 'a') ? 'b' : 'a');

        foreach ([$rusak, 'sampah', TokenMainStream::buat($lain)] as $token) {
            $this->otorisasi(['action' => 'read', 'path' => $path, 'ip' => '203.0.113.9', 'query' => 'token='.urlencode($token)])->assertUnauthorized();
        }
    }

    public function test_read_main_ditolak_bila_cctv_nonaktif_atau_tanpa_main_stream(): void
    {
        $mati = Cctv::factory()->nonaktif()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);
        $tanpa = Cctv::factory()->create();

        foreach ([$mati, $tanpa] as $cctv) {
            $this->otorisasi(['action' => 'read', 'path' => "cctv-{$cctv->id}-main", 'ip' => '203.0.113.9', 'query' => 'token='.urlencode(TokenMainStream::buat($cctv))])
                ->assertUnauthorized();
        }
    }

    public function test_token_sub_stream_tidak_dibutuhkan_dan_token_main_tidak_membuka_path_lain(): void
    {
        $cctv = Cctv::factory()->create(['url_main' => 'rtsp://u:s@contoh.test/101']);

        $this->otorisasi(['action' => 'read', 'path' => "cctv-{$cctv->id}-main-x", 'ip' => '203.0.113.9', 'query' => 'token='.urlencode(TokenMainStream::buat($cctv))])
            ->assertUnauthorized();
    }

    private function akunPelaporan(string $role): User
    {
        $user = User::factory()->create([
            'username' => $role.'-uji',
            'email' => $role.'@uji.test',
            'kabupaten_kota_id' => $role === 'operator-posko' ? KabupatenKota::where('kode', '62.71')->value('id') : null,
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function otorisasi(array $isi, string $pemanggil = '127.0.0.1')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $pemanggil])->postJson(self::RUTE_OTORISASI, $isi);
    }
}
