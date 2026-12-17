<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Moda;
use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TempatLawanPerjalananTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00');
        $this->simpul = Simpul::factory()->create(['moda' => Moda::Udara]);
        $this->simpul->tempat->update(['kode' => 'PKY']);
    }

    private function operator(?Simpul $s = null): User
    {
        $user = User::factory()->create(['username' => 'op-'.uniqid(), 'email' => null, 'simpul_id' => ($s ?? $this->simpul)->id]);
        $user->assignRole('operator-simpul');

        return $user;
    }

    private function tempat(string $kode, array $o = []): Tempat
    {
        return Tempat::factory()->create($o + ['kode' => $kode, 'moda' => Moda::Udara]);
    }

    private function url(): string
    {
        return '/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17';
    }

    private function data(array $o = []): array
    {
        return $o + ['arah' => 'berangkat', 'status' => 'normal', 'penumpang' => 1];
    }

    private function simpan(array $o): TestResponse
    {
        return $this->actingAs($this->operator())->post($this->url().'/perjalanan', $this->data($o));
    }

    public function test_tempat_lawan_wajib_untuk_setiap_moda(): void
    {
        foreach (Moda::cases() as $moda) {
            $simpul = Simpul::factory()->create(['moda' => $moda]);
            $this->actingAs($this->operator($simpul))
                ->post('/pelaporan/laporan/'.$simpul->id.'/2026-12-17/perjalanan', $this->data())
                ->assertSessionHasErrors('tempat_lawan_id');
        }
        $this->assertSame(0, Perjalanan::count());
    }

    public function test_menyimpan_tempat_lawan_dan_persinggahan_berurutan(): void
    {
        $lawan = $this->tempat('CGK');
        [$a, $b] = [$this->tempat('AAA'), $this->tempat('BBB')];

        $this->simpan(['tempat_lawan_id' => $lawan->id, 'persinggahan' => [$b->id, $a->id]])->assertSessionHasNoErrors();

        $p = Perjalanan::with('persinggahans')->firstOrFail();
        $this->assertSame($lawan->id, $p->tempat_lawan_id);
        $this->assertSame(['BBB', 'AAA'], $p->persinggahans->pluck('kode')->all());
    }

    public function test_menolak_tempat_moda_lain_nonaktif_dan_tempat_simpul_sendiri_sebagai_tempat_lawan(): void
    {
        $this->simpan(['tempat_lawan_id' => $this->tempat('DRT', ['moda' => Moda::Darat])->id])->assertSessionHasErrors('tempat_lawan_id');
        $this->simpan(['tempat_lawan_id' => $this->tempat('OFF', ['is_active' => false])->id])->assertSessionHasErrors('tempat_lawan_id');
        $this->simpan(['tempat_lawan_id' => $this->simpul->tempat_id])->assertSessionHasErrors('tempat_lawan_id');
        $this->assertSame(0, Perjalanan::count());
    }

    public function test_menolak_persinggahan_moda_lain_atau_nonaktif(): void
    {
        $lawan = $this->tempat('CGK');
        $this->simpan(['tempat_lawan_id' => $lawan->id, 'persinggahan' => [$this->tempat('DRT', ['moda' => Moda::Darat])->id]])
            ->assertSessionHasErrors('persinggahan.0');
        $this->simpan(['tempat_lawan_id' => $lawan->id, 'persinggahan' => [$this->tempat('OFF', ['is_active' => false])->id]])
            ->assertSessionHasErrors('persinggahan.0');
        $this->assertSame(0, Perjalanan::count());
    }

    public function test_perjalanan_lama_dengan_tempat_nonaktif_tetap_tampil_dan_bisa_diubah_tanpa_mengubahnya(): void
    {
        $lawan = $this->tempat('CGK');
        $singgah = $this->tempat('SGH');
        $this->simpan(['tempat_lawan_id' => $lawan->id, 'persinggahan' => [$singgah->id]]);
        $p = Perjalanan::firstOrFail();
        $lawan->update(['is_active' => false]);
        $singgah->update(['is_active' => false]);

        $op = $this->actingAs($this->operator());
        $op->get($this->url())->assertInertia(fn (Assert $page) => $page
            ->where('perjalanans.0.rute', 'PKY-SGH-CGK')
            ->where('tempatOptions', fn ($o) => collect($o)->where('aktif', false)->pluck('kode')->sort()->values()->all() === ['CGK', 'SGH']));

        $op->put("/pelaporan/perjalanan/{$p->id}", $this->data(['penumpang' => 77, 'tempat_lawan_id' => $lawan->id, 'persinggahan' => [$singgah->id]]))
            ->assertRedirect($this->url())->assertSessionHasNoErrors();

        $p->refresh();
        $this->assertSame(77, $p->penumpang);
        $this->assertSame($lawan->id, $p->tempat_lawan_id);
        $this->assertSame([$singgah->id], $p->persinggahans->pluck('id')->all());

        // Tempat nonaktif lain tetap tidak boleh dipilih baru.
        $op->put("/pelaporan/perjalanan/{$p->id}", $this->data(['tempat_lawan_id' => $this->tempat('OFF', ['is_active' => false])->id]))
            ->assertSessionHasErrors('tempat_lawan_id');
    }

    public function test_pilihan_tempat_diurutkan_dari_yang_paling_sering_dipakai_simpul(): void
    {
        [$a, $b, $c, $d] = [$this->tempat('AAA'), $this->tempat('BBB'), $this->tempat('CCC'), $this->tempat('DDD')];
        $laporan = LaporanHarian::create(['simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-16']);
        // CCC dipakai 3x, BBB 1x sebagai lawan + 1x persinggahan = 2x, AAA 1x.
        foreach ([$c, $c, $c, $b] as $lawan) {
            Perjalanan::factory()->for($laporan)->create(['tempat_lawan_id' => $lawan->id]);
        }
        Perjalanan::factory()->for($laporan)->create(['tempat_lawan_id' => $a->id])->simpanPersinggahan([$b->id]);
        // Pemakaian Simpul lain tidak dihitung.
        $lain = Simpul::factory()->create(['moda' => Moda::Udara]);
        foreach (range(1, 5) as $n) {
            Perjalanan::factory()->for(LaporanHarian::create(['simpul_id' => $lain->id, 'tanggal' => '2026-12-1'.$n]))->create(['tempat_lawan_id' => $d->id]);
        }

        $this->actingAs($this->operator())->get($this->url())->assertInertia(fn (Assert $page) => $page
            ->where('tempatOptions', fn ($o) => collect($o)->whereIn('kode', ['AAA', 'BBB', 'CCC', 'DDD'])->pluck('kode')->values()->all() === ['CCC', 'BBB', 'AAA', 'DDD']));
    }

    public function test_label_rute_untuk_berangkat_dan_datang(): void
    {
        $lawan = $this->tempat('P.BUN');
        $singgah = $this->tempat('SMPT');
        $laporan = LaporanHarian::create(['simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-17']);
        foreach (['berangkat', 'datang'] as $arah) {
            Perjalanan::factory()->for($laporan)->create(['arah' => $arah, 'tempat_lawan_id' => $lawan->id, 'waktu' => $arah === 'berangkat' ? '06:00' : '07:00'])
                ->simpanPersinggahan([$singgah->id]);
        }

        $this->actingAs($this->operator())->get($this->url())->assertInertia(fn (Assert $page) => $page
            ->where('perjalanans.0.rute', 'PKY-SMPT-P.BUN')
            ->where('perjalanans.1.rute', 'P.BUN-SMPT-PKY'));
    }

    public function test_operator_tidak_bisa_mengubah_perjalanan_simpul_lain(): void
    {
        $lain = Simpul::factory()->create(['moda' => Moda::Udara]);
        $p = Perjalanan::factory()->for(LaporanHarian::create(['simpul_id' => $lain->id, 'tanggal' => '2026-12-17']))->create();
        $lawan = $this->tempat('CGK');

        $this->actingAs($this->operator())->put("/pelaporan/perjalanan/{$p->id}", $this->data(['tempat_lawan_id' => $lawan->id]))->assertForbidden();
        $this->assertNotSame($lawan->id, $p->fresh()->tempat_lawan_id);
    }

    public function test_seeder_dummy_mengisi_tempat_lawan_semoda_dan_bukan_tempat_simpul(): void
    {
        $this->seed(\Database\Seeders\DataDummyPelaporanSeeder::class);

        $this->assertGreaterThan(0, Perjalanan::count());
        Perjalanan::with('tempatLawan', 'laporanHarian.simpul')->get()->each(function (Perjalanan $p) {
            $this->assertNotNull($p->tempatLawan);
            $this->assertSame($p->laporanHarian->simpul->moda, $p->tempatLawan->moda);
            $this->assertNotSame($p->laporanHarian->simpul->tempat_id, $p->tempat_lawan_id);
        });
    }
}
