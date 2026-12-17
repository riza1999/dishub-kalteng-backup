<?php

namespace Tests\Feature\Pelaporan;

use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LaporanHarianTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00'); // WIB, hari ini = 2026-12-17
        $this->simpul = Simpul::factory()->create(['nama' => 'Bandara Uji']);
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.uniqid(), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operator(?Simpul $simpul = null): User
    {
        return $this->akun('operator-simpul', ['simpul_id' => ($simpul ?? $this->simpul)->id]);
    }

    private function data(array $o = []): array
    {
        return array_merge([
            'arah' => 'berangkat', 'tempat_lawan_id' => $this->lawan()->id, 'status' => 'normal', 'penumpang' => 100,
        ], $o);
    }

    /** Tempat aktif semoda dengan Simpul uji. */
    private function lawan(array $o = []): Tempat
    {
        return Tempat::factory()->create(['moda' => $this->simpul->moda] + $o);
    }

    private function laporan(?Simpul $s = null, string $tanggal = '2026-12-17'): LaporanHarian
    {
        return LaporanHarian::create(['simpul_id' => ($s ?? $this->simpul)->id, 'tanggal' => $tanggal]);
    }

    private function url(string $tanggal = '2026-12-17', ?Simpul $s = null): string
    {
        return '/pelaporan/laporan/'.($s ?? $this->simpul)->id.'/'.$tanggal;
    }

    // --- Membuka Laporan Harian -----------------------------------------------------------

    public function test_beranda_operator_membuka_laporan_harian_hari_ini_dan_membuatnya(): void
    {
        $this->actingAs($this->operator())->get('/pelaporan/beranda')
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p
                ->component('Laporan/Show')
                ->where('simpul.nama', 'Bandara Uji')
                ->where('laporan.tanggal', '2026-12-17'));

        $this->assertDatabaseHas('laporan_harians', ['simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-17']);
    }

    public function test_membuka_tanggal_yang_sama_dua_kali_tidak_membuat_duplikat(): void
    {
        $op = $this->actingAs($this->operator());
        $op->get($this->url())->assertOk();
        $op->get($this->url())->assertOk();

        $this->assertSame(1, LaporanHarian::count());
    }

    public function test_tanggal_masa_depan_ditolak_dan_tanggal_lampau_tidak_dibatasi(): void
    {
        $op = $this->actingAs($this->operator());
        $op->get($this->url('2026-12-18'))->assertNotFound();
        $op->get($this->url('2020-01-01'))->assertOk();
        $op->get($this->url('bukan-tanggal'))->assertNotFound();
        $this->assertDatabaseMissing('laporan_harians', ['tanggal' => '2026-12-18']);
    }

    public function test_hari_ini_mengikuti_wib(): void
    {
        $this->travelTo('2026-12-17 18:00:00 UTC'); // = 18 Des 01:00 WIB
        $this->actingAs($this->operator())->get($this->url('2026-12-18'))->assertOk();
    }

    // --- Otorisasi ------------------------------------------------------------------------

    public function test_operator_tidak_bisa_membaca_atau_mengubah_simpul_lain(): void
    {
        $lain = Simpul::factory()->create();
        $laporan = $this->laporan($lain);
        $p = Perjalanan::factory()->for($laporan)->create();
        $op = $this->actingAs($this->operator());

        $op->get($this->url('2026-12-17', $lain))->assertForbidden();
        $op->put($this->url('2026-12-17', $lain), ['catatan' => 'x'])->assertForbidden();
        $op->post($this->url('2026-12-17', $lain).'/perjalanan', $this->data())->assertForbidden();
        $op->put("/pelaporan/perjalanan/{$p->id}", $this->data())->assertForbidden();
        $op->delete("/pelaporan/perjalanan/{$p->id}")->assertForbidden();
        $this->assertDatabaseHas('perjalanans', ['id' => $p->id]);
    }

    public function test_admin_pelaporan_dan_superadmin_boleh_untuk_semua_simpul(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $a = $this->actingAs($this->akun($role));
            $a->get($this->url())->assertOk();
            $a->post($this->url().'/perjalanan', $this->data())->assertRedirect();
        }
        $this->assertSame(2, Perjalanan::count());
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get($this->url())->assertRedirect(route('pelaporan.login'));
    }

    public function test_halaman_pilih_laporan_untuk_admin_mendaftar_simpul_aktif(): void
    {
        Simpul::factory()->nonaktif()->create();
        $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/laporan')
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Laporan/Pilih')->has('simpuls', 1)->where('tanggal', '2026-12-17'));
        $this->actingAs($this->operator())->get('/pelaporan/laporan')->assertForbidden();
    }

    // --- Perjalanan -----------------------------------------------------------------------

    public function test_menambah_mengubah_dan_menghapus_perjalanan(): void
    {
        $op = $this->actingAs($this->operator());
        $op->post($this->url().'/perjalanan', $this->data(['kendaraan' => 'GA-123', 'waktu' => '08:30', 'kargo_kg' => 50]))
            ->assertRedirect($this->url());

        $p = Perjalanan::firstOrFail();
        $this->assertNotNull($p->tempat_lawan_id);
        $this->assertSame('GA-123', $p->kendaraan);
        $this->assertSame(50, $p->kargo_kg);

        $op->put("/pelaporan/perjalanan/{$p->id}", $this->data(['tempat_lawan_id' => ($baru = $this->lawan())->id, 'penumpang' => 80]))
            ->assertRedirect($this->url());
        $this->assertSame($baru->id, $p->fresh()->tempat_lawan_id);

        $op->delete("/pelaporan/perjalanan/{$p->id}")->assertRedirect($this->url());
        $this->assertSame(0, Perjalanan::count());
    }

    public function test_kendaraan_dan_waktu_opsional(): void
    {
        $this->actingAs($this->operator())->post($this->url().'/perjalanan', $this->data())->assertSessionHasNoErrors();
        $this->assertNull(Perjalanan::first()->kendaraan);
    }

    public function test_validasi_perjalanan(): void
    {
        $op = $this->actingAs($this->operator());
        $url = $this->url().'/perjalanan';

        $op->post($url, [])->assertSessionHasErrors(['arah', 'tempat_lawan_id', 'status', 'penumpang']);
        $op->post($url, $this->data(['arah' => 'x']))->assertSessionHasErrors('arah');
        $op->post($url, $this->data(['status' => 'x']))->assertSessionHasErrors('status');
        $op->post($url, $this->data(['penumpang' => -1]))->assertSessionHasErrors('penumpang');
        $op->post($url, $this->data(['kargo_kg' => -1]))->assertSessionHasErrors('kargo_kg');
        $op->post($url, $this->data(['kargo_kg' => null, 'penumpang' => 0]))->assertSessionHasNoErrors();
        $this->assertSame(1, Perjalanan::count());
    }

    public function test_menit_delay_wajib_dan_positif_saat_status_delay(): void
    {
        $op = $this->actingAs($this->operator());
        $url = $this->url().'/perjalanan';

        $op->post($url, $this->data(['status' => 'delay']))->assertSessionHasErrors('menit_delay');
        $op->post($url, $this->data(['status' => 'delay', 'menit_delay' => 0]))->assertSessionHasErrors('menit_delay');
        $op->post($url, $this->data(['status' => 'delay', 'menit_delay' => 45]))->assertSessionHasNoErrors();
        $this->assertSame(45, Perjalanan::first()->menit_delay);
    }

    public function test_tujuan_divert_hanya_disimpan_saat_divert_dan_delay_dibersihkan_saat_bukan_delay(): void
    {
        $op = $this->actingAs($this->operator());
        $bdj = Tempat::factory()->create(['kode' => 'BDJ', 'moda' => $this->simpul->moda]);
        $op->post($this->url().'/perjalanan', $this->data(['status' => 'divert', 'tujuan_divert_id' => $bdj->id, 'menit_delay' => 30]));
        $op->post($this->url().'/perjalanan', $this->data(['status' => 'normal', 'tujuan_divert_id' => $bdj->id]));

        [$a, $b] = Perjalanan::orderBy('id')->get();
        $this->assertSame($bdj->id, $a->tujuan_divert_id);
        $this->assertNull($a->menit_delay);
        $this->assertNull($b->tujuan_divert_id);
    }

    // --- Catatan, ringkasan, audit --------------------------------------------------------

    public function test_menyimpan_catatan(): void
    {
        $this->actingAs($this->operator())->put($this->url(), ['catatan' => 'Cuaca cerah'])->assertRedirect($this->url());
        $this->assertSame('Cuaca cerah', LaporanHarian::first()->catatan);
    }

    public function test_ringkasan_sesuai_data_perjalanan(): void
    {
        $l = $this->laporan();
        Perjalanan::factory()->for($l)->create(['arah' => 'berangkat', 'status' => 'normal', 'penumpang' => 100, 'kargo_kg' => 10]);
        Perjalanan::factory()->for($l)->create(['arah' => 'berangkat', 'status' => 'cancel', 'penumpang' => 0, 'kargo_kg' => null]);
        Perjalanan::factory()->for($l)->create(['arah' => 'datang', 'status' => 'divert', 'penumpang' => 50, 'kargo_kg' => 5]);
        Perjalanan::factory()->for($l)->create(['arah' => 'datang', 'status' => 'delay', 'menit_delay' => 20, 'penumpang' => 30, 'kargo_kg' => 7]);

        $this->actingAs($this->operator())->get($this->url())
            ->assertInertia(fn (Assert $p) => $p
                ->has('perjalanans', 4)
                ->where('ringkasan.armada', 4)
                ->where('ringkasan.penumpang.berangkat', 100)
                ->where('ringkasan.penumpang.datang', 80)
                ->where('ringkasan.kargo.berangkat', 10)
                ->where('ringkasan.kargo.datang', 12)
                ->where('ringkasan.status.normal', 1)
                ->where('ringkasan.status.divert', 1)
                ->where('ringkasan.status.delay', 1)
                ->where('ringkasan.status.cancel', 1));
    }

    public function test_daftar_tanggal_lampau_menandai_belum_lapor(): void
    {
        $this->laporan(null, '2026-12-16'); // laporan dengan nol perjalanan: bukan Belum Lapor
        $this->laporan(Simpul::factory()->create(), '2026-12-15'); // simpul lain tidak dihitung

        $this->actingAs($this->operator())->get($this->url())
            ->assertInertia(fn (Assert $p) => $p
                ->where('riwayat.0', ['tanggal' => '2026-12-16', 'belum_lapor' => false])
                ->where('riwayat.1', ['tanggal' => '2026-12-15', 'belum_lapor' => true]));
    }

    public function test_pengubah_terakhir_tercatat_dan_diperbarui_saat_perjalanan_berubah(): void
    {
        $op = $this->operator();
        $admin = $this->akun('admin-pelaporan', ['name' => 'Admin Uji']);

        $this->travelTo('2026-12-17 21:00:00');
        $this->actingAs($op)->post($this->url().'/perjalanan', $this->data());
        $l = LaporanHarian::first();
        $this->assertSame($op->id, $l->diubah_oleh);
        $this->assertSame('2026-12-17 21:00:00', $l->diubah_pada->format('Y-m-d H:i:s'));

        $this->travelTo('2026-12-17 22:00:00');
        $this->actingAs($admin)->delete('/pelaporan/perjalanan/'.Perjalanan::first()->id);
        $this->assertSame($admin->id, $l->fresh()->diubah_oleh);

        $this->actingAs($admin)->get($this->url())
            ->assertInertia(fn (Assert $p) => $p->where('laporan.diubah_oleh', 'Admin Uji'));
        $this->actingAs($op)->get($this->url())
            ->assertInertia(fn (Assert $p) => $p->missing('laporan.diubah_oleh'));
    }
}
