<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Moda;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TujuanDivertTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    private Tempat $lawan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00');
        $this->simpul = Simpul::factory()->create(['moda' => Moda::Udara]);
        $this->simpul->tempat->update(['kode' => 'PKY']);
        $this->lawan = $this->tempat('CGK');
    }

    private function operator(): User
    {
        $user = User::factory()->create(['username' => 'op-'.uniqid(), 'email' => null, 'simpul_id' => $this->simpul->id]);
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

    private function simpan(array $o): TestResponse
    {
        return $this->actingAs($this->operator())->post($this->url().'/perjalanan', $o + [
            'arah' => 'berangkat', 'tempat_lawan_id' => $this->lawan->id, 'status' => 'divert', 'penumpang' => 1,
        ]);
    }

    public function test_tujuan_divert_menerima_tempat_aktif_semoda_dan_opsional(): void
    {
        $bdj = $this->tempat('BDJ');

        $this->simpan(['tujuan_divert_id' => $bdj->id])->assertSessionHasNoErrors();
        $this->simpan([])->assertSessionHasNoErrors();

        [$a, $b] = Perjalanan::orderBy('id')->get();
        $this->assertSame($bdj->id, $a->tujuan_divert_id);
        $this->assertNull($b->tujuan_divert_id);
    }

    public function test_tempat_simpul_sendiri_boleh_sebagai_tujuan_divert_rtb(): void
    {
        $this->simpan(['tujuan_divert_id' => $this->simpul->tempat_id])->assertSessionHasNoErrors();

        $this->assertSame($this->simpul->tempat_id, Perjalanan::firstOrFail()->tujuan_divert_id);
    }

    public function test_menolak_tempat_moda_lain_dan_nonaktif(): void
    {
        $this->simpan(['tujuan_divert_id' => $this->tempat('DRT', ['moda' => Moda::Darat])->id])->assertSessionHasErrors('tujuan_divert_id');
        $this->simpan(['tujuan_divert_id' => $this->tempat('OFF', ['is_active' => false])->id])->assertSessionHasErrors('tujuan_divert_id');
        $this->assertSame(0, Perjalanan::count());
    }

    public function test_tujuan_divert_dibersihkan_bila_status_bukan_divert(): void
    {
        $this->simpan(['status' => 'normal', 'tujuan_divert_id' => $this->tempat('BDJ')->id])->assertSessionHasNoErrors();

        $this->assertNull(Perjalanan::firstOrFail()->tujuan_divert_id);
    }

    public function test_tujuan_divert_nonaktif_yang_sudah_tercatat_tetap_boleh_dipertahankan(): void
    {
        $bdj = $this->tempat('BDJ');
        $this->simpan(['tujuan_divert_id' => $bdj->id]);
        $p = Perjalanan::firstOrFail();
        $bdj->update(['is_active' => false]);

        $op = $this->actingAs($this->operator());
        $op->get($this->url())->assertInertia(fn (Assert $page) => $page
            ->where('perjalanans.0.tujuan_divert_id', $bdj->id)
            ->where('perjalanans.0.tujuan_divert', 'BDJ')
            ->where('tempatOptions', fn ($o) => collect($o)->where('aktif', false)->pluck('kode')->all() === ['BDJ']));

        $op->put("/pelaporan/perjalanan/{$p->id}", [
            'arah' => 'berangkat', 'tempat_lawan_id' => $this->lawan->id, 'status' => 'divert', 'penumpang' => 9, 'tujuan_divert_id' => $bdj->id,
        ])->assertSessionHasNoErrors();
        $this->assertSame($bdj->id, $p->refresh()->tujuan_divert_id);
    }
}
