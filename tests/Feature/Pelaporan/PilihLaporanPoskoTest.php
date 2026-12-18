<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\KondisiCuaca;
use App\Enums\KondisiLaluLintas;
use App\Models\KabupatenKota;
use App\Models\LaporanPosko;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PilihLaporanPoskoTest extends TestCase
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

    private function akun(string $role): User
    {
        $user = User::factory()->create(['username' => $role.'-'.uniqid(), 'email' => null]);
        $user->assignRole($role);

        return $user;
    }

    private function posko(string $nama, string $mulai = '2026-12-10', string $selesai = '2027-01-05', array $o = []): Posko
    {
        $posko = Posko::factory()->create(['nama' => $nama] + $o);
        $posko->masaOperasionals()->create(['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai]);

        return $posko;
    }

    private function lapor(Posko $posko, string $tanggal, bool $lengkap = true): void
    {
        LaporanPosko::create([
            'posko_id' => $posko->id, 'tanggal' => $tanggal,
            'kondisi_lalu_lintas' => $lengkap ? KondisiLaluLintas::cases()[0] : null,
            'kondisi_cuaca' => $lengkap ? KondisiCuaca::cases()[0] : null,
        ]);
    }

    public function test_hanya_admin_dan_superadmin_membuka_halaman(): void
    {
        $this->get('/pelaporan/laporan-posko')->assertRedirect();
        $operatorPosko = $this->akun('operator-posko');
        $operatorPosko->update(['kabupaten_kota_id' => KabupatenKota::where('nama', 'Kota Palangka Raya')->value('id')]);
        $operatorSimpul = $this->akun('operator-simpul');
        $operatorSimpul->update(['simpul_id' => Simpul::factory()->create()->id]);
        foreach ([$operatorPosko, $operatorSimpul] as $akun) {
            $this->actingAs($akun)->get('/pelaporan/laporan-posko')->assertForbidden();
        }
        foreach (['admin-pelaporan', 'superadmin'] as $peran) {
            $this->actingAs($this->akun($peran))->get('/pelaporan/laporan-posko')->assertOk();
        }
    }

    public function test_memuat_posko_aktif_dengan_status_tujuh_hari_berakhir_hari_ini(): void
    {
        $a = $this->posko('Posko A');
        $this->lapor($a, '2026-12-24');
        $this->lapor($a, '2026-12-22', lengkap: false);
        $this->posko('Posko Nonaktif', o: ['is_active' => false]);

        $props = $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/laporan-posko')
            ->assertOk()->viewData('page')['props'];

        $this->assertSame(['2026-12-18', '2026-12-19', '2026-12-20', '2026-12-21', '2026-12-22', '2026-12-23', '2026-12-24'], $props['hari']);
        $this->assertSame('2026-12-24', $props['hariIni']);
        $this->assertSame(['Posko A'], array_column($props['poskos'], 'nama'));
        // Status per hari: melapor / belum / null (di luar Masa Operasional); laporan setengah terisi tetap Belum Lapor.
        $this->assertSame([false, false, false, false, false, false, true], $props['poskos'][0]['melapor']);
        $this->assertSame('Kota Palangka Raya', $props['poskos'][0]['kabupaten_kota']);
    }

    public function test_hari_di_luar_masa_operasional_bernilai_null(): void
    {
        $this->posko('Posko Baru', '2026-12-22', '2027-01-05');

        $props = $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/laporan-posko')->viewData('page')['props'];

        $this->assertSame([null, null, null, null, false, false, false], $props['poskos'][0]['melapor']);
    }

    public function test_query_sampai_menggeser_jendela_dan_tanggal_masa_depan_diabaikan(): void
    {
        $this->posko('Posko A');
        $admin = $this->akun('admin-pelaporan');

        $props = $this->actingAs($admin)->get('/pelaporan/laporan-posko?sampai=2026-12-20')->viewData('page')['props'];
        $this->assertSame('2026-12-14', $props['hari'][0]);
        $this->assertSame('2026-12-20', $props['hari'][6]);

        $props = $this->actingAs($admin)->get('/pelaporan/laporan-posko?sampai=2027-01-30')->viewData('page')['props'];
        $this->assertSame('2026-12-24', $props['hari'][6]);
    }

    public function test_posko_diurutkan_menurut_kabupaten_kota_lalu_nama(): void
    {
        $kobar = KabupatenKota::where('nama', 'Kabupaten Kotawaringin Barat')->firstOrFail()->id;
        $this->posko('Posko Z');
        $this->posko('Posko B', o: ['kabupaten_kota_id' => $kobar]);
        $this->posko('Posko A');

        $props = $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/laporan-posko')->viewData('page')['props'];

        $this->assertSame(['Posko B', 'Posko A', 'Posko Z'], array_column($props['poskos'], 'nama'));
    }
}
