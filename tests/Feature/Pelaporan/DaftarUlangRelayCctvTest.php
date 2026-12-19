<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Cctv;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DaftarUlangRelayCctvTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'rtsp://user:rahasia@contoh.test:554/Streaming/Channels/102';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.relay_cctv.api_url' => 'http://relay.test:9997']);
    }

    private function dikirim(): array
    {
        return Http::recorded()->map(fn ($pasangan) => $pasangan[0]->method().' '.$pasangan[0]->url())->all();
    }

    public function test_mendaftarkan_semua_cctv_aktif_termasuk_main_dan_melewati_yang_nonaktif(): void
    {
        Http::fake(['relay.test:9997/*' => Http::response([], 200)]);
        $biasa = Cctv::factory()->create(['url_sub' => self::URL, 'url_main' => null, 'is_active' => true]);
        $denganMain = Cctv::factory()->create(['url_sub' => self::URL, 'url_main' => self::URL, 'is_active' => true]);
        $mati = Cctv::factory()->create(['url_sub' => self::URL, 'is_active' => false]);

        $this->artisan('cctv:daftar-ulang-relay')->assertSuccessful();

        $base = 'POST http://relay.test:9997/v3/config/paths/add/';
        $this->assertEqualsCanonicalizing([
            $base.$biasa->pathSub(),
            $base.$denganMain->pathSub(),
            $base.$denganMain->pathMain(),
        ], $this->dikirim());
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), $mati->pathSub()));
    }

    public function test_aman_dijalankan_berulang_dengan_replace_bila_path_sudah_ada(): void
    {
        Http::fake([
            'relay.test:9997/*/add/*' => Http::response([], 400),
            'relay.test:9997/*/replace/*' => Http::response([], 200),
        ]);
        $cctv = Cctv::factory()->create(['url_sub' => self::URL, 'url_main' => null, 'is_active' => true]);

        $this->artisan('cctv:daftar-ulang-relay')->assertSuccessful();

        Http::assertSent(fn (Request $r) => $r->url() === 'http://relay.test:9997/v3/config/paths/replace/'.$cctv->pathSub());
    }

    public function test_gagal_dengan_kode_non_nol_bila_relay_tidak_terjangkau(): void
    {
        Http::fake(['relay.test:9997/*' => Http::response([], 500)]);
        Cctv::factory()->create(['url_sub' => self::URL, 'is_active' => true]);

        $this->artisan('cctv:daftar-ulang-relay')->assertFailed();
    }
}
