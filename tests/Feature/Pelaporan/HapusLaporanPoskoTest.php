<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Dokumentasi;
use App\Models\Instansi;
use App\Models\KabupatenKota;
use App\Models\KejadianMenonjol;
use App\Models\LaporanPosko;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HapusLaporanPoskoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Storage::fake('public');
        $this->travelTo(Carbon::parse('2026-12-24 10:00:00', 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.fake()->unique()->numerify('###'), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operator(): User
    {
        return $this->akun('operator-posko', ['kabupaten_kota_id' => KabupatenKota::where('nama', 'Kota Palangka Raya')->firstOrFail()->id]);
    }

    private function posko(): Posko
    {
        $posko = Posko::factory()->create(['kabupaten_kota_id' => KabupatenKota::where('nama', 'Kota Palangka Raya')->firstOrFail()->id]);
        $posko->masaOperasionals()->create(['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2027-01-05']);

        return $posko;
    }

    private function laporan(Posko $posko, string $tanggal = '2026-12-24'): LaporanPosko
    {
        return LaporanPosko::create([
            'posko_id' => $posko->id, 'tanggal' => $tanggal,
            'kondisi_lalu_lintas' => 'lancar', 'kondisi_cuaca' => 'cerah',
        ]);
    }

    private function url(Posko $posko, string $tanggal = '2026-12-24'): string
    {
        return "/pelaporan/laporan-posko/{$posko->id}/{$tanggal}";
    }

    public function test_admin_pelaporan_dan_superadmin_menghapus_laporan_permanen(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $posko = $this->posko();
            $this->laporan($posko);

            $this->actingAs($this->akun($role))->delete($this->url($posko))
                ->assertRedirect('/pelaporan/laporan-posko')->assertSessionHas('success');

            $this->assertSame(0, LaporanPosko::where('posko_id', $posko->id)->count());
        }
    }

    public function test_operator_posko_dan_tamu_tidak_boleh_menghapus(): void
    {
        $posko = $this->posko();
        $this->laporan($posko);

        $this->delete($this->url($posko))->assertRedirect();
        $this->actingAs($this->operator())->delete($this->url($posko))->assertForbidden();
        $this->actingAs($this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]))->delete($this->url($posko))->assertForbidden();

        $this->assertSame(1, LaporanPosko::count());
    }

    public function test_personil_dan_foto_laporan_ikut_terhapus_tetapi_kejadian_menonjol_tetap(): void
    {
        $posko = $this->posko();
        $laporan = $this->laporan($posko);
        $instansi = Instansi::factory()->create();
        $laporan->personils()->create(['instansi_id' => $instansi->id, 'jumlah' => 4]);

        $path = 'pelaporan/dokumentasi/'.uniqid().'.jpg';
        Storage::disk('public')->put($path, 'x');
        $laporan->dokumentasis()->create(['path' => $path]);

        $kejadian = KejadianMenonjol::forceCreate([
            'posko_id' => $posko->id, 'tanggal' => '2026-12-24', 'waktu' => '08:00', 'judul' => 'Pohon tumbang', 'uraian' => 'Jalan tertutup',
        ]);

        $this->actingAs($this->akun('admin-pelaporan'))->delete($this->url($posko))->assertRedirect();

        $this->assertSame(0, LaporanPosko::count());
        $this->assertDatabaseCount('laporan_posko_personils', 0);
        $this->assertSame(0, Dokumentasi::count());
        Storage::disk('public')->assertMissing($path);
        $this->assertTrue(KejadianMenonjol::whereKey($kejadian->id)->exists());
    }

    public function test_tanpa_batas_tanggal_dan_tanggal_kembali_belum_lapor(): void
    {
        $posko = $this->posko();
        $this->laporan($posko, '2026-12-21');
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->delete($this->url($posko, '2026-12-21'))->assertRedirect();

        $this->actingAs($admin)->get($this->url($posko, '2026-12-21'))->assertInertia(fn (Assert $p) => $p
            ->where('laporan.kondisi_lalu_lintas', null));
    }

    public function test_menghapus_laporan_yang_tidak_ada_memberi_404(): void
    {
        $posko = $this->posko();

        $this->actingAs($this->akun('admin-pelaporan'))->delete($this->url($posko))->assertNotFound();
    }

    public function test_bisa_hapus_hanya_untuk_admin_dan_bila_barisnya_ada(): void
    {
        $posko = $this->posko();
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->get($this->url($posko))->assertInertia(fn (Assert $p) => $p->where('bisaHapus', false));

        $this->laporan($posko);
        $this->actingAs($admin)->get($this->url($posko))->assertInertia(fn (Assert $p) => $p->where('bisaHapus', true));
        $this->actingAs($this->akun('superadmin'))->get($this->url($posko))->assertInertia(fn (Assert $p) => $p->where('bisaHapus', true));
        $this->actingAs($this->operator())->get($this->url($posko))->assertInertia(fn (Assert $p) => $p->where('bisaHapus', false));
    }
}
