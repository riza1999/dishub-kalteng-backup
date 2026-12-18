<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\LaporanHarian;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\PanduanDemoSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PanduanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.fake()->unique()->numerify('###'), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operatorSimpul(): User
    {
        return $this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]);
    }

    private function operatorPosko(): User
    {
        return $this->akun('operator-posko', ['kabupaten_kota_id' => KabupatenKota::firstOrFail()->id]);
    }

    public function test_operator_simpul_membuka_panduan_simpul_dan_ditolak_di_panduan_posko(): void
    {
        $operator = $this->operatorSimpul();

        $this->actingAs($operator)->get('/pelaporan/panduan/simpul')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Panduan/Simpul'));

        $this->actingAs($operator)->get('/pelaporan/panduan/posko')->assertForbidden();
    }

    public function test_operator_posko_membuka_panduan_posko_dan_ditolak_di_panduan_simpul(): void
    {
        $operator = $this->operatorPosko();

        $this->actingAs($operator)->get('/pelaporan/panduan/posko')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Panduan/Posko'));

        $this->actingAs($operator)->get('/pelaporan/panduan/simpul')->assertForbidden();
    }

    public function test_admin_dan_superadmin_membuka_kedua_panduan(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $admin = $this->akun($role);

            $this->actingAs($admin)->get('/pelaporan/panduan/simpul')->assertOk();
            $this->actingAs($admin)->get('/pelaporan/panduan/posko')->assertOk();
        }
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/pelaporan/panduan')->assertRedirect();
        $this->get('/pelaporan/panduan/simpul')->assertRedirect();
        $this->get('/pelaporan/panduan/posko')->assertRedirect();
    }

    public function test_halaman_panduan_mengarahkan_operator_sesuai_peran(): void
    {
        $this->actingAs($this->operatorSimpul())->get('/pelaporan/panduan')
            ->assertRedirect('/pelaporan/panduan/simpul');

        $this->actingAs($this->operatorPosko())->get('/pelaporan/panduan')
            ->assertRedirect('/pelaporan/panduan/posko');
    }

    public function test_admin_melihat_pilihan_dua_panduan(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/panduan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Panduan/Index'));
    }

    public function test_seeder_demo_menyiapkan_akun_dan_data_untuk_screenshot(): void
    {
        $this->seed(PanduanDemoSeeder::class);
        $this->seed(PanduanDemoSeeder::class); // aman dijalankan ulang

        $simpul = User::where('username', PanduanDemoSeeder::USERNAME_SIMPUL)->firstOrFail();
        $posko = User::where('username', PanduanDemoSeeder::USERNAME_POSKO)->firstOrFail();
        $this->assertTrue($simpul->hasRole('operator-simpul'));
        $this->assertTrue($posko->hasRole('operator-posko'));

        $hariIni = now('Asia/Jakarta')->toDateString();
        $this->assertFalse(LaporanHarian::where('simpul_id', $simpul->simpul_id)->whereDate('tanggal', $hariIni)->exists(), 'Laporan hari ini harus kosong.');
        $this->assertSame(PanduanDemoSeeder::RIWAYAT_HARI, LaporanHarian::where('simpul_id', $simpul->simpul_id)->whereHas('perjalanans')->count());
        $this->assertSame(3, $simpul->simpul->jadwalRutins()->count());

        $this->assertSame(2, Posko::where('kabupaten_kota_id', $posko->kabupaten_kota_id)->count());
        $km20 = Posko::where('nama', 'Posko Rest Area Km 20')->firstOrFail();
        $this->assertNotNull($km20->masaBerjalanAtauBerikutnya(now('Asia/Jakarta')->startOfDay()->toImmutable()));
        $this->assertNotEmpty($km20->tanggalBelumLapor(now('Asia/Jakarta')->startOfDay()->toImmutable()), 'Harus ada tanggal Belum Lapor.');

        $this->actingAs($simpul)->get('/pelaporan/beranda')->assertOk();
        $this->actingAs($posko)->get('/pelaporan/posko')->assertOk();
    }

    /** Setiap langkah punya id unik, judul, isi, dan gambar yang sudah ada di public/images/panduan. */
    public function test_setiap_gambar_langkah_ada_di_public(): void
    {
        foreach (['simpul', 'posko'] as $peran) {
            $langkah = json_decode(file_get_contents(resource_path("js/pelaporan/panduan/$peran.json")), true, flags: JSON_THROW_ON_ERROR);

            $this->assertNotEmpty($langkah, "Panduan $peran kosong.");
            $this->assertSame(count($langkah), count(array_unique(array_column($langkah, 'id'))), "Id langkah $peran harus unik.");

            foreach ($langkah as $l) {
                $this->assertNotEmpty($l['judul'] ?? null, "Langkah {$l['id']} tanpa judul.");
                $this->assertNotEmpty($l['isi'] ?? null, "Langkah {$l['id']} tanpa isi.");
                if (! empty($l['gambar'])) {
                    $this->assertFileExists(public_path("images/panduan/$peran/{$l['gambar']}"), "Gambar langkah {$l['id']} ($peran) tidak ada.");
                }
            }
        }
    }
}
