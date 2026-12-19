<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Cctv;
use App\Models\KabupatenKota;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CctvTest extends TestCase
{
    use RefreshDatabase;

    private const URL_PALSU = 'rtsp://user:p@ss@contoh.test:554/Streaming/Channels/102';

    private const URL_RAPI = 'rtsp://user:p%40ss@contoh.test:554/Streaming/Channels/102';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        config(['services.relay_cctv.api_url' => 'http://relay.test:9997']);
    }

    private function akun(string $role): User
    {
        $user = User::factory()->create([
            'username' => $role.'-uji',
            'email' => $role.'@uji.test',
            'simpul_id' => $role === 'operator-simpul' ? Simpul::factory()->create()->id : null,
            'kabupaten_kota_id' => $role === 'operator-posko' ? KabupatenKota::where('kode', '62.71')->value('id') : null,
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'nama' => 'Simpang Contoh',
            'latitude' => '-2.210000',
            'longitude' => '113.920000',
            'url_sub' => self::URL_PALSU,
            'urutan' => 5,
        ], $override);
    }

    private function relayOk(): void
    {
        Http::fake(['relay.test:9997/*' => Http::response([], 200)]);
    }

    private function dikirim(string $akhiran): array
    {
        return Http::recorded()
            ->filter(fn ($pair) => str_ends_with($pair[0]->url(), $akhiran))
            ->map(fn ($pair) => $pair[0])
            ->values()
            ->all();
    }

    public function test_operator_ditolak_dan_tamu_dialihkan(): void
    {
        $cctv = Cctv::factory()->create();
        $endpoints = [
            ['get', '/pelaporan/cctv'],
            ['post', '/pelaporan/cctv'],
            ['put', "/pelaporan/cctv/{$cctv->id}"],
            ['patch', "/pelaporan/cctv/{$cctv->id}/nonaktifkan"],
            ['patch', "/pelaporan/cctv/{$cctv->id}/aktifkan"],
        ];

        foreach (['operator-simpul', 'operator-posko'] as $role) {
            $user = $this->akun($role);
            foreach ($endpoints as [$method, $url]) {
                $this->actingAs($user)->$method($url, $this->data())->assertForbidden();
            }
        }

        auth()->logout();
        foreach ($endpoints as [$method, $url]) {
            $this->$method($url, $this->data())->assertRedirect(route('pelaporan.login'));
        }
        Http::assertNothingSent();
        $this->assertDatabaseCount('cctvs', 1);
    }

    public function test_admin_pelaporan_dan_superadmin_menambah_cctv_dan_relay_menerima_add(): void
    {
        $this->relayOk();

        foreach (['admin-pelaporan' => 'Simpang A', 'superadmin' => 'Simpang B'] as $role => $nama) {
            $this->actingAs($this->akun($role))
                ->post('/pelaporan/cctv', $this->data(['nama' => $nama]))
                ->assertRedirect(route('pelaporan.cctv.index'))
                ->assertSessionHas('success')
                ->assertSessionMissing('warning');
        }

        $cctv = Cctv::where('nama', 'Simpang A')->firstOrFail();
        $add = $this->dikirim("/v3/config/paths/add/cctv-{$cctv->id}");
        $this->assertCount(1, $add);
        $this->assertSame('POST', $add[0]->method());
        $this->assertSame([
            'source' => self::URL_RAPI,
            'sourceOnDemand' => true,
            'rtspTransport' => 'tcp',
        ], $add[0]->data());
    }

    public function test_url_disimpan_terenkripsi_dan_password_dengan_at_dirapikan(): void
    {
        $this->relayOk();

        $this->actingAs($this->akun('admin-pelaporan'))->post('/pelaporan/cctv', $this->data());

        $mentah = DB::table('cctvs')->value('url_sub');
        $this->assertNotSame(self::URL_PALSU, $mentah);
        $this->assertNotSame(self::URL_RAPI, $mentah);
        $this->assertStringNotContainsString('contoh.test', $mentah);
        $this->assertSame(self::URL_RAPI, Cctv::first()->url_sub);
    }

    public function test_url_yang_sudah_di_encode_tidak_di_encode_dua_kali(): void
    {
        $this->relayOk();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data(['url_sub' => self::URL_RAPI]));

        $this->assertSame(self::URL_RAPI, Cctv::first()->url_sub);
    }

    public function test_validasi_cctv(): void
    {
        $this->relayOk();
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/cctv', [])->assertSessionHasErrors(['nama', 'latitude', 'longitude', 'url_sub']);
        $this->post('/pelaporan/cctv', $this->data(['latitude' => '-2.2', 'longitude' => '']))->assertSessionHasErrors('longitude');
        $this->post('/pelaporan/cctv', $this->data(['latitude' => '-7.25', 'longitude' => '120.75']))
            ->assertSessionHasErrors(['latitude', 'longitude']);
        $this->post('/pelaporan/cctv', $this->data(['url_sub' => 'http://contoh.test/stream']))->assertSessionHasErrors('url_sub');
        $this->post('/pelaporan/cctv', $this->data(['urutan' => 'abc']))->assertSessionHasErrors('urutan');

        $this->assertDatabaseCount('cctvs', 0);
        Http::assertNothingSent();
    }

    public function test_urutan_kosong_diisi_di_urutan_terakhir(): void
    {
        $this->relayOk();
        Cctv::factory()->create(['urutan' => 7]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data(['urutan' => '']))
            ->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('cctvs', ['nama' => 'Simpang Contoh', 'urutan' => 8]);
    }

    public function test_url_tidak_pernah_muncul_di_prop_inertia_dan_ringkasan_tersamar(): void
    {
        Cctv::factory()->create(['nama' => 'Kedua', 'urutan' => 2, 'url_sub' => self::URL_RAPI]);
        Cctv::factory()->nonaktif()->create(['nama' => 'Pertama', 'urutan' => 1, 'url_sub' => self::URL_RAPI]);

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $respons = $this->actingAs($this->akun($role))
                ->get('/pelaporan/cctv')
                ->assertOk()
                ->assertInertia(fn (Assert $p) => $p
                    ->component('Cctv/Index')
                    ->has('cctvs', 2)
                    ->where('cctvs.0.nama', 'Pertama')
                    ->where('cctvs.0.is_active', false)
                    ->where('cctvs.1.ringkasan', 'contoh.test:554/Streaming/Channels/102')
                    ->where('urutanBerikutnya', 3));

            $isi = $respons->getContent();
            foreach (['rtsp://', 'p%40ss', 'p@ss', 'user:', 'url_sub'] as $rahasia) {
                $this->assertStringNotContainsString($rahasia, $isi);
            }
        }
    }

    public function test_ubah_dengan_url_kosong_mempertahankan_url_lama_dan_mendaftarkan_replace(): void
    {
        Http::fake([
            '*/add/*' => Http::response(['error' => 'path already exists'], 400),
            '*/replace/*' => Http::response([], 200),
        ]);
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI, 'nama' => 'Lama']);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/cctv/{$cctv->id}", $this->data(['nama' => 'Baru', 'url_sub' => '']))
            ->assertRedirect(route('pelaporan.cctv.index'))
            ->assertSessionMissing('warning');

        $cctv->refresh();
        $this->assertSame('Baru', $cctv->nama);
        $this->assertSame(self::URL_RAPI, $cctv->url_sub);

        $replace = $this->dikirim("/v3/config/paths/replace/cctv-{$cctv->id}");
        $this->assertCount(1, $replace);
        $this->assertSame(self::URL_RAPI, $replace[0]->data()['source']);
    }

    public function test_ubah_dengan_url_baru_mengganti_url(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/cctv/{$cctv->id}", $this->data(['url_sub' => 'rtsp://lain:rahasia@baru.test/ch2']))
            ->assertSessionDoesntHaveErrors();

        $this->assertSame('rtsp://lain:rahasia@baru.test/ch2', $cctv->fresh()->url_sub);
    }

    public function test_ubah_dengan_url_bukan_rtsp_ditolak(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/cctv/{$cctv->id}", $this->data(['url_sub' => 'ftp://x']))
            ->assertSessionHasErrors('url_sub');
        $this->assertSame(self::URL_RAPI, $cctv->fresh()->url_sub);
    }

    public function test_nonaktifkan_mengirim_delete_dan_aktifkan_mendaftarkan_lagi(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI]);
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->patch("/pelaporan/cctv/{$cctv->id}/nonaktifkan")
            ->assertRedirect(route('pelaporan.cctv.index'))
            ->assertSessionMissing('warning');
        $this->assertFalse($cctv->fresh()->is_active);
        $hapus = $this->dikirim("/v3/config/paths/delete/cctv-{$cctv->id}");
        $this->assertCount(1, $hapus);
        $this->assertSame('DELETE', $hapus[0]->method());

        $this->actingAs($admin)->patch("/pelaporan/cctv/{$cctv->id}/aktifkan")->assertSessionMissing('warning');
        $this->assertTrue($cctv->fresh()->is_active);
        $this->assertCount(1, $this->dikirim("/v3/config/paths/add/cctv-{$cctv->id}"));
    }

    public function test_cctv_nonaktif_tidak_didaftarkan_saat_diubah(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->nonaktif()->create();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/cctv/{$cctv->id}", $this->data());

        Http::assertNothingSent();
    }

    public function test_nonaktifkan_ketika_path_tidak_ada_di_relay_dianggap_berhasil(): void
    {
        Http::fake(['*' => Http::response(['error' => 'path not found'], 404)]);
        $cctv = Cctv::factory()->create();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->patch("/pelaporan/cctv/{$cctv->id}/nonaktifkan")
            ->assertSessionMissing('warning');
    }

    public function test_relay_gagal_dihubungi_data_tetap_tersimpan_dan_admin_diberi_peringatan(): void
    {
        Http::fake(fn (Request $r) => throw new ConnectionException('Connection refused'));
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->post('/pelaporan/cctv', $this->data())
            ->assertRedirect(route('pelaporan.cctv.index'))
            ->assertSessionHas('success')
            ->assertSessionHas('warning');
        $this->assertDatabaseHas('cctvs', ['nama' => 'Simpang Contoh']);

        $cctv = Cctv::first();
        $this->actingAs($admin)->patch("/pelaporan/cctv/{$cctv->id}/nonaktifkan")->assertSessionHas('warning');
        $this->assertFalse($cctv->fresh()->is_active);
    }

    public function test_relay_membalas_error_server_juga_memunculkan_peringatan(): void
    {
        Http::fake(['*' => Http::response('boom', 500)]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data())
            ->assertSessionHas('warning');
        $this->assertDatabaseCount('cctvs', 1);
    }

    public function test_transcode_menyala_mendaftarkan_run_on_demand_tanpa_source(): void
    {
        $this->relayOk();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data(['transcode_h264' => true]))
            ->assertSessionMissing('warning');

        $cctv = Cctv::firstOrFail();
        $this->assertTrue($cctv->transcode_h264);
        $add = $this->dikirim("/v3/config/paths/add/cctv-{$cctv->id}");
        $this->assertCount(1, $add);
        $kirim = $add[0]->data();
        $this->assertArrayNotHasKey('source', $kirim);
        $this->assertTrue($kirim['runOnDemandRestart']);
        $this->assertSame('10s', $kirim['runOnDemandCloseAfter']);
        $this->assertStringStartsWith('ffmpeg -hide_banner -loglevel error -rtsp_transport tcp -i ', $kirim['runOnDemand']);
        $this->assertStringContainsString(escapeshellarg(self::URL_RAPI), $kirim['runOnDemand']);
        $this->assertStringContainsString('-c:v libx264 -preset veryfast -tune zerolatency -profile:v baseline -pix_fmt yuv420p', $kirim['runOnDemand']);
        $this->assertStringEndsWith('-f rtsp rtsp://127.0.0.1:$RTSP_PORT/$MTX_PATH', $kirim['runOnDemand']);
    }

    public function test_transcode_mati_menghasilkan_source(): void
    {
        $this->relayOk();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data(['transcode_h264' => false]));

        $cctv = Cctv::firstOrFail();
        $this->assertFalse($cctv->transcode_h264);
        $kirim = $this->dikirim("/v3/config/paths/add/cctv-{$cctv->id}")[0]->data();
        $this->assertSame(self::URL_RAPI, $kirim['source']);
        $this->assertArrayNotHasKey('runOnDemand', $kirim);
    }

    public function test_mengubah_switch_transcode_mengirim_replace(): void
    {
        Http::fake([
            '*/add/*' => Http::response(['error' => 'path already exists'], 400),
            '*/replace/*' => Http::response([], 200),
        ]);
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/cctv/{$cctv->id}", $this->data(['url_sub' => '', 'transcode_h264' => true]))
            ->assertSessionMissing('warning');

        $this->assertTrue($cctv->fresh()->transcode_h264);
        $replace = $this->dikirim("/v3/config/paths/replace/cctv-{$cctv->id}");
        $this->assertCount(1, $replace);
        $this->assertArrayNotHasKey('source', $replace[0]->data());
        $this->assertStringContainsString(escapeshellarg(self::URL_RAPI), $replace[0]->data()['runOnDemand']);
    }

    public function test_url_di_perintah_ffmpeg_di_escape_untuk_shell(): void
    {
        $this->relayOk();
        $url = "rtsp://u:a'b\$(x)@contoh.test/ch";

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data(['url_sub' => $url, 'transcode_h264' => true]));

        $cctv = Cctv::firstOrFail();
        $perintah = $this->dikirim("/v3/config/paths/add/cctv-{$cctv->id}")[0]->data()['runOnDemand'];
        $this->assertStringContainsString(escapeshellarg($cctv->url_sub), $perintah);
    }

    public function test_daftar_admin_membawa_flag_transcode(): void
    {
        Cctv::factory()->create(['transcode_h264' => true]);

        $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/cctv')
            ->assertInertia(fn (Assert $p) => $p->where('cctvs.0.transcode_h264', true));
    }

    public function test_peringatan_dibagikan_ke_halaman_pelaporan(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->withSession(['warning' => 'Relay tidak dapat dihubungi.'])
            ->get('/pelaporan/cctv')
            ->assertInertia(fn (Assert $p) => $p->where('flash.warning', 'Relay tidak dapat dihubungi.'));
    }

    private const URL_MAIN = 'rtsp://user:p%40ss@contoh.test:554/Streaming/Channels/101';

    public function test_main_stream_didaftarkan_selalu_diteruskan_walau_transcode_menyala(): void
    {
        $this->relayOk();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data(['transcode_h264' => true, 'url_main' => 'rtsp://user:p@ss@contoh.test:554/Streaming/Channels/101']))
            ->assertSessionMissing('warning');

        $cctv = Cctv::firstOrFail();
        $this->assertSame(self::URL_MAIN, $cctv->url_main);
        $this->assertNotSame(self::URL_MAIN, DB::table('cctvs')->value('url_main'));
        $main = $this->dikirim("/v3/config/paths/add/cctv-{$cctv->id}-main");
        $this->assertCount(1, $main);
        $this->assertSame([
            'source' => self::URL_MAIN,
            'sourceOnDemand' => true,
            'rtspTransport' => 'tcp',
        ], $main[0]->data());
    }

    public function test_tanpa_main_stream_path_main_tidak_didaftarkan(): void
    {
        $this->relayOk();

        $this->actingAs($this->akun('admin-pelaporan'))->post('/pelaporan/cctv', $this->data());

        $this->assertCount(0, $this->dikirim('-main'));
    }

    public function test_url_main_bukan_rtsp_ditolak(): void
    {
        $this->relayOk();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/cctv', $this->data(['url_main' => 'http://x']))
            ->assertSessionHasErrors('url_main');
    }

    public function test_ubah_dengan_url_main_kosong_mempertahankan_main_lama(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI, 'url_main' => self::URL_MAIN]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/cctv/{$cctv->id}", $this->data(['url_main' => '']))
            ->assertSessionDoesntHaveErrors();

        $this->assertSame(self::URL_MAIN, $cctv->fresh()->url_main);
        $this->assertCount(0, $this->dikirim("/v3/config/paths/delete/cctv-{$cctv->id}-main"));
    }

    public function test_mencabut_main_stream_mengosongkan_url_dan_menghapus_path_main(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI, 'url_main' => self::URL_MAIN]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/cctv/{$cctv->id}", $this->data(['url_main' => '', 'cabut_main' => true]))
            ->assertSessionMissing('warning');

        $this->assertNull($cctv->fresh()->url_main);
        $hapus = $this->dikirim("/v3/config/paths/delete/cctv-{$cctv->id}-main");
        $this->assertCount(1, $hapus);
        $this->assertSame('DELETE', $hapus[0]->method());
    }

    public function test_menonaktifkan_cctv_mencabut_path_sub_dan_main(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->create(['url_sub' => self::URL_RAPI, 'url_main' => self::URL_MAIN]);

        $this->actingAs($this->akun('admin-pelaporan'))->patch("/pelaporan/cctv/{$cctv->id}/nonaktifkan");

        $this->assertCount(1, $this->dikirim("/v3/config/paths/delete/cctv-{$cctv->id}"));
        $this->assertCount(1, $this->dikirim("/v3/config/paths/delete/cctv-{$cctv->id}-main"));
    }

    public function test_mengaktifkan_kembali_mendaftarkan_main_stream(): void
    {
        $this->relayOk();
        $cctv = Cctv::factory()->nonaktif()->create(['url_sub' => self::URL_RAPI, 'url_main' => self::URL_MAIN]);

        $this->actingAs($this->akun('admin-pelaporan'))->patch("/pelaporan/cctv/{$cctv->id}/aktifkan");

        $this->assertCount(1, $this->dikirim("/v3/config/paths/add/cctv-{$cctv->id}-main"));
    }

    public function test_main_stream_tidak_pernah_muncul_di_prop_admin_hanya_ringkasan(): void
    {
        Cctv::factory()->create(['urutan' => 1, 'url_sub' => self::URL_RAPI, 'url_main' => self::URL_MAIN]);
        Cctv::factory()->create(['urutan' => 2, 'url_sub' => self::URL_RAPI, 'url_main' => null]);

        $respons = $this->actingAs($this->akun('admin-pelaporan'))
            ->get('/pelaporan/cctv')
            ->assertInertia(fn (Assert $p) => $p
                ->where('cctvs.0.ringkasan_main', 'contoh.test:554/Streaming/Channels/101')
                ->where('cctvs.1.ringkasan_main', null));

        foreach (['rtsp://', 'p%40ss', 'user:', 'url_main'] as $rahasia) {
            $this->assertStringNotContainsString($rahasia, $respons->getContent());
        }
    }

    public function test_daftar_admin_membawa_data_pratinjau_dan_token_main_hanya_bila_ada_main_stream(): void
    {
        config(['services.relay_cctv.base_url' => '/relay/']);
        $dgMain = Cctv::factory()->create(['urutan' => 1, 'url_main' => self::URL_PALSU]);
        Cctv::factory()->create(['urutan' => 2, 'url_main' => null]);
        Cctv::factory()->nonaktif()->create(['urutan' => 3, 'url_main' => self::URL_PALSU]);

        $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/cctv')
            ->assertInertia(fn (Assert $p) => $p
                ->missing('cctvs.2.token_main')
                ->where('relayUrl', '/relay')
                ->where('cctvs.0.punya_main_stream', true)
                ->where('cctvs.0.token_main', fn ($t) => \App\Support\TokenMainStream::sah($t, $dgMain))
                ->where('cctvs.1.punya_main_stream', false)
                ->missing('cctvs.1.token_main'));
    }
}
