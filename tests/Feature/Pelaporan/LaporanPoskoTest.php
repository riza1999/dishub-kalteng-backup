<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\LaporanPosko;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LaporanPoskoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo(Carbon::parse('2026-12-24 10:00:00', 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function kab(string $nama = 'Kota Palangka Raya'): KabupatenKota
    {
        return KabupatenKota::where('nama', $nama)->firstOrFail();
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.fake()->unique()->numerify('###'), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operator(string $kab = 'Kota Palangka Raya'): User
    {
        return $this->akun('operator-posko', ['kabupaten_kota_id' => $this->kab($kab)->id]);
    }

    private function posko(string $kab = 'Kota Palangka Raya', string $mulai = '2026-12-20', string $selesai = '2027-01-05'): Posko
    {
        $posko = Posko::factory()->create(['kabupaten_kota_id' => $this->kab($kab)->id]);
        $posko->masaOperasionals()->create(['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai]);

        return $posko;
    }

    private function url(Posko $posko, string $tanggal): string
    {
        return "/pelaporan/laporan-posko/{$posko->id}/{$tanggal}";
    }

    private function isian(array $o = []): array
    {
        return array_merge([
            'kondisi_lalu_lintas' => 'ramai_lancar',
            'kondisi_cuaca' => 'hujan',
            'pengunjung_posko' => 10,
            'pelayanan_kesehatan' => 2,
            'pelayanan_informasi' => 5,
            'penggunaan_rest_area' => 7,
            'catatan_petugas' => 'Jalan licin di Km 22',
        ], $o);
    }

    public function test_akses_dibatasi_per_daerah_dan_operator_simpul_ditolak(): void
    {
        $posko = $this->posko();
        $url = $this->url($posko, '2026-12-24');

        $this->get($url)->assertRedirect();
        $simpul = $this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]);
        $this->actingAs($simpul)->get($url)->assertForbidden();
        $this->actingAs($simpul)->put($url, $this->isian())->assertForbidden();

        $lain = $this->operator('Kabupaten Kotawaringin Barat');
        $this->actingAs($lain)->get($url)->assertForbidden();
        $this->actingAs($lain)->put($url, $this->isian())->assertForbidden();

        $this->actingAs($this->operator())->get($url)->assertOk();
        $this->actingAs($this->akun('admin-pelaporan'))->get($url)->assertOk();
        $this->assertSame(0, LaporanPosko::count());
    }

    public function test_menyimpan_isian_rutin_dan_mencatat_pengubah(): void
    {
        $posko = $this->posko();
        $operator = $this->operator();

        $this->actingAs($operator)->put($this->url($posko, '2026-12-24'), $this->isian())
            ->assertRedirect($this->url($posko, '2026-12-24'))->assertSessionHasNoErrors();

        $laporan = LaporanPosko::firstOrFail();
        $this->assertSame($posko->id, $laporan->posko_id);
        $this->assertSame('ramai_lancar', $laporan->kondisi_lalu_lintas->value);
        $this->assertSame('hujan', $laporan->kondisi_cuaca->value);
        $this->assertSame([10, 2, 5, 7], [$laporan->pengunjung_posko, $laporan->pelayanan_kesehatan, $laporan->pelayanan_informasi, $laporan->penggunaan_rest_area]);
        $this->assertSame($operator->id, $laporan->diubah_oleh);
        $this->assertNotNull($laporan->diubah_pada);

        $this->actingAs($operator)->get($this->url($posko, '2026-12-24'))->assertInertia(fn (Assert $p) => $p
            ->component('Posko/Laporan')
            ->where('laporan.kondisi_lalu_lintas', 'ramai_lancar')
            ->where('laporan.diubah_oleh', $operator->name)
            ->where('laporan.diubah_pada', '2026-12-24 10:00')
            ->where('laporan.catatan_petugas', 'Jalan licin di Km 22'));
    }

    public function test_hanya_satu_laporan_per_posko_per_tanggal(): void
    {
        $posko = $this->posko();
        $operator = $this->operator();

        $this->actingAs($operator)->put($this->url($posko, '2026-12-24'), $this->isian())->assertSessionHasNoErrors();
        $this->actingAs($operator)->put($this->url($posko, '2026-12-24'), $this->isian(['kondisi_cuaca' => 'cerah']))->assertSessionHasNoErrors();

        $this->assertSame(1, LaporanPosko::count());
        $this->assertSame('cerah', LaporanPosko::first()->kondisi_cuaca->value);
    }

    public function test_kondisi_wajib_dan_pilihannya_terbatas(): void
    {
        $posko = $this->posko();
        $url = $this->url($posko, '2026-12-24');
        $operator = $this->operator();

        $this->actingAs($operator)->put($url, $this->isian(['kondisi_lalu_lintas' => '']))->assertSessionHasErrors('kondisi_lalu_lintas');
        $this->actingAs($operator)->put($url, $this->isian(['kondisi_cuaca' => null]))->assertSessionHasErrors('kondisi_cuaca');
        $this->actingAs($operator)->put($url, $this->isian(['kondisi_lalu_lintas' => 'banjir']))->assertSessionHasErrors('kondisi_lalu_lintas');
        $this->actingAs($operator)->put($url, $this->isian(['kondisi_cuaca' => 'salju']))->assertSessionHasErrors('kondisi_cuaca');
        $this->assertSame(0, LaporanPosko::count());

        foreach (['lengang', 'lancar', 'ramai_lancar', 'ramai_padat', 'padat_merayap', 'macet', 'macet_total'] as $nilai) {
            $this->actingAs($operator)->put($url, $this->isian(['kondisi_lalu_lintas' => $nilai]))->assertSessionHasNoErrors();
        }
        foreach (['cerah', 'berawan', 'hujan', 'ekstrem'] as $nilai) {
            $this->actingAs($operator)->put($url, $this->isian(['kondisi_cuaca' => $nilai]))->assertSessionHasNoErrors();
        }
    }

    public function test_pelayanan_bilangan_bulat_tidak_negatif_dan_default_nol(): void
    {
        $posko = $this->posko();
        $url = $this->url($posko, '2026-12-24');
        $operator = $this->operator();

        foreach (['pengunjung_posko', 'pelayanan_kesehatan', 'pelayanan_informasi', 'penggunaan_rest_area'] as $kolom) {
            $this->actingAs($operator)->put($url, $this->isian([$kolom => -1]))->assertSessionHasErrors($kolom);
            $this->actingAs($operator)->put($url, $this->isian([$kolom => '2.5']))->assertSessionHasErrors($kolom);
            $this->actingAs($operator)->put($url, $this->isian([$kolom => 'abc']))->assertSessionHasErrors($kolom);
        }
        $this->assertSame(0, LaporanPosko::count());

        $this->actingAs($operator)->put($url, ['kondisi_lalu_lintas' => 'lancar', 'kondisi_cuaca' => 'cerah'])->assertSessionHasNoErrors();
        $laporan = LaporanPosko::firstOrFail();
        $this->assertSame([0, 0, 0, 0], [$laporan->pengunjung_posko, $laporan->pelayanan_kesehatan, $laporan->pelayanan_informasi, $laporan->penggunaan_rest_area]);
        $this->assertNull($laporan->catatan_petugas);
    }

    public function test_tanggal_besok_ditolak_dan_tanggal_di_luar_masa_operasional_ditolak(): void
    {
        $posko = $this->posko('Kota Palangka Raya', '2026-12-20', '2027-01-05');
        $operator = $this->operator();

        $this->actingAs($operator)->get($this->url($posko, '2026-12-25'))->assertNotFound();
        $this->actingAs($operator)->put($this->url($posko, '2026-12-25'), $this->isian())->assertNotFound();
        $this->actingAs($operator)->put($this->url($posko, '2026-12-19'), $this->isian())->assertSessionHasErrors('tanggal');
        $this->actingAs($operator)->get($this->url($posko, '2026-12-19'))->assertNotFound();
        $this->actingAs($operator)->put($this->url($posko, 'bukan-tanggal'), $this->isian())->assertNotFound();
        $this->assertSame(0, LaporanPosko::count());
    }

    public function test_tanggal_lampau_dalam_masa_operasional_tetap_bisa_diubah(): void
    {
        $posko = $this->posko();
        $operator = $this->operator();

        $this->actingAs($operator)->put($this->url($posko, '2026-12-21'), $this->isian())->assertSessionHasNoErrors();
        $this->travelTo(Carbon::parse('2027-01-03 09:00:00', 'Asia/Jakarta'));
        $this->actingAs($operator)->put($this->url($posko, '2026-12-21'), $this->isian(['kondisi_cuaca' => 'cerah']))->assertSessionHasNoErrors();

        $this->assertSame('cerah', LaporanPosko::firstOrFail()->kondisi_cuaca->value);
    }

    public function test_membuka_halaman_laporan_tidak_membuat_laporan_dan_catatan_tersembunyi_dari_luar(): void
    {
        $posko = $this->posko();
        $this->actingAs($this->operator())->get($this->url($posko, '2026-12-24'))
            ->assertInertia(fn (Assert $p) => $p->where('laporan.kondisi_lalu_lintas', null)->where('laporan.pengunjung_posko', 0));
        $this->assertSame(0, LaporanPosko::count());
    }

    public function test_beranda_menampilkan_belum_lapor_per_posko_per_tanggal(): void
    {
        $posko = $this->posko('Kota Palangka Raya', '2026-12-22', '2027-01-05');
        $nonaktif = $this->posko();
        $nonaktif->update(['is_active' => false]);
        $operator = $this->operator();

        // 22: lengkap. 23: baris kosong. 24 (hari ini): tidak ada baris.
        $lengkap = LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-22']);
        $lengkap->forceFill(['kondisi_lalu_lintas' => 'lancar', 'kondisi_cuaca' => 'cerah'])->save();
        LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-23']);

        $this->actingAs($operator)->get('/pelaporan/posko')->assertInertia(fn (Assert $p) => $p
            ->component('Posko/Beranda')
            ->has('poskos', 2)
            ->where('poskos.0.id', $posko->id)
            ->where('poskos.0.belum_lapor', ['2026-12-24', '2026-12-23'])
            ->where('poskos.1.belum_lapor', []));
    }

    public function test_laporan_di_luar_masa_tidak_dihitung_belum_lapor_dan_posko_tanpa_masa_kosong(): void
    {
        $posko = $this->posko('Kota Palangka Raya', '2026-12-24', '2026-12-26');
        $this->actingAs($this->operator())->get('/pelaporan/posko')
            ->assertInertia(fn (Assert $p) => $p->where('poskos.0.belum_lapor', ['2026-12-24']));
    }

    public function test_masa_operasional_tidak_boleh_dipersempit_atau_dihapus_sampai_memotong_laporan(): void
    {
        $posko = $this->posko('Kota Palangka Raya', '2026-12-20', '2026-12-30');
        $masa = $posko->masaOperasionals()->first();
        LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-21']);
        LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-23']);
        $admin = $this->akun('admin-pelaporan');
        $base = "/pelaporan/kelola-posko/{$posko->id}/masa-operasional/{$masa->id}";

        $this->actingAs($admin)->put($base, ['tanggal_mulai' => '2026-12-22', 'tanggal_selesai' => '2026-12-30'])
            ->assertSessionHasErrors('tanggal_selesai');
        $this->assertStringContainsString('21 Des 2026', session('errors')->first('tanggal_selesai'));
        $this->assertSame('2026-12-20', $masa->fresh()->tanggal_mulai->format('Y-m-d'));

        $this->actingAs($admin)->delete($base)->assertSessionHasErrors('masa');
        $this->assertNotNull($masa->fresh());

        // Dipersempit tanpa memotong laporan: boleh.
        $this->actingAs($admin)->put($base, ['tanggal_mulai' => '2026-12-21', 'tanggal_selesai' => '2026-12-23'])->assertSessionHasNoErrors();
        $this->assertSame('2026-12-23', $masa->fresh()->tanggal_selesai->format('Y-m-d'));
    }

    public function test_masa_boleh_dihapus_bila_tanggal_berlaporan_masih_tercakup_masa_lain(): void
    {
        $posko = $this->posko('Kota Palangka Raya', '2026-12-20', '2026-12-22');
        $kedua = $posko->masaOperasionals()->create(['tanggal_mulai' => '2026-12-23', 'tanggal_selesai' => '2026-12-26']);
        LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-21']);

        $this->actingAs($this->akun('admin-pelaporan'))->delete("/pelaporan/kelola-posko/{$posko->id}/masa-operasional/{$kedua->id}")->assertSessionHasNoErrors();
        $this->assertSame(1, $posko->masaOperasionals()->count());
    }
}
