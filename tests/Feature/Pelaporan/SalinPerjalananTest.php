<?php

namespace Tests\Feature\Pelaporan;

use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SalinPerjalananTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00');
        $this->simpul = Simpul::factory()->create();
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.uniqid(), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operator(?Simpul $s = null): User
    {
        return $this->akun('operator-simpul', ['simpul_id' => ($s ?? $this->simpul)->id]);
    }

    private function laporan(string $tanggal, ?Simpul $s = null): LaporanHarian
    {
        return LaporanHarian::create(['simpul_id' => ($s ?? $this->simpul)->id, 'tanggal' => $tanggal]);
    }

    private function url(string $tanggal = '2026-12-17', ?Simpul $s = null): string
    {
        return '/pelaporan/laporan/'.($s ?? $this->simpul)->id.'/'.$tanggal.'/salin';
    }

    public function test_salinan_cocok_dengan_sumber_tetapi_status_normal_nol_penumpang_dan_tanpa_kargo(): void
    {
        $sumber = $this->laporan('2026-12-16');
        Perjalanan::factory()->for($sumber)->create([
            'arah' => 'datang', 'rute' => 'CGK-PKY', 'kendaraan' => 'GA-123', 'waktu' => '08:30',
            'penumpang' => 90, 'kargo_kg' => 500, 'status' => 'delay', 'menit_delay' => 45,
        ]);
        Perjalanan::factory()->for($sumber)->create(['arah' => 'berangkat', 'rute' => 'PKY-CGK', 'status' => 'divert', 'tujuan_divert' => 'BDJ']);

        $this->actingAs($this->operator())->post($this->url())
            ->assertRedirect('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17')
            ->assertSessionHasNoErrors();

        $target = LaporanHarian::where('tanggal', '2026-12-17')->firstOrFail();
        $this->assertSame(2, $target->perjalanans()->count());
        $p = $target->perjalanans()->where('rute', 'CGK-PKY')->firstOrFail();
        $this->assertSame('datang', $p->arah->value);
        $this->assertSame('GA-123', $p->kendaraan);
        $this->assertSame('08:30', $p->waktu);
        $this->assertSame('normal', $p->status->value);
        $this->assertSame(0, $p->penumpang);
        $this->assertNull($p->kargo_kg);
        $this->assertNull($p->menit_delay);
        $this->assertNull($target->perjalanans()->where('rute', 'PKY-CGK')->first()->tujuan_divert);
        $this->assertSame(2, $sumber->perjalanans()->count());
    }

    public function test_sumber_adalah_laporan_terdekat_yang_punya_perjalanan_bukan_harus_kemarin(): void
    {
        Perjalanan::factory()->for($this->laporan('2026-12-10'))->create(['rute' => 'LAMA']);
        Perjalanan::factory()->for($this->laporan('2026-12-14'))->create(['rute' => 'TERDEKAT']);
        $this->laporan('2026-12-16'); // kosong, dilewati
        $this->laporan('2026-12-17'); // target itu sendiri
        Perjalanan::factory()->for($this->laporan('2026-12-18'))->create(['rute' => 'MASA-DEPAN']);

        $this->actingAs($this->operator())->post($this->url())->assertSessionHasNoErrors();

        $this->assertSame(['TERDEKAT'], LaporanHarian::where('tanggal', '2026-12-17')->first()->perjalanans()->pluck('rute')->all());
    }

    public function test_sumber_hanya_dari_simpul_yang_sama(): void
    {
        Perjalanan::factory()->for($this->laporan('2026-12-16', Simpul::factory()->create()))->create();

        $this->actingAs($this->operator())->post($this->url())->assertSessionHasErrors('salin');
        $this->assertSame(0, Perjalanan::whereHas('laporanHarian', fn ($q) => $q->where('simpul_id', $this->simpul->id))->count());
    }

    public function test_ditolak_jika_target_sudah_punya_perjalanan(): void
    {
        Perjalanan::factory()->for($this->laporan('2026-12-16'))->create(['rute' => 'A-B']);
        Perjalanan::factory()->for($this->laporan('2026-12-17'))->create(['rute' => 'C-D']);

        $this->actingAs($this->operator())->post($this->url())
            ->assertSessionHasErrors(['salin' => 'Laporan Harian tanggal ini sudah punya Perjalanan, tidak bisa disalin.']);

        $this->assertSame(['C-D'], LaporanHarian::where('tanggal', '2026-12-17')->first()->perjalanans()->pluck('rute')->all());
    }

    public function test_ditolak_jika_tidak_ada_laporan_sebelumnya(): void
    {
        $this->laporan('2026-12-16'); // ada tapi tanpa Perjalanan

        $this->actingAs($this->operator())->post($this->url())
            ->assertSessionHasErrors(['salin' => 'Tidak ada Laporan Harian sebelumnya yang bisa disalin.']);
        $this->assertSame(0, Perjalanan::count());
    }

    public function test_otorisasi_operator_hanya_simpulnya_sendiri_dan_admin_boleh_semua(): void
    {
        $lain = Simpul::factory()->create();
        Perjalanan::factory()->for($this->laporan('2026-12-16', $lain))->create();

        $this->actingAs($this->operator())->post($this->url('2026-12-17', $lain))->assertForbidden();
        $this->assertSame(1, Perjalanan::count());

        $this->actingAs($this->akun('admin-pelaporan'))->post($this->url('2026-12-17', $lain))->assertSessionHasNoErrors();
        $this->assertSame(2, Perjalanan::count());

        auth()->logout();
        $this->post($this->url())->assertRedirect(route('pelaporan.login'));
    }

    public function test_tanggal_masa_depan_ditolak(): void
    {
        $this->actingAs($this->operator())->post($this->url('2026-12-18'))->assertNotFound();
    }

    public function test_saran_rute_hanya_dari_simpul_yang_sama_tanpa_duplikat(): void
    {
        $lain = Simpul::factory()->create();
        Perjalanan::factory()->for($this->laporan('2026-12-15'))->create(['rute' => 'PKY-CGK']);
        $kemarin = $this->laporan('2026-12-16');
        Perjalanan::factory()->for($kemarin)->create(['rute' => 'PKY-CGK']);
        Perjalanan::factory()->for($kemarin)->create(['rute' => 'CGK-PKY']);
        Perjalanan::factory()->for($this->laporan('2026-12-16', $lain))->create(['rute' => 'RAHASIA-LAIN']);

        $this->actingAs($this->operator())->get('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17')
            ->assertInertia(fn (Assert $p) => $p->where('saranRute', ['CGK-PKY', 'PKY-CGK']));
    }
}
