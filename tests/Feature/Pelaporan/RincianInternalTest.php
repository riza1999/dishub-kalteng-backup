<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Arah;
use App\Enums\Moda;
use App\Enums\StatusOperasional;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RincianInternalTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $milik;

    private Simpul $lain;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00');

        $this->milik = Simpul::factory()->create(['nama' => 'Bandara Milik', 'moda' => Moda::Udara]);
        $this->lain = Simpul::factory()->create(['nama' => 'Terminal Lain', 'moda' => Moda::Darat]);

        $this->laporan($this->milik, 'CATATAN-MILIK', 'MILIK');
        $this->laporan($this->lain, 'CATATAN-LAIN', 'LAIN');

        $this->kejadian($this->milik, 'KEJADIAN-TAMPIL', false);
        $this->kejadian($this->milik, 'KEJADIAN-TERSEMBUNYI', true);
    }

    private function laporan(Simpul $simpul, string $catatan, string $rute): void
    {
        $simpul->tempat->update(['kode' => 'S-'.$rute]);
        $lawan = Tempat::factory()->create(['kode' => 'L-'.$rute, 'moda' => $simpul->moda]);
        $singgah = Tempat::factory()->create(['kode' => 'V-'.$rute, 'moda' => $simpul->moda]);
        $l = LaporanHarian::forceCreate(['simpul_id' => $simpul->id, 'tanggal' => '2026-12-17', 'catatan' => $catatan]);
        $l->perjalanans()->create([
            'arah' => Arah::Berangkat, 'tempat_lawan_id' => $lawan->id, 'kendaraan' => 'KDR-'.$rute, 'waktu' => '07:15',
            'penumpang' => 10, 'status' => StatusOperasional::Delay, 'menit_delay' => 45,
        ]);
        $divert = Tempat::factory()->create(['kode' => 'DIV-'.$rute, 'moda' => $simpul->moda]);
        $l->perjalanans()->create([
            'arah' => Arah::Datang, 'tempat_lawan_id' => $lawan->id, 'kendaraan' => 'KDR2-'.$rute, 'waktu' => '09:00',
            'penumpang' => 5, 'status' => StatusOperasional::Divert, 'tujuan_divert_id' => $divert->id,
        ])->simpanPersinggahan([$singgah->id]);
    }

    private function kejadian(Simpul $simpul, string $judul, bool $hidden): void
    {
        KejadianMenonjol::forceCreate([
            'simpul_id' => $simpul->id, 'tanggal' => '2026-12-17', 'waktu' => '06:30',
            'judul' => $judul, 'uraian' => 'Uraian', 'is_hidden' => $hidden,
        ]);
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.uniqid(), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function props(?User $user, string $query = ''): array
    {
        $props = null;
        $req = $user ? $this->actingAs($user) : $this;
        $req->get('/dashboard-transportasi'.$query)->assertOk()
            ->assertInertia(function (Assert $page) use (&$props) {
                $props = $page->toArray()['props'];
            });

        return $props;
    }

    private function teks(array $props): string
    {
        return json_encode($props);
    }

    public function test_pengunjung_publik_tidak_mendapat_rincian_internal(): void
    {
        $props = $this->props(null);

        $this->assertNull($props['rincian']);
        unset($props['rekap']['rute']);
        $json = $this->teks($props);
        foreach (['CATATAN-', 'RUTE-', 'KDR', 'DIV-', 'KEJADIAN-TERSEMBUNYI'] as $rahasia) {
            $this->assertStringNotContainsString($rahasia, $json);
        }
        $this->assertStringContainsString('KEJADIAN-TAMPIL', $json);
    }

    public function test_operator_hanya_mendapat_rincian_simpulnya_sendiri(): void
    {
        $op = $this->akun('operator-simpul', ['simpul_id' => $this->milik->id]);
        $props = $this->props($op);

        $this->assertCount(1, $props['rincian']);
        $r = $props['rincian'][0];
        $this->assertSame($this->milik->id, $r['id']);
        $this->assertSame('CATATAN-MILIK', $r['laporan'][0]['catatan']);
        $this->assertSame('2026-12-17', $r['laporan'][0]['tanggal']);

        $perjalanan = collect($r['laporan'][0]['perjalanan'])->keyBy('arah');
        $this->assertSame(['berangkat', 'datang'], $perjalanan->keys()->sort()->values()->all());
        $this->assertSame('S-MILIK-L-MILIK', $perjalanan['berangkat']['rute']);
        $this->assertSame('L-MILIK-V-MILIK-S-MILIK', $perjalanan['datang']['rute']);
        $this->assertSame('KDR-MILIK', $perjalanan['berangkat']['kendaraan']);
        $this->assertSame('07:15', $perjalanan['berangkat']['waktu']);
        $this->assertSame('delay', $perjalanan['berangkat']['status']);
        $this->assertSame(45, $perjalanan['berangkat']['menit_delay']);
        $this->assertSame('DIV-MILIK', $perjalanan['datang']['tujuan_divert']);

        // Agregat Rute bersifat publik dan tidak dibatasi Simpul, jadi tidak ikut diperiksa.
        unset($props['rekap']['rute']);
        $json = $this->teks($props);
        foreach (['CATATAN-LAIN', '-LAIN', 'KDR-LAIN', 'DIV-LAIN'] as $rahasia) {
            $this->assertStringNotContainsString($rahasia, $json);
        }
    }

    public function test_operator_tidak_mendapat_data_simpul_lain_walau_filter_memilihnya(): void
    {
        $op = $this->akun('operator-simpul', ['simpul_id' => $this->milik->id]);

        foreach (['?simpul='.$this->lain->id, '?moda=darat'] as $query) {
            $props = $this->props($op, $query);
            $this->assertSame([], $props['rincian'], $query);
            $json = $this->teks($props);
            $this->assertStringNotContainsString('CATATAN-LAIN', $json);
            $this->assertStringNotContainsString('RUTE-LAIN', $json);
            $this->assertStringNotContainsString('CATATAN-MILIK', $json);
        }
    }

    public function test_operator_tidak_melihat_kejadian_tersembunyi(): void
    {
        $op = $this->akun('operator-simpul', ['simpul_id' => $this->milik->id]);
        $json = $this->teks($this->props($op));

        $this->assertStringContainsString('KEJADIAN-TAMPIL', $json);
        $this->assertStringNotContainsString('KEJADIAN-TERSEMBUNYI', $json);
    }

    public function test_admin_pelaporan_dan_superadmin_mendapat_rincian_semua_simpul_dan_kejadian_tersembunyi(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $props = $this->props($this->akun($role));

            $this->assertSame(
                ['Bandara Milik', 'Terminal Lain'],
                collect($props['rincian'])->pluck('nama')->all(), $role,
            );
            $json = $this->teks($props);
            $this->assertStringContainsString('CATATAN-MILIK', $json);
            $this->assertStringContainsString('CATATAN-LAIN', $json);

            $kejadian = collect($props['kejadian'])->keyBy('judul');
            $this->assertFalse($kejadian['KEJADIAN-TAMPIL']['disembunyikan']);
            $this->assertTrue($kejadian['KEJADIAN-TERSEMBUNYI']['disembunyikan']);
        }
    }

    public function test_admin_pelaporan_mengikuti_filter_simpul(): void
    {
        $props = $this->props($this->akun('admin-pelaporan'), '?simpul='.$this->lain->id);

        $this->assertSame(['Terminal Lain'], collect($props['rincian'])->pluck('nama')->all());
        $this->assertStringNotContainsString('CATATAN-MILIK', $this->teks($props));
    }

    public function test_admin_blog_diperlakukan_seperti_pengunjung(): void
    {
        $props = $this->props($this->akun('admin'));

        $this->assertNull($props['rincian']);
        $json = $this->teks($props);
        $this->assertStringNotContainsString('CATATAN-', $json);
        $this->assertStringNotContainsString('KEJADIAN-TERSEMBUNYI', $json);
    }

    public function test_operator_tanpa_simpul_tidak_mendapat_rincian(): void
    {
        $this->assertNull($this->props($this->akun('operator-simpul', ['simpul_id' => null]))['rincian']);
    }

    public function test_akun_nonaktif_yang_sesinya_masih_hidup_diperlakukan_seperti_pengunjung(): void
    {
        foreach (['admin-pelaporan', 'superadmin', 'operator-simpul'] as $role) {
            $user = $this->akun($role, ['is_active' => false, 'simpul_id' => $this->milik->id]);
            $props = $this->props($user);

            $this->assertNull($props['rincian'], $role);
            $this->assertStringNotContainsString('KEJADIAN-TERSEMBUNYI', $this->teks($props), $role);
        }
    }

    public function test_operator_dari_simpul_nonaktif_diperlakukan_seperti_pengunjung(): void
    {
        $op = $this->akun('operator-simpul', ['simpul_id' => $this->milik->id]);
        $this->milik->update(['is_active' => false]);

        $this->assertNull($this->props($op)['rincian']);
    }
}
