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

class SimpulTest extends TestCase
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

    public function test_daftar_simpul_tampil_untuk_admin_pelaporan_dan_superadmin(): void
    {
        Simpul::factory()->count(2)->create();

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role))
                ->get('/pelaporan/simpul')
                ->assertOk()
                ->assertInertia(fn (Assert $p) => $p->component('Simpul/Index')->has('simpuls', 2));
        }
    }

    public function test_daftar_menyertakan_simpul_nonaktif(): void
    {
        Simpul::factory()->create(['is_active' => false]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->get('/pelaporan/simpul')
            ->assertInertia(fn (Assert $p) => $p->has('simpuls', 1)->where('simpuls.0.is_active', false));
    }

    public function test_peran_lain_dan_tamu_ditolak_di_semua_halaman(): void
    {
        $simpul = Simpul::factory()->create();
        $endpoints = [
            ['get', '/pelaporan/simpul'],
            ['get', '/pelaporan/simpul/create'],
            ['post', '/pelaporan/simpul'],
            ['get', "/pelaporan/simpul/{$simpul->id}/edit"],
            ['put', "/pelaporan/simpul/{$simpul->id}"],
            ['patch', "/pelaporan/simpul/{$simpul->id}/nonaktifkan"],
            ['patch', "/pelaporan/simpul/{$simpul->id}/aktifkan"],
        ];

        foreach (['admin', 'operator-simpul'] as $role) {
            $user = $this->akun($role);
            foreach ($endpoints as [$method, $url]) {
                $this->actingAs($user)->$method($url, $this->data())->assertForbidden();
            }
        }

        auth()->logout();
        foreach ($endpoints as [$method, $url]) {
            $this->$method($url, $this->data())->assertRedirect(route('pelaporan.login'));
        }
        $this->assertDatabaseCount('simpuls', 2); // satu Simpul uji, satu milik operator-simpul uji
        $this->assertTrue($simpul->fresh()->is_active);
    }

    public function test_admin_pelaporan_menambah_simpul(): void
    {
        $data = $this->data();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/simpul', $data)
            ->assertRedirect(route('pelaporan.simpul.index'));

        $this->assertDatabaseHas('simpuls', $data + ['is_active' => true]);
    }

    public function test_superadmin_menambah_simpul(): void
    {
        $this->actingAs($this->akun('superadmin'))
            ->post('/pelaporan/simpul', $this->data(['moda' => 'laut_sungai', 'tempat_id' => Tempat::factory()->create(['moda' => 'laut_sungai'])->id]))
            ->assertRedirect(route('pelaporan.simpul.index'));

        $this->assertDatabaseHas('simpuls', ['nama' => 'Bandara Uji', 'moda' => 'laut_sungai']);
    }

    public function test_validasi_simpul(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/simpul', [])->assertSessionHasErrors(['nama', 'moda', 'kabupaten_kota_id', 'tempat_id']);
        $this->post('/pelaporan/simpul', $this->data(['moda' => 'antariksa']))->assertSessionHasErrors('moda');
        $this->post('/pelaporan/simpul', $this->data(['kabupaten_kota_id' => 'Kota Uji']))->assertSessionHasErrors('kabupaten_kota_id');
        $this->post('/pelaporan/simpul', $this->data(['kabupaten_kota_id' => 999999]))->assertSessionHasErrors('kabupaten_kota_id');
        $this->assertDatabaseCount('simpuls', 0);
    }

    public function test_simpul_wajib_terikat_ke_tempat_dengan_moda_yang_sama(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));
        $darat = Tempat::factory()->create(['moda' => 'darat']);

        $this->post('/pelaporan/simpul', $this->data(['tempat_id' => $darat->id]))->assertSessionHasErrors('tempat_id');
        $this->post('/pelaporan/simpul', $this->data(['tempat_id' => 999999]))->assertSessionHasErrors('tempat_id');
        $this->assertDatabaseCount('simpuls', 0);

        $this->post('/pelaporan/simpul', $this->data(['moda' => 'darat', 'tempat_id' => $darat->id]))->assertSessionDoesntHaveErrors();
        $this->assertDatabaseHas('simpuls', ['nama' => 'Bandara Uji', 'tempat_id' => $darat->id]);
    }

    public function test_pembaruan_simpul_menolak_tempat_moda_lain(): void
    {
        $simpul = Simpul::factory()->create(['moda' => 'udara']);
        $darat = Tempat::factory()->create(['moda' => 'darat']);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/simpul/{$simpul->id}", $this->data(['tempat_id' => $darat->id]))
            ->assertSessionHasErrors('tempat_id');
        $this->assertNotSame($darat->id, $simpul->fresh()->tempat_id);
    }

    public function test_form_menyediakan_pilihan_tempat_aktif_beserta_tempat_simpul_sendiri(): void
    {
        $simpul = Simpul::factory()->create(['moda' => 'udara']);
        $simpul->tempat->update(['is_active' => false]);
        Tempat::factory()->create(['kode' => 'AKT']);
        Tempat::factory()->create(['kode' => 'OFF', 'is_active' => false]);

        $this->actingAs($this->akun('admin-pelaporan'));
        $this->get('/pelaporan/simpul/create')
            ->assertInertia(fn (Assert $p) => $p->has('tempatOptions', 1)->where('tempatOptions.0.kode', 'AKT'));
        $this->get("/pelaporan/simpul/{$simpul->id}/edit")
            ->assertInertia(fn (Assert $p) => $p->has('tempatOptions', 2));
    }

    public function test_daftar_menampilkan_nama_kabupaten_kota_dan_provinsi_dari_daftar_baku(): void
    {
        Simpul::factory()->create(['kabupaten_kota_id' => KabupatenKota::where('kode', '62.01')->value('id')]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->get('/pelaporan/simpul')
            ->assertInertia(fn (Assert $p) => $p
                ->where('simpuls.0.kabupaten_kota', 'Kabupaten Kotawaringin Barat')
                ->where('simpuls.0.provinsi', 'Kalimantan Tengah'));
    }

    public function test_form_menyediakan_pilihan_kabupaten_kota_per_provinsi(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->get('/pelaporan/simpul/create')
            ->assertInertia(fn (Assert $p) => $p
                ->component('Simpul/Form')
                ->has('wilayahOptions', 38)
                ->where('wilayahOptions.0.nama', 'Aceh')
                ->has('wilayahOptions.0.kabupaten_kotas', 23));
    }

    public function test_form_edit_dan_pembaruan_simpul(): void
    {
        $simpul = Simpul::factory()->create();
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->get("/pelaporan/simpul/{$simpul->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Simpul/Form')->where('simpul.id', $simpul->id));

        $this->put("/pelaporan/simpul/{$simpul->id}", $this->data(['nama' => 'Nama Baru', 'moda' => 'darat', 'tempat_id' => Tempat::factory()->create(['moda' => 'darat'])->id]))
            ->assertRedirect(route('pelaporan.simpul.index'));

        $this->assertDatabaseHas('simpuls', ['id' => $simpul->id, 'nama' => 'Nama Baru', 'moda' => 'darat']);
    }

    public function test_pembaruan_tidak_mengubah_status_aktif(): void
    {
        $simpul = Simpul::factory()->create(['is_active' => false]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/simpul/{$simpul->id}", $this->data(['is_active' => true]));

        $this->assertFalse($simpul->fresh()->is_active);
    }

    public function test_nonaktifkan_dan_aktifkan_kembali_tanpa_menghapus(): void
    {
        $simpul = Simpul::factory()->create();
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->patch("/pelaporan/simpul/{$simpul->id}/nonaktifkan")->assertRedirect(route('pelaporan.simpul.index'));
        $this->assertFalse($simpul->fresh()->is_active);

        $this->patch("/pelaporan/simpul/{$simpul->id}/aktifkan")->assertRedirect(route('pelaporan.simpul.index'));
        $this->assertTrue($simpul->fresh()->is_active);
        $this->assertDatabaseCount('simpuls', 1);
    }

    public function test_simpul_tidak_bisa_dihapus(): void
    {
        $simpul = Simpul::factory()->create();

        $this->actingAs($this->akun('superadmin'))
            ->delete("/pelaporan/simpul/{$simpul->id}")
            ->assertStatus(405);

        $this->assertDatabaseCount('simpuls', 1);
    }

    public function test_seeder_menghasilkan_15_simpul_dan_peran_baru(): void
    {
        $this->seed(SimpulSeeder::class);

        $this->assertDatabaseCount('simpuls', 15);
        $this->assertSame(9, Simpul::where('moda', 'udara')->count());
        $this->assertSame(3, Simpul::where('moda', 'laut_sungai')->count());
        $this->assertSame(3, Simpul::where('moda', 'darat')->count());
        $this->assertSame(15, Simpul::where('is_active', true)->count());
        $this->assertDatabaseHas('roles', ['name' => 'admin-pelaporan']);
        $this->assertDatabaseHas('roles', ['name' => 'operator-simpul']);
    }

    public function test_database_seeder_lengkap_berjalan_dan_membuat_admin_pelaporan_contoh(): void
    {
        $this->seed();

        $admin = User::where('username', 'adminpelaporan')->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->hasRole('admin-pelaporan'));
        $this->assertDatabaseCount('simpuls', 15);
        $this->assertTrue(User::where('email', 'admin@gmail.com')->first()->hasRole('admin'));
    }
}
