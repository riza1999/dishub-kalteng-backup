<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Instansi;
use App\Models\KabupatenKota;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\InstansiSeeder;
use Database\Seeders\ProduksiSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class InstansiTest extends TestCase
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
            'kabupaten_kota_id' => $role === 'operator-posko' ? KabupatenKota::where('kode', '62.71')->value('id') : null,
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function data(array $override = []): array
    {
        return array_merge(['nama' => 'Basarnas', 'urutan' => 8], $override);
    }

    public function test_daftar_instansi_tampil_untuk_admin_pelaporan_dan_superadmin_menurut_urutan(): void
    {
        Instansi::factory()->create(['nama' => 'Ketiga', 'urutan' => 3]);
        Instansi::factory()->create(['nama' => 'Pertama', 'urutan' => 1]);
        Instansi::factory()->nonaktif()->create(['nama' => 'Kedua', 'urutan' => 2]);

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role))
                ->get('/pelaporan/instansi')
                ->assertOk()
                ->assertInertia(fn (Assert $p) => $p
                    ->component('Instansi/Index')
                    ->has('instansis', 3)
                    ->where('instansis.0.nama', 'Pertama')
                    ->where('instansis.1.nama', 'Kedua')
                    ->where('instansis.1.is_active', false)
                    ->where('instansis.2.nama', 'Ketiga'));
        }
    }

    public function test_operator_simpul_operator_posko_admin_website_dan_tamu_ditolak(): void
    {
        $instansi = Instansi::factory()->create();
        $endpoints = [
            ['get', '/pelaporan/instansi'],
            ['post', '/pelaporan/instansi'],
            ['put', "/pelaporan/instansi/{$instansi->id}"],
            ['patch', "/pelaporan/instansi/{$instansi->id}/nonaktifkan"],
            ['patch', "/pelaporan/instansi/{$instansi->id}/aktifkan"],
        ];

        foreach (['admin', 'operator-simpul', 'operator-posko'] as $role) {
            $user = $this->akun($role);
            foreach ($endpoints as [$method, $url]) {
                $this->actingAs($user)->$method($url, $this->data())->assertForbidden();
            }
        }

        auth()->logout();
        foreach ($endpoints as [$method, $url]) {
            $this->$method($url, $this->data())->assertRedirect(route('pelaporan.login'));
        }
        $this->assertTrue($instansi->fresh()->is_active);
        $this->assertDatabaseMissing('instansis', ['nama' => 'Basarnas']);
    }

    public function test_admin_pelaporan_dan_superadmin_menambah_instansi(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/instansi', $this->data())
            ->assertRedirect(route('pelaporan.instansi.index'));
        $this->assertDatabaseHas('instansis', $this->data() + ['is_active' => true]);

        $this->actingAs($this->akun('superadmin'))
            ->post('/pelaporan/instansi', $this->data(['nama' => 'PMI', 'urutan' => 9]))
            ->assertRedirect(route('pelaporan.instansi.index'));
        $this->assertDatabaseHas('instansis', ['nama' => 'PMI', 'urutan' => 9]);
    }

    public function test_urutan_kosong_diisi_di_urutan_terakhir(): void
    {
        Instansi::factory()->create(['urutan' => 7]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/instansi', ['nama' => 'Basarnas'])
            ->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('instansis', ['nama' => 'Basarnas', 'urutan' => 8]);
    }

    public function test_validasi_instansi(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/instansi', [])->assertSessionHasErrors('nama');
        $this->post('/pelaporan/instansi', $this->data(['urutan' => 'abc']))->assertSessionHasErrors('urutan');
        $this->post('/pelaporan/instansi', $this->data(['urutan' => -1]))->assertSessionHasErrors('urutan');
        $this->assertDatabaseCount('instansis', 0);
    }

    public function test_nama_harus_unik_tanpa_membedakan_huruf_besar_kecil_tetapi_nama_sendiri_boleh(): void
    {
        $a = Instansi::factory()->create(['nama' => 'Polri']);
        Instansi::factory()->create(['nama' => 'TNI']);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/instansi', $this->data(['nama' => 'Polri']))->assertSessionHasErrors('nama');
        $this->post('/pelaporan/instansi', $this->data(['nama' => 'polri']))->assertSessionHasErrors('nama');
        $this->put("/pelaporan/instansi/{$a->id}", $this->data(['nama' => 'TNI']))->assertSessionHasErrors('nama');
        $this->put("/pelaporan/instansi/{$a->id}", $this->data(['nama' => 'Polri']))->assertSessionDoesntHaveErrors();
    }

    public function test_ubah_nama_dan_urutan_tanpa_mengubah_status_aktif(): void
    {
        $instansi = Instansi::factory()->nonaktif()->create(['nama' => 'Lama', 'urutan' => 1]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/instansi/{$instansi->id}", $this->data(['nama' => 'Baru', 'urutan' => 5, 'is_active' => true]))
            ->assertRedirect(route('pelaporan.instansi.index'));

        $instansi->refresh();
        $this->assertSame('Baru', $instansi->nama);
        $this->assertSame(5, $instansi->urutan);
        $this->assertFalse($instansi->is_active);
    }

    public function test_nonaktifkan_dan_aktifkan_kembali_tanpa_menghapus(): void
    {
        $instansi = Instansi::factory()->create();
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->patch("/pelaporan/instansi/{$instansi->id}/nonaktifkan")->assertRedirect(route('pelaporan.instansi.index'));
        $this->assertFalse($instansi->fresh()->is_active);

        $this->patch("/pelaporan/instansi/{$instansi->id}/aktifkan")->assertRedirect(route('pelaporan.instansi.index'));
        $this->assertTrue($instansi->fresh()->is_active);
        $this->assertDatabaseCount('instansis', 1);
    }

    public function test_instansi_tidak_bisa_dihapus(): void
    {
        $instansi = Instansi::factory()->create();

        $this->actingAs($this->akun('superadmin'))
            ->delete("/pelaporan/instansi/{$instansi->id}")
            ->assertStatus(405);

        $this->assertDatabaseCount('instansis', 1);
    }

    public function test_seeder_membuat_tujuh_instansi_awal_menurut_urutan(): void
    {
        $this->seed(InstansiSeeder::class);

        $this->assertSame(
            ['Dinas Perhubungan', 'TNI', 'Polri', 'Dinas Kesehatan', 'Satpol PP', 'Jasa Raharja', 'BPBD'],
            Instansi::orderBy('urutan')->pluck('nama')->all(),
        );
        $this->assertSame(7, Instansi::where('is_active', true)->count());
    }

    public function test_seeder_aman_dijalankan_ulang_dan_tidak_menimpa_perubahan_admin(): void
    {
        $this->seed(InstansiSeeder::class);
        Instansi::where('nama', 'TNI')->update(['urutan' => 20, 'is_active' => false]);

        $this->seed(InstansiSeeder::class);

        $this->assertSame(7, Instansi::count());
        $tni = Instansi::where('nama', 'TNI')->first();
        $this->assertSame(20, $tni->urutan);
        $this->assertFalse($tni->is_active);
    }

    public function test_seeder_produksi_memuat_instansi_dan_aman_diulang(): void
    {
        $this->seed(ProduksiSeeder::class);
        $this->assertSame(7, Instansi::count());

        $this->seed(ProduksiSeeder::class);
        $this->assertSame(7, Instansi::count());
    }
}
