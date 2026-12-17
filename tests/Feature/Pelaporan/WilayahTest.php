<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\Provinsi;
use App\Models\Simpul;
use Database\Seeders\SimpulSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WilayahTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_baku_memuat_38_provinsi_dan_514_kabupaten_kota(): void
    {
        $this->assertSame(38, Provinsi::count());
        $this->assertSame(514, KabupatenKota::count());
        $this->assertSame(KabupatenKota::count(), KabupatenKota::distinct('kode')->count('kode'));
    }

    public function test_kalimantan_tengah_lengkap_13_kabupaten_dan_1_kota(): void
    {
        $kalteng = Provinsi::where('nama', 'Kalimantan Tengah')->firstOrFail();

        $this->assertSame('62', $kalteng->kode);
        $this->assertSame(14, $kalteng->kabupatenKotas()->count());
        $this->assertSame(13, $kalteng->kabupatenKotas()->where('nama', 'like', 'Kabupaten %')->count());
        $this->assertTrue($kalteng->kabupatenKotas()->where('nama', 'Kota Palangka Raya')->exists());
    }

    public function test_provinsi_simpul_diturunkan_dari_kabupaten_kota(): void
    {
        $simpul = Simpul::factory()->create(['kabupaten_kota_id' => KabupatenKota::where('nama', 'Kota Surabaya')->value('id')]);

        $this->assertSame('Jawa Timur', $simpul->provinsi->nama);
        $this->assertFalse(Schema::hasColumn('simpuls', 'provinsi_id'));
    }

    public function test_simpul_awal_dipetakan_ke_kabupaten_kota_yang_tepat(): void
    {
        $this->seed(SimpulSeeder::class);

        $this->assertSame(15, Simpul::count());
        $this->assertSame('Kota Palangka Raya', Simpul::where('nama', 'Bandara Tjilik Riwut')->first()->kabupatenKota->nama);
        $this->assertSame('Kabupaten Kotawaringin Barat', Simpul::where('nama', 'Pelabuhan Kumai')->first()->kabupatenKota->nama);
        $this->assertSame('Kabupaten Pulang Pisau', Simpul::where('nama', 'Pelabuhan Bahaur')->first()->kabupatenKota->nama);
        $this->assertSame(0, Simpul::whereNull('kabupaten_kota_id')->count());
    }

    public function test_tidak_ada_rute_untuk_mengelola_wilayah(): void
    {
        foreach (Route::getRoutes() as $route) {
            $this->assertDoesNotMatchRegularExpression('/provinsi|wilayah|kabupaten/i', $route->uri());
        }
    }
}
