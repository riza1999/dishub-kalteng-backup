<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Arah;
use App\Enums\Moda;
use App\Enums\StatusOperasional;
use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RekapDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-17 20:00:00'); // WIB
    }

    private function laporan(Simpul $simpul, string $tanggal, array $perjalanans = [], ?string $catatan = null): LaporanHarian
    {
        $laporan = LaporanHarian::create(['simpul_id' => $simpul->id, 'tanggal' => $tanggal, 'catatan' => $catatan]);
        foreach ($perjalanans as $p) {
            Perjalanan::factory()->create(['laporan_harian_id' => $laporan->id] + $p);
        }

        return $laporan;
    }

    private function rekap(string $query = ''): array
    {
        $props = null;
        $this->get('/dashboard-transportasi'.$query)
            ->assertOk()
            ->assertInertia(function (Assert $page) use (&$props) {
                $props = $page->toArray()['props'];
            });

        return $props;
    }

    public function test_total_penumpang_kargo_dan_armada_per_arah_serta_gabungan(): void
    {
        $s = Simpul::factory()->create(['moda' => Moda::Udara]);
        $this->laporan($s, '2026-12-16', [
            ['arah' => Arah::Berangkat, 'penumpang' => 100, 'kargo_kg' => 50],
            ['arah' => Arah::Berangkat, 'penumpang' => 20, 'kargo_kg' => null],
            ['arah' => Arah::Datang, 'penumpang' => 70, 'kargo_kg' => 30, 'status' => StatusOperasional::Cancel],
        ]);

        $total = $this->rekap()['rekap']['total'];

        $this->assertSame(['berangkat' => 120, 'datang' => 70, 'gabungan' => 190], $total['penumpang']);
        $this->assertSame(['berangkat' => 50, 'datang' => 30, 'gabungan' => 80], $total['kargo']);
        $this->assertSame(['berangkat' => 2, 'datang' => 1, 'gabungan' => 3], $total['armada']);
    }

    public function test_status_per_simpul_berjumlah_armada_simpul_itu(): void
    {
        $s = Simpul::factory()->create();
        $this->laporan($s, '2026-12-16', [
            ['status' => StatusOperasional::Normal],
            ['status' => StatusOperasional::Normal],
            ['status' => StatusOperasional::Divert],
            ['status' => StatusOperasional::Delay, 'arah' => Arah::Datang],
            ['status' => StatusOperasional::Cancel],
        ]);

        $baris = $this->rekap()['rekap']['simpul'][0];

        $this->assertSame(['normal' => 2, 'divert' => 1, 'delay' => 1, 'cancel' => 1], $baris['status']);
        $this->assertSame(5, $baris['armada']);
        $this->assertSame(array_sum($baris['status']), $baris['armada']);
    }

    public function test_simpul_aktif_belum_lapor_pada_hari_tanpa_perjalanan_termasuk_laporan_kosong(): void
    {
        $kosong = Simpul::factory()->create(['nama' => 'Kosong']);
        $belum = Simpul::factory()->create(['nama' => 'Belum']);
        foreach (['2026-12-11', '2026-12-12', '2026-12-13', '2026-12-14', '2026-12-15', '2026-12-16'] as $tgl) {
            $this->laporan($kosong, $tgl); // laporan tanpa Perjalanan
        }
        $this->laporan($belum, '2026-12-16', [['penumpang' => 5]]);

        $baris = collect($this->rekap('?dari=2026-12-11&sampai=2026-12-16')['rekap']['simpul'])->keyBy('nama');

        $semua = ['2026-12-11', '2026-12-12', '2026-12-13', '2026-12-14', '2026-12-15', '2026-12-16'];
        $this->assertSame($semua, $baris['Kosong']['belum_lapor']);
        $this->assertSame(0, $baris['Kosong']['armada']);
        $this->assertSame(array_slice($semua, 0, 5), $baris['Belum']['belum_lapor']);
    }

    public function test_laporan_yang_dinyatakan_tanpa_perjalanan_tidak_belum_lapor(): void
    {
        $simpul = Simpul::factory()->create(['nama' => 'Libur']);
        $this->laporan($simpul, '2026-12-15')->forceFill(['tanpa_perjalanan' => true])->save();

        $baris = collect($this->rekap('?dari=2026-12-14&sampai=2026-12-16')['rekap']['simpul'])->keyBy('nama');

        $this->assertSame(['2026-12-14', '2026-12-16'], $baris['Libur']['belum_lapor']);
        $this->assertSame(0, $baris['Libur']['armada']);
    }

    public function test_simpul_nonaktif_tidak_belum_lapor_tetapi_data_lama_tetap_dihitung(): void
    {
        $lama = Simpul::factory()->nonaktif()->create(['nama' => 'Lama']);
        Simpul::factory()->nonaktif()->create(['nama' => 'Tanpa Data']);
        $this->laporan($lama, '2026-12-15', [['penumpang' => 40]]);

        $props = $this->rekap('?dari=2026-12-14&sampai=2026-12-16');
        $baris = collect($props['rekap']['simpul'])->keyBy('nama');

        $this->assertSame([], $baris['Lama']['belum_lapor']);
        $this->assertSame(40, $props['rekap']['total']['penumpang']['gabungan']);
        $this->assertFalse($baris['Lama']['aktif']);
        $this->assertArrayNotHasKey('Tanpa Data', $baris->all());
    }

    public function test_default_tujuh_hari_terakhir_wib_dan_tanggal_di_luar_rentang_diabaikan(): void
    {
        $s = Simpul::factory()->create();
        $this->laporan($s, '2026-12-10', [['penumpang' => 1000]]); // 7 hari lalu: di luar
        $this->laporan($s, '2026-12-11', [['penumpang' => 5]]);
        $this->laporan($s, '2026-12-17', [['penumpang' => 7]]);

        $props = $this->rekap();

        $this->assertSame('2026-12-11', $props['filter']['dari']);
        $this->assertSame('2026-12-17', $props['filter']['sampai']);
        $this->assertSame(12, $props['rekap']['total']['penumpang']['gabungan']);
        $this->assertCount(7, $props['rekap']['tren']);
    }

    public function test_filter_rentang_tanggal(): void
    {
        $s = Simpul::factory()->create();
        $this->laporan($s, '2026-12-01', [['penumpang' => 3]]);
        $this->laporan($s, '2026-12-02', [['penumpang' => 4]]);
        $this->laporan($s, '2026-12-03', [['penumpang' => 100]]);

        $props = $this->rekap('?dari=2026-12-01&sampai=2026-12-02');

        $this->assertSame(7, $props['rekap']['total']['penumpang']['gabungan']);
    }

    public function test_filter_moda_dan_simpul_sendiri_maupun_gabungan(): void
    {
        $udara = Simpul::factory()->create(['moda' => Moda::Udara, 'nama' => 'U']);
        $darat1 = Simpul::factory()->create(['moda' => Moda::Darat, 'nama' => 'D1']);
        $darat2 = Simpul::factory()->create(['moda' => Moda::Darat, 'nama' => 'D2']);
        $this->laporan($udara, '2026-12-16', [['penumpang' => 1]]);
        $this->laporan($darat1, '2026-12-16', [['penumpang' => 10]]);
        $this->laporan($darat2, '2026-12-16', [['penumpang' => 100]]);

        $gabungan = fn (string $q) => $this->rekap($q)['rekap']['total']['penumpang']['gabungan'];

        $this->assertSame(111, $gabungan(''));
        $this->assertSame(110, $gabungan('?moda=darat'));
        $this->assertSame(10, $gabungan('?simpul='.$darat1->id));
        $this->assertSame(10, $gabungan('?moda=darat&simpul='.$darat1->id));
        $this->assertSame(0, $gabungan('?moda=udara&simpul='.$darat1->id));
        $this->assertSame(10, $gabungan('?moda=darat&simpul='.$darat1->id.'&dari=2026-12-16&sampai=2026-12-16'));
        $this->assertSame(['D1', 'D2'], collect($this->rekap('?moda=darat')['rekap']['simpul'])->pluck('nama')->all());
    }

    public function test_parameter_tidak_valid_jatuh_ke_default(): void
    {
        $props = $this->rekap('?dari=bukan-tanggal&sampai=2026-12-30&moda=pesawat&simpul=abc');

        $this->assertSame('2026-12-11', $props['filter']['dari']);
        $this->assertSame('2026-12-17', $props['filter']['sampai']); // masa depan dipotong ke hari ini
        $this->assertNull($props['filter']['moda']);
        $this->assertNull($props['filter']['simpul']);
    }

    public function test_tren_harian_per_moda_mengisi_semua_tanggal(): void
    {
        $udara = Simpul::factory()->create(['moda' => Moda::Udara]);
        $darat = Simpul::factory()->create(['moda' => Moda::Darat]);
        $this->laporan($udara, '2026-12-15', [['penumpang' => 10], ['penumpang' => 5, 'arah' => Arah::Datang]]);
        $this->laporan($darat, '2026-12-15', [['penumpang' => 2]]);

        $tren = collect($this->rekap('?dari=2026-12-14&sampai=2026-12-16')['rekap']['tren'])->keyBy('tanggal');

        $this->assertSame(['2026-12-14', '2026-12-15', '2026-12-16'], $tren->keys()->all());
        $this->assertSame(['udara' => 15, 'laut_sungai' => 0, 'darat' => 2], collect($tren['2026-12-15'])->except('tanggal')->all());
        $this->assertSame(['udara' => 0, 'laut_sungai' => 0, 'darat' => 0], collect($tren['2026-12-14'])->except('tanggal')->all());
    }

    public function test_tren_armada_dan_kargo_harian_per_moda(): void
    {
        $udara = Simpul::factory()->create(['moda' => Moda::Udara]);
        $darat = Simpul::factory()->create(['moda' => Moda::Darat]);
        $this->laporan($udara, '2026-12-15', [['penumpang' => 10, 'kargo_kg' => 100], ['penumpang' => 5, 'kargo_kg' => 50, 'arah' => Arah::Datang]]);
        $this->laporan($darat, '2026-12-15', [['penumpang' => 2, 'kargo_kg' => 7]]);

        $rekap = $this->rekap('?dari=2026-12-14&sampai=2026-12-16')['rekap'];
        $armada = collect($rekap['tren_armada'])->keyBy('tanggal');
        $kargo = collect($rekap['tren_kargo'])->keyBy('tanggal');

        $this->assertSame(['2026-12-14', '2026-12-15', '2026-12-16'], $armada->keys()->all());
        $this->assertSame(['udara' => 2, 'laut_sungai' => 0, 'darat' => 1], collect($armada['2026-12-15'])->except('tanggal')->all());
        $this->assertSame(['udara' => 150, 'laut_sungai' => 0, 'darat' => 7], collect($kargo['2026-12-15'])->except('tanggal')->all());
        $this->assertSame(['udara' => 0, 'laut_sungai' => 0, 'darat' => 0], collect($kargo['2026-12-14'])->except('tanggal')->all());
    }

    public function test_props_publik_tidak_membocorkan_catatan_perjalanan_kendaraan_atau_rute(): void
    {
        $s = Simpul::factory()->create();
        $this->laporan($s, '2026-12-16', [
            ['tempat_lawan_id' => Tempat::factory()->create(['kode' => 'TMP-RAHASIA-XYZ', 'nama' => 'Tempat Rahasia', 'moda' => $s->moda])->id, 'kendaraan' => 'KENDARAAN-RAHASIA-XYZ', 'penumpang' => 3, 'tujuan_divert_id' => Tempat::factory()->create(['kode' => 'TUJUAN-RAHASIA-XYZ', 'moda' => $s->moda])->id],
        ], 'CATATAN-RAHASIA-XYZ');

        // Rute (agregat per Tempat Lawan) memang publik, jadi diperiksa terpisah di RuteDashboardTest.
        $props = $this->rekap();
        unset($props['rekap']['rute']);
        $json = json_encode($props);

        foreach (['RAHASIA-XYZ', 'catatan', 'perjalanan', 'kendaraan', 'rute'] as $kata) {
            $this->assertStringNotContainsStringIgnoringCase($kata, $json);
        }
    }

    public function test_opsi_filter_tersedia_untuk_dropdown(): void
    {
        Simpul::factory()->create(['nama' => 'Bandara A', 'moda' => Moda::Udara]);

        $opsi = $this->rekap()['opsi'];

        $this->assertCount(3, $opsi['moda']);
        $this->assertSame('Bandara A', $opsi['simpul'][0]['nama']);
    }
}
