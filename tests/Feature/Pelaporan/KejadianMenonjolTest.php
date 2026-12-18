<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Moda;
use App\Models\KejadianMenonjol;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class KejadianMenonjolTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00'); // WIB, hari ini = 2026-12-17
        $this->simpul = Simpul::factory()->create(['nama' => 'Bandara Uji', 'moda' => Moda::Udara]);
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
        return array_merge(['judul' => 'Kabut tebal', 'uraian' => 'Jarak pandang 500 m.', 'waktu' => '06:30'], $o);
    }

    private function kejadian(array $o = []): KejadianMenonjol
    {
        return KejadianMenonjol::forceCreate(array_merge([
            'simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-17', 'waktu' => '06:30',
            'judul' => 'Kabut tebal', 'uraian' => 'Jarak pandang 500 m.',
        ], $o));
    }

    private function url(string $tanggal = '2026-12-17', ?Simpul $s = null): string
    {
        return '/pelaporan/laporan/'.($s ?? $this->simpul)->id.'/'.$tanggal.'/kejadian';
    }

    private function publik(string $query = ''): array
    {
        $props = null;
        $this->get('/dashboard-transportasi'.$query)->assertOk()
            ->assertInertia(function (Assert $page) use (&$props) {
                $props = $page->toArray()['props'];
            });

        return $props;
    }

    // --- Operator: buat, ubah, hapus ------------------------------------------------------

    public function test_operator_mencatat_kejadian_untuk_simpulnya_dan_satu_tanggal_boleh_banyak(): void
    {
        $op = $this->operator();
        $this->actingAs($op)->post($this->url(), $this->data())->assertRedirect();
        $this->actingAs($op)->post($this->url(), $this->data(['judul' => 'Hujan lebat']))->assertRedirect();

        $this->assertSame(2, KejadianMenonjol::where('simpul_id', $this->simpul->id)->where('tanggal', '2026-12-17')->count());
        $this->assertDatabaseHas('kejadian_menonjols', ['judul' => 'Kabut tebal', 'waktu' => '06:30', 'is_hidden' => false]);
    }

    public function test_operator_ditolak_untuk_simpul_lain(): void
    {
        $lain = Simpul::factory()->create();
        $k = $this->kejadian(['simpul_id' => $lain->id]);
        $op = $this->operator();

        $this->actingAs($op)->post($this->url('2026-12-17', $lain), $this->data())->assertForbidden();
        $this->actingAs($op)->put('/pelaporan/kejadian/'.$k->id, $this->data(['judul' => 'X']))->assertForbidden();
        $this->actingAs($op)->delete('/pelaporan/kejadian/'.$k->id)->assertForbidden();

        $this->assertSame(1, KejadianMenonjol::count());
        $this->assertSame('Kabut tebal', $k->fresh()->judul);
    }

    public function test_operator_mengubah_dan_menghapus_kejadian_simpulnya(): void
    {
        $k = $this->kejadian();
        $op = $this->operator();

        $this->actingAs($op)->put('/pelaporan/kejadian/'.$k->id, $this->data(['judul' => 'Kabut hilang', 'waktu' => '08:00']))->assertRedirect();
        $this->assertSame('Kabut hilang', $k->fresh()->judul);
        $this->assertSame('08:00', $k->fresh()->waktu);

        $this->actingAs($op)->delete('/pelaporan/kejadian/'.$k->id)->assertRedirect();
        $this->assertDatabaseMissing('kejadian_menonjols', ['id' => $k->id]);
    }

    public function test_tanggal_tidak_boleh_di_masa_depan(): void
    {
        $this->actingAs($this->operator())->post($this->url('2026-12-18'), $this->data())->assertNotFound();
        $this->assertSame(0, KejadianMenonjol::count());
    }

    public function test_judul_dan_uraian_wajib_dan_waktu_wajib_berformat_jam(): void
    {
        $this->actingAs($this->operator())
            ->post($this->url(), ['judul' => '', 'uraian' => '', 'waktu' => '25:99'])
            ->assertSessionHasErrors(['judul', 'uraian', 'waktu']);
        $this->assertSame(0, KejadianMenonjol::count());
    }

    public function test_pembuatan_tidak_membuat_laporan_harian(): void
    {
        $this->actingAs($this->operator())->post($this->url('2026-12-16'), $this->data())->assertRedirect();
        $this->assertDatabaseMissing('laporan_harians', ['simpul_id' => $this->simpul->id]);
    }

    // --- Sembunyikan / tampilkan ----------------------------------------------------------

    public function test_operator_tidak_bisa_mengubah_penanda_sembunyi_baik_lewat_rute_maupun_input(): void
    {
        $k = $this->kejadian();
        $op = $this->operator();

        $this->actingAs($op)->patch('/pelaporan/kejadian/'.$k->id.'/sembunyikan')->assertForbidden();
        $this->actingAs($op)->put('/pelaporan/kejadian/'.$k->id, $this->data(['is_hidden' => true]))->assertRedirect();
        $this->assertFalse($k->fresh()->is_hidden);

        $k->forceFill(['is_hidden' => true])->save();
        $this->actingAs($op)->patch('/pelaporan/kejadian/'.$k->id.'/tampilkan')->assertForbidden();
        $this->actingAs($op)->put('/pelaporan/kejadian/'.$k->id, $this->data())->assertRedirect();
        $this->assertTrue($k->fresh()->is_hidden);
    }

    #[DataProvider('peranPengelola')]
    public function test_pengelola_mengubah_kejadian_simpul_mana_pun_dan_menyembunyikannya(string $peran): void
    {
        $k = $this->kejadian();
        $pengelola = $this->akun($peran);

        $this->actingAs($pengelola)->put('/pelaporan/kejadian/'.$k->id, $this->data(['judul' => 'Disunting']))->assertRedirect();
        $this->assertSame('Disunting', $k->fresh()->judul);

        $this->actingAs($pengelola)->patch('/pelaporan/kejadian/'.$k->id.'/sembunyikan')->assertRedirect();
        $this->assertTrue($k->fresh()->is_hidden);

        $this->actingAs($pengelola)->patch('/pelaporan/kejadian/'.$k->id.'/tampilkan')->assertRedirect();
        $this->assertFalse($k->fresh()->is_hidden);
        $this->assertDatabaseHas('kejadian_menonjols', ['id' => $k->id]);
    }

    public static function peranPengelola(): array
    {
        return [['admin-pelaporan'], ['superadmin']];
    }

    public function test_halaman_laporan_menampilkan_kejadian_hari_itu_termasuk_yang_disembunyikan(): void
    {
        $this->kejadian(['judul' => 'Tampil']);
        $this->kejadian(['judul' => 'Tersembunyi', 'is_hidden' => true]);
        $this->kejadian(['judul' => 'Hari lain', 'tanggal' => '2026-12-16']);

        $this->actingAs($this->operator())->get('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17')
            ->assertInertia(fn (Assert $p) => $p
                ->has('kejadian', 2)
                ->where('bisaSembunyikan', false));
    }

    // --- Dashboard publik -----------------------------------------------------------------

    public function test_dashboard_publik_hanya_memuat_kejadian_tidak_tersembunyi_dalam_rentang_terbaru_dulu(): void
    {
        $this->kejadian(['judul' => 'Lama', 'tanggal' => '2026-12-15', 'waktu' => '09:00']);
        $this->kejadian(['judul' => 'Pagi', 'tanggal' => '2026-12-16', 'waktu' => '06:00']);
        $this->kejadian(['judul' => 'Siang', 'tanggal' => '2026-12-16', 'waktu' => '12:00']);
        $this->kejadian(['judul' => 'Rahasia', 'tanggal' => '2026-12-16', 'is_hidden' => true]);
        $this->kejadian(['judul' => 'Luar rentang', 'tanggal' => '2026-12-01']);

        $kejadian = $this->publik('?dari=2026-12-15&sampai=2026-12-17')['kejadian'];

        $this->assertSame(['Siang', 'Pagi', 'Lama'], array_column($kejadian, 'judul'));
        $this->assertSame(
            ['id', 'tanggal', 'waktu', 'judul', 'uraian', 'sumber', 'simpul', 'label', 'kabupaten_kota'],
            array_keys($kejadian[0]),
        );
        $this->assertSame('Bandara Uji', $kejadian[0]['simpul']);
        $this->assertSame('2026-12-16', $kejadian[0]['tanggal']);
        $this->assertStringNotContainsString('Rahasia', json_encode($this->publik('?dari=2026-12-15&sampai=2026-12-17')));
    }

    public function test_dashboard_publik_mengikuti_filter_moda_dan_simpul(): void
    {
        $laut = Simpul::factory()->create(['nama' => 'Pelabuhan Uji', 'moda' => Moda::LautSungai]);
        $this->kejadian(['judul' => 'Udara']);
        $this->kejadian(['judul' => 'Laut', 'simpul_id' => $laut->id]);

        $semua = array_column($this->publik()['kejadian'], 'judul');
        sort($semua);
        $this->assertSame(['Laut', 'Udara'], $semua);

        $this->assertSame(['Laut'], array_column($this->publik('?moda=laut_sungai')['kejadian'], 'judul'));
        $this->assertSame(['Udara'], array_column($this->publik('?simpul='.$this->simpul->id)['kejadian'], 'judul'));
    }
}
