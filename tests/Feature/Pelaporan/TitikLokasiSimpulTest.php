<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SimpulSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TitikLokasiSimpulTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    private function akun(string $role): User
    {
        $user = User::factory()->create([
            'username' => $role.'-uji',
            'email' => $role.'@uji.test',
            'simpul_id' => $role === 'operator-simpul' ? Simpul::factory()->create()->id : null,
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'nama' => 'Bandara Uji',
            'moda' => 'udara',
            'kabupaten_kota_id' => KabupatenKota::where('kode', '62.71')->value('id'),
            'tempat_id' => Tempat::factory()->create(['moda' => 'udara'])->id,
        ], $override);
    }

    public function test_titik_lokasi_disimpan_saat_menambah_simpul(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/simpul', $this->data(['latitude' => '-2.2254', 'longitude' => '113.9425']))
            ->assertSessionDoesntHaveErrors();

        $simpul = Simpul::firstWhere('nama', 'Bandara Uji');
        $this->assertEqualsWithDelta(-2.2254, $simpul->latitude, 0.000001);
        $this->assertEqualsWithDelta(113.9425, $simpul->longitude, 0.000001);
    }

    public function test_titik_lokasi_boleh_kosong(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/simpul', $this->data(['latitude' => null, 'longitude' => null]))
            ->assertSessionDoesntHaveErrors();

        $this->assertNull(Simpul::firstWhere('nama', 'Bandara Uji')->latitude);
    }

    public function test_lintang_dan_bujur_wajib_berpasangan(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/simpul', $this->data(['latitude' => '-2.2']))->assertSessionHasErrors('longitude');
        $this->post('/pelaporan/simpul', $this->data(['longitude' => '113.9']))->assertSessionHasErrors('latitude');
    }

    public function test_titik_di_luar_kalimantan_tengah_ditolak(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));

        // Tanda minus lupa ditulis.
        $this->post('/pelaporan/simpul', $this->data(['latitude' => '2.2254', 'longitude' => '113.9425']))
            ->assertSessionHasErrors(['latitude' => 'Lintang di luar Kalimantan Tengah. Periksa tanda minus pada lintang.']);
        // Lintang dan bujur tertukar.
        $this->post('/pelaporan/simpul', $this->data(['latitude' => '113.9425', 'longitude' => '-2.2254']))
            ->assertSessionHasErrors(['latitude', 'longitude']);
        $this->post('/pelaporan/simpul', $this->data(['latitude' => 'abc', 'longitude' => '113.9']))
            ->assertSessionHasErrors('latitude');
    }

    public function test_pembaruan_mengubah_titik_lokasi(): void
    {
        $simpul = Simpul::factory()->create(['moda' => 'udara']);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/simpul/{$simpul->id}", $this->data(['latitude' => '-2.5', 'longitude' => '112.9']))
            ->assertSessionDoesntHaveErrors();

        $this->assertEqualsWithDelta(-2.5, $simpul->fresh()->latitude, 0.000001);
    }

    public function test_daftar_simpul_mengirim_titik_lokasi_untuk_form_ubah(): void
    {
        Simpul::factory()->create(['latitude' => -2.2254, 'longitude' => 113.9425]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->get('/pelaporan/simpul')
            ->assertInertia(fn (Assert $p) => $p
                ->where('simpuls.0.latitude', -2.2254)
                ->where('simpuls.0.longitude', 113.9425));
    }

    public function test_dashboard_mengirim_titik_lokasi_per_simpul(): void
    {
        Simpul::factory()->create(['nama' => 'Ada Titik', 'latitude' => -2.2254, 'longitude' => 113.9425]);
        Simpul::factory()->create(['nama' => 'Tanpa Titik']);

        $this->get('/dashboard-transportasi')->assertInertia(function (Assert $p) {
            $baris = collect($p->toArray()['props']['rekap']['simpul'])->keyBy('nama');
            $this->assertSame(-2.2254, $baris['Ada Titik']['latitude']);
            $this->assertSame(113.9425, $baris['Ada Titik']['longitude']);
            $this->assertNull($baris['Tanpa Titik']['latitude']);
        });
    }

    public function test_jumlah_simpul_tanpa_titik_lokasi_hanya_untuk_admin_pelaporan(): void
    {
        Simpul::factory()->create(['latitude' => -2.2254, 'longitude' => 113.9425]);
        Simpul::factory()->count(2)->create();

        $this->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $p) => $p->where('simpulTanpaTitikLokasi', null));

        $this->actingAs($this->akun('operator-simpul'))->get('/dashboard-transportasi')
            ->assertInertia(fn (Assert $p) => $p->where('simpulTanpaTitikLokasi', null));

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            // Akun operator dari langkah sebelumnya ikut membuat satu Simpul tanpa titik.
            $this->actingAs($this->akun($role))->get('/dashboard-transportasi')
                ->assertInertia(fn (Assert $p) => $p->where('simpulTanpaTitikLokasi', 3));
        }
    }

    public function test_jumlah_simpul_tanpa_titik_lokasi_mengikuti_filter(): void
    {
        Simpul::factory()->create(['moda' => 'udara']);
        Simpul::factory()->create(['moda' => 'darat']);

        $this->actingAs($this->akun('admin-pelaporan'))->get('/dashboard-transportasi?moda=darat')
            ->assertInertia(fn (Assert $p) => $p->where('simpulTanpaTitikLokasi', 1));
    }

    public function test_seeder_mengisi_titik_lokasi_semua_simpul_di_kalimantan_tengah(): void
    {
        $this->seed(SimpulSeeder::class);

        foreach (Simpul::all() as $simpul) {
            $this->assertNotNull($simpul->latitude, $simpul->nama);
            $this->assertTrue($simpul->latitude >= -3.6 && $simpul->latitude <= 0.8, $simpul->nama);
            $this->assertTrue($simpul->longitude >= 110.7 && $simpul->longitude <= 115.9, $simpul->nama);
        }
    }
}
