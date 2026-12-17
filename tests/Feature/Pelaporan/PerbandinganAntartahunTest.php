<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Arah;
use App\Enums\Moda;
use App\Models\LaporanHarian;
use App\Models\PeriodePemantauan;
use App\Models\Perjalanan;
use App\Models\Simpul;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PerbandinganAntartahunTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-17 20:00:00'); // WIB
    }

    /** Pembanding: 3 hari (H-1..H+1, Hari-H 2025-12-25). Utama: 4 hari (H-2..H+1, Hari-H 2026-12-10). */
    private function pasangan(): PeriodePemantauan
    {
        $lama = PeriodePemantauan::create(['nama' => 'Nataru 2025', 'tanggal_mulai' => '2025-12-24', 'tanggal_selesai' => '2025-12-26', 'hari_h' => '2025-12-25']);

        return PeriodePemantauan::create([
            'nama' => 'Nataru 2026', 'tanggal_mulai' => '2026-12-08', 'tanggal_selesai' => '2026-12-11',
            'hari_h' => '2026-12-10', 'periode_pembanding_id' => $lama->id,
        ]);
    }

    private function perjalanan(Simpul $simpul, string $tanggal, array $p = []): void
    {
        $laporan = LaporanHarian::firstOrCreate(['simpul_id' => $simpul->id, 'tanggal' => $tanggal]);
        Perjalanan::factory()->create(['laporan_harian_id' => $laporan->id, 'tempat_lawan_id' => $simpul->tempat_id ?? null] + $p);
    }

    private function perbandingan(string $query): ?array
    {
        $props = null;
        $this->get('/dashboard-transportasi'.$query)->assertOk()
            ->assertInertia(function (Assert $page) use (&$props) {
                $props = $page->toArray()['props'];
            });

        return $props['perbandingan'] ?? null;
    }

    private function baris(array $pb, string $label): array
    {
        return collect($pb['baris'])->firstWhere('label', $label);
    }

    public function test_ada_hanya_untuk_periode_persis_dengan_pembanding(): void
    {
        $utama = $this->pasangan();

        $this->assertNotNull($this->perbandingan('?periode='.$utama->id));
        $this->assertNull($this->perbandingan('?dari=2026-12-08&sampai=2026-12-11'));
        $this->assertNull($this->perbandingan('?periode='.$utama->periodePembanding->id)); // tanpa pasangan
    }

    public function test_periode_berjalan_dibandingkan_sampai_hari_ini_saja(): void
    {
        $lama = PeriodePemantauan::create(['nama' => 'Lama', 'tanggal_mulai' => '2025-12-08', 'tanggal_selesai' => '2025-12-22', 'hari_h' => '2025-12-15']);
        $utama = PeriodePemantauan::create([
            'nama' => 'Berjalan', 'tanggal_mulai' => '2026-12-10', 'tanggal_selesai' => '2026-12-24',
            'hari_h' => '2026-12-17', 'periode_pembanding_id' => $lama->id,
        ]);
        $s = Simpul::factory()->create();
        $this->perjalanan($s, '2025-12-14', ['penumpang' => 100]); // H-1
        $this->perjalanan($s, '2025-12-22', ['penumpang' => 500]); // H+7: belum terjadi di periode berjalan
        $this->perjalanan($s, '2026-12-16', ['penumpang' => 150]); // H-1

        $pb = $this->perbandingan('?periode='.$utama->id);

        $this->assertSame(['H-7', 'H-6', 'H-5', 'H-4', 'H-3', 'H-2', 'H-1', 'H'], array_column($pb['baris'], 'label'));
        $this->assertSame(100, $pb['total']['penumpang']['pembanding']);
        $this->assertSame(150, $pb['total']['penumpang']['sekarang']);
    }

    public function test_label_selaras_menurut_hn_bukan_tanggal_dan_label_kosong_di_pembanding_null(): void
    {
        $utama = $this->pasangan();
        $s = Simpul::factory()->create();
        $this->perjalanan($s, '2025-12-24', ['penumpang' => 100, 'kargo_kg' => 10]); // H-1
        $this->perjalanan($s, '2025-12-25', ['penumpang' => 200]); // H
        $this->perjalanan($s, '2026-12-09', ['penumpang' => 150, 'kargo_kg' => 30]); // H-1
        $this->perjalanan($s, '2026-12-10', ['penumpang' => 100]); // H
        $this->perjalanan($s, '2026-12-08', ['penumpang' => 999]); // H-2: tak ada di pembanding

        $pb = $this->perbandingan('?periode='.$utama->id);

        $this->assertSame(['H-2', 'H-1', 'H', 'H+1'], array_column($pb['baris'], 'label'));
        $h1 = $this->baris($pb, 'H-1');
        $this->assertSame(150, $h1['sekarang']['penumpang']);
        $this->assertSame(100, $h1['pembanding']['penumpang']);
        $this->assertEquals(50.0, $h1['persen']['penumpang']);
        $this->assertEquals(200.0, $h1['persen']['kargo']);
        $h2 = $this->baris($pb, 'H-2');
        $this->assertSame(999, $h2['sekarang']['penumpang']);
        $this->assertNull($h2['pembanding']);
        $this->assertNull($h2['persen']);
    }

    public function test_total_dan_persen_hanya_dari_label_di_kedua_periode(): void
    {
        $utama = $this->pasangan();
        $s = Simpul::factory()->create();
        $this->perjalanan($s, '2025-12-24', ['penumpang' => 100]);
        $this->perjalanan($s, '2025-12-25', ['penumpang' => 200]);
        $this->perjalanan($s, '2026-12-08', ['penumpang' => 999]); // H-2, diabaikan dari total
        $this->perjalanan($s, '2026-12-09', ['penumpang' => 150]);
        $this->perjalanan($s, '2026-12-10', ['penumpang' => 150]);

        $pb = $this->perbandingan('?periode='.$utama->id);

        $this->assertEquals(['sekarang' => 300, 'pembanding' => 300, 'persen' => 0.0], $pb['total']['penumpang']);
        $this->assertSame('Nataru 2025', $pb['pembanding']['nama']);
    }

    public function test_persen_null_bila_total_pembanding_nol(): void
    {
        $utama = $this->pasangan();
        $s = Simpul::factory()->create();
        $this->perjalanan($s, '2026-12-09', ['penumpang' => 150]);

        $pb = $this->perbandingan('?periode='.$utama->id);

        $this->assertSame(0, $pb['total']['penumpang']['pembanding']);
        $this->assertNull($pb['total']['penumpang']['persen']);
        $this->assertNull($this->baris($pb, 'H-1')['persen']['penumpang']);
    }

    public function test_filter_moda_dan_simpul_berlaku_untuk_kedua_periode(): void
    {
        $utama = $this->pasangan();
        $udara = Simpul::factory()->create(['moda' => Moda::Udara]);
        $darat = Simpul::factory()->create(['moda' => Moda::Darat]);
        foreach ([[$udara, 10], [$darat, 1000]] as [$s, $n]) {
            $this->perjalanan($s, '2025-12-25', ['penumpang' => $n, 'arah' => Arah::Berangkat]);
            $this->perjalanan($s, '2026-12-10', ['penumpang' => $n * 2, 'arah' => Arah::Datang]);
        }

        $moda = $this->perbandingan('?periode='.$utama->id.'&moda=udara');
        $this->assertEquals(['sekarang' => 20, 'pembanding' => 10, 'persen' => 100.0], $moda['total']['penumpang']);

        $simpul = $this->perbandingan('?periode='.$utama->id.'&simpul='.$darat->id);
        $this->assertSame(2000, $simpul['total']['penumpang']['sekarang']);
        $this->assertSame(1000, $simpul['total']['penumpang']['pembanding']);
        $this->assertSame(1, $simpul['total']['armada']['pembanding']);
    }

    public function test_hanya_agregat_tanpa_rincian_perjalanan(): void
    {
        $utama = $this->pasangan();
        $s = Simpul::factory()->create();
        $this->perjalanan($s, '2026-12-09', ['kendaraan' => 'RAHASIA-123']);

        $this->get('/dashboard-transportasi?periode='.$utama->id)->assertOk()->assertDontSee('RAHASIA-123');
    }
}
