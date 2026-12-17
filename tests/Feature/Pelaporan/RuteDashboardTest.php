<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Arah;
use App\Enums\Moda;
use App\Enums\StatusOperasional;
use App\Models\KabupatenKota;
use App\Models\LaporanHarian;
use App\Models\PeriodePemantauan;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RuteDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-17 20:00:00'); // WIB
    }

    private function wilayah(string $nama): int
    {
        return KabupatenKota::where('nama', $nama)->value('id');
    }

    private function perjalanan(Simpul $simpul, string $tanggal, array $p): Perjalanan
    {
        $laporan = LaporanHarian::firstOrCreate(['simpul_id' => $simpul->id, 'tanggal' => $tanggal]);

        return Perjalanan::factory()->create(['laporan_harian_id' => $laporan->id] + $p);
    }

    private function rute(string $query = ''): array
    {
        $props = null;
        $this->get('/dashboard-transportasi'.$query)
            ->assertOk()
            ->assertInertia(function (Assert $page) use (&$props) {
                $props = $page->toArray()['props'];
            });

        return $props['rekap']['rute'];
    }

    private function baris(array $daftar, string $nama): ?array
    {
        return collect($daftar)->firstWhere('nama', $nama);
    }

    public function test_penumpang_dan_armada_per_tempat_lawan_per_arah_termasuk_cancel_dan_divert(): void
    {
        $s = Simpul::factory()->create();
        $cgk = Tempat::factory()->create(['kode' => 'CGK', 'nama' => 'Soekarno-Hatta']);
        $sub = Tempat::factory()->create(['kode' => 'SUB', 'nama' => 'Juanda']);
        $this->perjalanan($s, '2026-12-16', ['arah' => Arah::Berangkat, 'tempat_lawan_id' => $cgk->id, 'penumpang' => 100]);
        $this->perjalanan($s, '2026-12-16', ['arah' => Arah::Berangkat, 'tempat_lawan_id' => $cgk->id, 'penumpang' => 50, 'status' => StatusOperasional::Cancel]);
        $this->perjalanan($s, '2026-12-16', ['arah' => Arah::Berangkat, 'tempat_lawan_id' => $cgk->id, 'penumpang' => 10, 'status' => StatusOperasional::Divert]);
        $this->perjalanan($s, '2026-12-16', ['arah' => Arah::Datang, 'tempat_lawan_id' => $cgk->id, 'penumpang' => 70]);
        $this->perjalanan($s, '2026-12-15', ['arah' => Arah::Berangkat, 'tempat_lawan_id' => $sub->id, 'penumpang' => 5]);

        $rute = $this->rute();

        $this->assertSame('tempat', $rute['kelompok']);
        $this->assertSame(['nama' => 'Soekarno-Hatta', 'kode' => 'CGK', 'penumpang' => 160, 'armada' => 3], $this->baris($rute['berangkat'], 'Soekarno-Hatta'));
        $this->assertSame(['nama' => 'Soekarno-Hatta', 'kode' => 'CGK', 'penumpang' => 70, 'armada' => 1], $this->baris($rute['datang'], 'Soekarno-Hatta'));
        $this->assertSame(5, $this->baris($rute['berangkat'], 'Juanda')['penumpang']);
        $this->assertNull($this->baris($rute['datang'], 'Juanda'));
    }

    public function test_urutan_menurun_menurut_penumpang_lalu_nama(): void
    {
        $s = Simpul::factory()->create();
        foreach (['B' => 10, 'A' => 10, 'C' => 99] as $nama => $pnp) {
            $t = Tempat::factory()->create(['nama' => $nama]);
            $this->perjalanan($s, '2026-12-16', ['tempat_lawan_id' => $t->id, 'penumpang' => $pnp]);
        }

        $this->assertSame(['C', 'A', 'B'], array_column($this->rute()['berangkat'], 'nama'));
    }

    public function test_pengelompokan_kabupaten_kota_dan_provinsi_menggabungkan_tempat(): void
    {
        $s = Simpul::factory()->create();
        $palangka = $this->wilayah('Kota Palangka Raya');
        $udara = Tempat::factory()->create(['kode' => 'PKY', 'moda' => Moda::Udara, 'kabupaten_kota_id' => $palangka]);
        $darat = Tempat::factory()->create(['kode' => 'PKY', 'moda' => Moda::Darat, 'kabupaten_kota_id' => $palangka]);
        $surabaya = Tempat::factory()->create(['kode' => 'SUB', 'kabupaten_kota_id' => $this->wilayah('Kota Surabaya')]);
        foreach ([[$udara, 10], [$darat, 20], [$surabaya, 7]] as [$t, $pnp]) {
            $this->perjalanan($s, '2026-12-16', ['tempat_lawan_id' => $t->id, 'penumpang' => $pnp]);
        }

        $kota = $this->rute('?kelompok=kabupaten_kota');
        $this->assertSame('kabupaten_kota', $kota['kelompok']);
        $this->assertSame(['penumpang' => 30, 'armada' => 2], collect($this->baris($kota['berangkat'], 'Kota Palangka Raya'))->only(['penumpang', 'armada'])->all());
        $this->assertSame(7, $this->baris($kota['berangkat'], 'Kota Surabaya')['penumpang']);

        $provinsi = $this->rute('?kelompok=provinsi');
        $this->assertSame('provinsi', $provinsi['kelompok']);
        $this->assertCount(2, $provinsi['berangkat']);
        $this->assertSame(30, collect($provinsi['berangkat'])->firstWhere('penumpang', 30)['penumpang']);
        $this->assertSame(7, collect($provinsi['berangkat'])->firstWhere('penumpang', 7)['penumpang']);
    }

    public function test_nilai_kelompok_tidak_dikenal_jatuh_ke_tempat(): void
    {
        $this->assertSame('tempat', $this->rute('?kelompok=ngawur')['kelompok']);
        $this->assertSame('tempat', $this->rute('?kelompok[]=provinsi')['kelompok']);
    }

    public function test_persinggahan_tidak_dihitung(): void
    {
        $s = Simpul::factory()->create();
        $lawan = Tempat::factory()->create(['nama' => 'Lawan']);
        $singgah = Tempat::factory()->create(['nama' => 'Singgah']);
        $p = $this->perjalanan($s, '2026-12-16', ['tempat_lawan_id' => $lawan->id, 'penumpang' => 40]);
        $p->simpanPersinggahan([$singgah->id]);

        $rute = $this->rute();

        $this->assertNull($this->baris($rute['berangkat'], 'Singgah'));
        $this->assertSame(['penumpang' => 40, 'armada' => 1], collect($this->baris($rute['berangkat'], 'Lawan'))->only(['penumpang', 'armada'])->all());
    }

    public function test_filter_tanggal_moda_simpul_dan_periode_mengubah_angka(): void
    {
        $bandara = Simpul::factory()->create(['moda' => Moda::Udara]);
        $terminal = Simpul::factory()->create(['moda' => Moda::Darat]);
        $t = Tempat::factory()->create(['nama' => 'Lawan']);
        $this->perjalanan($bandara, '2026-12-16', ['tempat_lawan_id' => $t->id, 'penumpang' => 100]);
        $this->perjalanan($bandara, '2026-12-01', ['tempat_lawan_id' => $t->id, 'penumpang' => 1000]);
        $this->perjalanan($terminal, '2026-12-16', ['tempat_lawan_id' => $t->id, 'penumpang' => 10]);
        PeriodePemantauan::create(['nama' => 'Uji', 'tanggal_mulai' => '2026-12-01', 'tanggal_selesai' => '2026-12-02', 'hari_h' => '2026-12-01']);
        $periodeId = PeriodePemantauan::first()->id;

        $penumpang = fn (string $q) => $this->baris($this->rute($q)['berangkat'], 'Lawan')['penumpang'] ?? 0;

        $this->assertSame(110, $penumpang(''));
        $this->assertSame(10, $penumpang('?moda=darat'));
        $this->assertSame(100, $penumpang('?simpul='.$bandara->id));
        $this->assertSame(1000, $penumpang('?periode='.$periodeId));
        $this->assertSame(1000, $penumpang('?dari=2026-12-01&sampai=2026-12-02'));
    }

    public function test_rute_hanya_agregat_tanpa_detail_perjalanan(): void
    {
        $s = Simpul::factory()->create();
        $t = Tempat::factory()->create();
        $this->perjalanan($s, '2026-12-16', ['tempat_lawan_id' => $t->id, 'kendaraan' => 'RAHASIA-123']);

        $rute = $this->rute();

        $this->assertStringNotContainsString('RAHASIA-123', json_encode($rute));
        $this->assertSame(['nama', 'kode', 'penumpang', 'armada'], array_keys($rute['berangkat'][0]));
    }
}
