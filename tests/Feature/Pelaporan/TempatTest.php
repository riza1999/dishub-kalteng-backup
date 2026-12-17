<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SimpulSeeder;
use Database\Seeders\TempatSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TempatTest extends TestCase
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
            'kode' => 'CGK',
            'nama' => 'Bandara Soekarno-Hatta',
            'moda' => 'udara',
            'kabupaten_kota_id' => KabupatenKota::where('kode', '36.03')->value('id'),
        ], $override);
    }

    public function test_daftar_tempat_tampil_untuk_admin_pelaporan_dan_superadmin(): void
    {
        Tempat::factory()->count(2)->create();

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role))
                ->get('/pelaporan/tempat')
                ->assertOk()
                ->assertInertia(fn (Assert $p) => $p->component('Tempat/Index')->has('tempats', 2));
        }
    }

    public function test_daftar_menyertakan_tempat_nonaktif_dan_provinsi(): void
    {
        Tempat::factory()->create(['is_active' => false, 'kabupaten_kota_id' => KabupatenKota::where('kode', '62.01')->value('id')]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->get('/pelaporan/tempat')
            ->assertInertia(fn (Assert $p) => $p
                ->where('tempats.0.is_active', false)
                ->where('tempats.0.kabupaten_kota', 'Kabupaten Kotawaringin Barat')
                ->where('tempats.0.provinsi', 'Kalimantan Tengah'));
    }

    public function test_peran_lain_dan_tamu_ditolak_di_semua_halaman(): void
    {
        $tempat = Tempat::factory()->create();
        $endpoints = [
            ['get', '/pelaporan/tempat'],
            ['get', '/pelaporan/tempat/create'],
            ['post', '/pelaporan/tempat'],
            ['get', "/pelaporan/tempat/{$tempat->id}/edit"],
            ['put', "/pelaporan/tempat/{$tempat->id}"],
            ['patch', "/pelaporan/tempat/{$tempat->id}/nonaktifkan"],
            ['patch', "/pelaporan/tempat/{$tempat->id}/aktifkan"],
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
        $this->assertTrue($tempat->fresh()->is_active);
        $this->assertDatabaseMissing('tempats', ['kode' => 'CGK']);
    }

    public function test_admin_pelaporan_dan_superadmin_menambah_tempat(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/tempat', $this->data())
            ->assertRedirect(route('pelaporan.tempat.index'));
        $this->assertDatabaseHas('tempats', $this->data() + ['is_active' => true]);

        $this->actingAs($this->akun('superadmin'))
            ->post('/pelaporan/tempat', $this->data(['kode' => 'SUB', 'nama' => 'Bandara Juanda']))
            ->assertRedirect(route('pelaporan.tempat.index'));
        $this->assertDatabaseHas('tempats', ['kode' => 'SUB', 'moda' => 'udara']);
    }

    public function test_validasi_tempat(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/tempat', [])->assertSessionHasErrors(['kode', 'nama', 'moda', 'kabupaten_kota_id']);
        $this->post('/pelaporan/tempat', $this->data(['moda' => 'antariksa']))->assertSessionHasErrors('moda');
        $this->post('/pelaporan/tempat', $this->data(['kabupaten_kota_id' => 999999]))->assertSessionHasErrors('kabupaten_kota_id');
        $this->assertDatabaseCount('tempats', 0);
    }

    public function test_kode_sama_dalam_satu_moda_ditolak_tetapi_boleh_di_moda_lain(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));
        $this->post('/pelaporan/tempat', $this->data(['kode' => 'PKY']))->assertSessionDoesntHaveErrors();

        $this->post('/pelaporan/tempat', $this->data(['kode' => 'PKY', 'nama' => 'Lain']))->assertSessionHasErrors('kode');
        $this->post('/pelaporan/tempat', $this->data(['kode' => 'PKY', 'moda' => 'darat', 'nama' => 'Terminal WA Gara']))->assertSessionDoesntHaveErrors();

        $this->assertDatabaseCount('tempats', 2);
    }

    public function test_form_edit_dan_pembaruan_tempat(): void
    {
        $tempat = Tempat::factory()->create(['kode' => 'ABC']);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->get("/pelaporan/tempat/{$tempat->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Tempat/Form')->where('tempat.id', $tempat->id)->has('wilayahOptions', 38));

        $this->put("/pelaporan/tempat/{$tempat->id}", $this->data(['kode' => 'ABC', 'nama' => 'Nama Baru']))
            ->assertRedirect(route('pelaporan.tempat.index'));
        $this->assertSame('Nama Baru', $tempat->fresh()->nama);
    }

    public function test_pembaruan_dengan_kode_sendiri_tidak_dianggap_duplikat_tetapi_kode_tempat_lain_ditolak(): void
    {
        $a = Tempat::factory()->create(['kode' => 'AAA', 'moda' => 'udara']);
        Tempat::factory()->create(['kode' => 'BBB', 'moda' => 'udara']);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->put("/pelaporan/tempat/{$a->id}", $this->data(['kode' => 'AAA']))->assertSessionDoesntHaveErrors();
        $this->put("/pelaporan/tempat/{$a->id}", $this->data(['kode' => 'BBB']))->assertSessionHasErrors('kode');
    }

    public function test_pembaruan_tidak_mengubah_status_aktif(): void
    {
        $tempat = Tempat::factory()->create(['is_active' => false]);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/tempat/{$tempat->id}", $this->data(['is_active' => true]));

        $this->assertFalse($tempat->fresh()->is_active);
    }

    public function test_nonaktifkan_dan_aktifkan_kembali_tanpa_menghapus(): void
    {
        $tempat = Tempat::factory()->create();
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->patch("/pelaporan/tempat/{$tempat->id}/nonaktifkan")->assertRedirect(route('pelaporan.tempat.index'));
        $this->assertFalse($tempat->fresh()->is_active);

        $this->patch("/pelaporan/tempat/{$tempat->id}/aktifkan")->assertRedirect(route('pelaporan.tempat.index'));
        $this->assertTrue($tempat->fresh()->is_active);
        $this->assertDatabaseCount('tempats', 1);
    }

    public function test_tempat_tidak_bisa_dihapus(): void
    {
        $tempat = Tempat::factory()->create();

        $this->actingAs($this->akun('superadmin'))
            ->delete("/pelaporan/tempat/{$tempat->id}")
            ->assertStatus(405);

        $this->assertDatabaseCount('tempats', 1);
    }

    public function test_provinsi_tempat_mengikuti_kabupaten_kota(): void
    {
        $tempat = Tempat::factory()->create(['kabupaten_kota_id' => KabupatenKota::where('kode', '35.78')->value('id')]);

        $this->assertSame('Jawa Timur', $tempat->provinsi->nama);
    }

    public function test_seeder_membuat_tempat_workbook_dan_mengikat_15_simpul(): void
    {
        $this->seed(SimpulSeeder::class);

        $this->assertSame(15, Simpul::whereNotNull('tempat_id')->count());
        foreach (Simpul::with('tempat')->get() as $simpul) {
            $this->assertSame($simpul->moda, $simpul->tempat->moda);
        }

        $this->assertDatabaseHas('tempats', ['kode' => 'PKY', 'moda' => 'udara', 'nama' => 'Bandara Tjilik Riwut']);
        $this->assertDatabaseHas('tempats', ['kode' => 'PKY', 'moda' => 'darat']);
        foreach (['CGK', 'SUB', 'BPN', 'SRG', 'YIA', 'HMS', 'PCU', 'KLP', 'DPS', 'UPG', 'LOP', 'BDJ', 'PKN', 'SMQ'] as $kode) {
            $this->assertDatabaseHas('tempats', ['kode' => $kode, 'moda' => 'udara']);
        }
        foreach (['KUMAI', 'SAMPIT', 'SBY', 'SMG', 'KENDAL'] as $kode) {
            $this->assertDatabaseHas('tempats', ['kode' => $kode, 'moda' => 'laut_sungai']);
        }
        foreach (['PKY', 'SMPT', 'P.BUN', 'BJM', 'PONTIANAK', 'LAMANDAU', 'BUNTOK', 'GADABUNG', 'PARAHANGAN', 'MUARA TEWEH'] as $kode) {
            $this->assertDatabaseHas('tempats', ['kode' => $kode, 'moda' => 'darat']);
        }
        foreach (['GADABUNG', 'PARAHANGAN'] as $kode) {
            $this->assertSame('Kabupaten Pulang Pisau', Tempat::where('kode', $kode)->first()->kabupatenKota->nama);
        }
    }

    public function test_seeder_tempat_aman_dijalankan_ulang(): void
    {
        $this->seed(TempatSeeder::class);
        $jumlah = Tempat::count();
        $this->seed(TempatSeeder::class);

        $this->assertSame($jumlah, Tempat::count());
    }
}
