<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class OperatorPoskoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    private function kabupaten(string $nama = 'Kota Palangka Raya'): KabupatenKota
    {
        return KabupatenKota::where('nama', $nama)->firstOrFail();
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge([
            'username' => $role.'-uji',
            'email' => null,
            'password' => 'rahasia123',
        ], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operatorPosko(?KabupatenKota $kabupaten = null, array $attrs = []): User
    {
        return $this->akun('operator-posko', array_merge([
            'kabupaten_kota_id' => ($kabupaten ?? $this->kabupaten())->id,
        ], $attrs));
    }

    private function operatorSimpul(): User
    {
        return $this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]);
    }

    private function dataOperator(array $override = []): array
    {
        return array_merge([
            'name' => 'Sari Posko',
            'username' => 'sari.posko',
            'password' => 'awal12345',
            'kabupaten_kota_id' => $this->kabupaten()->id,
        ], $override);
    }

    public function test_peran_operator_posko_tersedia_lewat_seeder(): void
    {
        $this->assertDatabaseHas('roles', ['name' => 'operator-posko', 'guard_name' => 'web']);

        $this->seed(RoleSeeder::class);
        $this->assertSame(1, \Spatie\Permission\Models\Role::where('name', 'operator-posko')->count());
    }

    // --- Pembuatan dan daftar -------------------------------------------------------------

    public function test_admin_pelaporan_dan_superadmin_membuat_operator_posko(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $i => $role) {
            $username = "posko.{$i}";

            $this->actingAs($this->akun($role))
                ->post('/pelaporan/operator-posko', $this->dataOperator(['username' => $username]))
                ->assertRedirect('/pelaporan/operator-posko');

            $operator = User::where('username', $username)->firstOrFail();
            $this->assertTrue($operator->hasRole('operator-posko'));
            $this->assertSame($this->kabupaten()->id, $operator->kabupaten_kota_id);
            $this->assertNull($operator->simpul_id);
            $this->assertNull($operator->email);
            $this->assertTrue($operator->is_active);
            $this->assertTrue(Hash::check('awal12345', $operator->password));
        }
    }

    public function test_satu_kabupaten_boleh_punya_beberapa_operator_posko(): void
    {
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->post('/pelaporan/operator-posko', $this->dataOperator(['username' => 'op.a']));
        $this->actingAs($admin)->post('/pelaporan/operator-posko', $this->dataOperator(['username' => 'op.b']));

        $this->assertSame(2, User::where('kabupaten_kota_id', $this->kabupaten()->id)->count());
    }

    public function test_kabupaten_kota_wajib_dan_harus_dari_daftar_baku(): void
    {
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)
            ->post('/pelaporan/operator-posko', $this->dataOperator(['kabupaten_kota_id' => null]))
            ->assertSessionHasErrors('kabupaten_kota_id');
        $this->actingAs($admin)
            ->post('/pelaporan/operator-posko', $this->dataOperator(['kabupaten_kota_id' => 999999]))
            ->assertSessionHasErrors('kabupaten_kota_id');

        $this->assertSame(0, User::role('operator-posko')->count());
    }

    public function test_data_akun_operator_posko_divalidasi(): void
    {
        $this->operatorPosko(null, ['username' => 'sari.posko']);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/operator-posko', $this->dataOperator())
            ->assertSessionHasErrors('username');
        $this->post('/pelaporan/operator-posko', ['username' => 'a b', 'password' => 'pendek'])
            ->assertSessionHasErrors(['name', 'username', 'password', 'kabupaten_kota_id']);
    }

    public function test_daftar_operator_posko_menampilkan_kabupaten_kotanya(): void
    {
        $this->operatorPosko($this->kabupaten('Kota Palangka Raya'), ['username' => 'op1', 'name' => 'Ani']);
        $this->operatorPosko($this->kabupaten('Kabupaten Kotawaringin Barat'), ['username' => 'op2', 'name' => 'Budi']);
        $this->operatorSimpul();

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role))
                ->get('/pelaporan/operator-posko')
                ->assertOk()
                ->assertInertia(fn (Assert $p) => $p
                    ->component('OperatorPosko/Index')
                    ->has('operators', 2)
                    ->where('operators.0.username', 'op2')
                    ->where('operators.0.kabupaten_kota', 'Kabupaten Kotawaringin Barat')
                    ->where('operators.1.username', 'op1')
                    ->where('operators.1.kabupaten_kota', 'Kota Palangka Raya')
                    ->has('wilayahOptions'));
        }
    }

    public function test_pilihan_kabupaten_kota_hanya_kalimantan_tengah(): void
    {
        $admin = $this->akun('admin-pelaporan');
        $luar = $this->kabupaten('Kota Surabaya');

        $this->actingAs($admin)
            ->post('/pelaporan/operator-posko', $this->dataOperator(['kabupaten_kota_id' => $luar->id]))
            ->assertSessionHasErrors('kabupaten_kota_id');
        $this->assertSame(0, User::role('operator-posko')->count());

        $this->get('/pelaporan/operator-posko')->assertInertia(fn (Assert $p) => $p
            ->has('wilayahOptions', 1)
            ->where('wilayahOptions.0.nama', 'Kalimantan Tengah')
            ->has('wilayahOptions.0.kabupaten_kotas', 14));
    }

    public function test_admin_mengubah_nama_dan_kabupaten_kota_operator_posko(): void
    {
        $operator = $this->operatorPosko(null, ['username' => 'sari.posko', 'name' => 'Lama']);
        $baru = $this->kabupaten('Kabupaten Kapuas');

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role, ['username' => $role.'-ubah']))
                ->put("/pelaporan/operator-posko/{$operator->id}", ['name' => 'Nama '.$role, 'kabupaten_kota_id' => $baru->id])
                ->assertRedirect('/pelaporan/operator-posko');

            $operator->refresh();
            $this->assertSame('Nama '.$role, $operator->name);
            $this->assertSame($baru->id, $operator->kabupaten_kota_id);
            $this->assertSame('sari.posko', $operator->username);
        }
    }

    public function test_ubah_operator_posko_divalidasi_dan_hanya_kalteng(): void
    {
        $operator = $this->operatorPosko();
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)
            ->put("/pelaporan/operator-posko/{$operator->id}", ['name' => '', 'kabupaten_kota_id' => $this->kabupaten('Kota Surabaya')->id])
            ->assertSessionHasErrors(['name', 'kabupaten_kota_id']);

        $this->assertSame($this->kabupaten()->id, $operator->fresh()->kabupaten_kota_id);
    }

    public function test_ubah_hanya_untuk_akun_operator_posko_dan_admin(): void
    {
        $operator = $this->operatorPosko();
        $payload = ['name' => 'Baru', 'kabupaten_kota_id' => $this->kabupaten('Kabupaten Kapuas')->id];
        $superadmin = $this->akun('superadmin');

        $this->actingAs($this->akun('admin-pelaporan', ['username' => 'ap2']))
            ->put("/pelaporan/operator-posko/{$superadmin->id}", $payload)->assertNotFound();

        foreach ([$operator, $this->operatorSimpul()] as $pengguna) {
            $this->actingAs($pengguna)->put("/pelaporan/operator-posko/{$operator->id}", $payload)->assertForbidden();
        }
        $this->assertNotSame('Baru', $operator->fresh()->name);
    }

    public function test_daftar_operator_posko_bisa_dicari_menurut_nama_username_dan_wilayah(): void
    {
        $this->operatorPosko($this->kabupaten('Kota Palangka Raya'), ['username' => 'op.pky', 'name' => 'Ani Lestari']);
        $this->operatorPosko($this->kabupaten('Kabupaten Kapuas'), ['username' => 'op.kps', 'name' => 'Budi Santoso']);
        $this->actingAs($this->akun('admin-pelaporan'));

        $cari = fn (string $q) => $this->get('/pelaporan/operator-posko?'.http_build_query(['q' => $q]));

        $cari('lestari')->assertInertia(fn (Assert $p) => $p->has('operators', 1)->where('operators.0.username', 'op.pky')->where('filters.q', 'lestari'));
        $cari('OP.KPS')->assertInertia(fn (Assert $p) => $p->has('operators', 1)->where('operators.0.username', 'op.kps'));
        $cari('kapuas')->assertInertia(fn (Assert $p) => $p->has('operators', 1)->where('operators.0.username', 'op.kps'));
        $cari('palangka')->assertInertia(fn (Assert $p) => $p->has('operators', 1)->where('operators.0.username', 'op.pky'));
        $cari('tidak ada')->assertInertia(fn (Assert $p) => $p->has('operators', 0));
        $cari('')->assertInertia(fn (Assert $p) => $p->has('operators', 2));
    }

    public function test_daftar_operator_posko_bisa_disaring_menurut_status_aktif(): void
    {
        $this->operatorPosko(null, ['username' => 'hidup']);
        $this->operatorPosko(null, ['username' => 'mati', 'is_active' => false]);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->get('/pelaporan/operator-posko?status=aktif')
            ->assertInertia(fn (Assert $p) => $p->has('operators', 1)->where('operators.0.username', 'hidup')->where('filters.status', 'aktif'));
        $this->get('/pelaporan/operator-posko?status=nonaktif')
            ->assertInertia(fn (Assert $p) => $p->has('operators', 1)->where('operators.0.username', 'mati'));
        $this->get('/pelaporan/operator-posko?status=semua')->assertInertia(fn (Assert $p) => $p->has('operators', 2));
        $this->get('/pelaporan/operator-posko?status=ngawur')->assertInertia(fn (Assert $p) => $p->has('operators', 2));
    }

    public function test_pencarian_dan_status_bisa_digabung(): void
    {
        $this->operatorPosko(null, ['username' => 'sari.a']);
        $this->operatorPosko(null, ['username' => 'sari.b', 'is_active' => false]);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->get('/pelaporan/operator-posko?q=sari&status=nonaktif')
            ->assertInertia(fn (Assert $p) => $p->has('operators', 1)->where('operators.0.username', 'sari.b'));
    }

    // --- Reset password, nonaktifkan, aktifkan --------------------------------------------

    public function test_admin_pelaporan_mereset_password_operator_posko(): void
    {
        $operator = $this->operatorPosko();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->patch("/pelaporan/operator/{$operator->id}/reset-password", ['password' => 'baru123456'])
            ->assertRedirect('/pelaporan/operator-posko');

        $this->assertTrue(Hash::check('baru123456', $operator->fresh()->password));
    }

    public function test_admin_pelaporan_menonaktifkan_dan_mengaktifkan_operator_posko(): void
    {
        $operator = $this->operatorPosko();
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->patch("/pelaporan/operator/{$operator->id}/nonaktifkan")
            ->assertRedirect('/pelaporan/operator-posko');
        $this->assertFalse($operator->fresh()->is_active);

        $this->actingAs($admin)->patch("/pelaporan/operator/{$operator->id}/aktifkan")
            ->assertRedirect('/pelaporan/operator-posko');
        $this->assertTrue($operator->fresh()->is_active);
    }

    public function test_pengelolaan_operator_posko_hanya_untuk_admin_pelaporan_dan_superadmin(): void
    {
        $operator = $this->operatorPosko();
        $adminBlog = $this->akun('admin', ['username' => 'blog', 'email' => 'blog@uji.test']);

        foreach ([$operator, $this->operatorSimpul(), $adminBlog] as $pengguna) {
            $this->actingAs($pengguna);
            $this->get('/pelaporan/operator-posko')->assertForbidden();
            $this->post('/pelaporan/operator-posko', $this->dataOperator(['username' => 'x.y']))->assertForbidden();
            $this->patch("/pelaporan/operator/{$operator->id}/nonaktifkan")->assertForbidden();
        }

        $this->assertSame(1, User::role('operator-posko')->count());
        $this->assertTrue($operator->fresh()->is_active);
    }

    // --- Login dan beranda Posko ----------------------------------------------------------

    public function test_operator_posko_login_dan_diarahkan_ke_beranda_posko(): void
    {
        $operator = $this->operatorPosko();

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertRedirect(route('pelaporan.posko.beranda'));

        $this->assertAuthenticatedAs($operator);
    }

    public function test_operator_posko_nonaktif_tidak_bisa_masuk(): void
    {
        $operator = $this->operatorPosko(null, ['is_active' => false]);

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_operator_posko_tanpa_kabupaten_kota_tidak_bisa_masuk(): void
    {
        $operator = $this->akun('operator-posko');

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_sesi_operator_posko_berakhir_saat_dinonaktifkan(): void
    {
        $operator = $this->operatorPosko();
        $this->actingAs($operator);
        $operator->update(['is_active' => false]);

        $this->get('/pelaporan/posko')->assertRedirect(route('pelaporan.login'));
        $this->assertGuest();
    }

    public function test_operator_posko_yang_sudah_login_dialihkan_dari_halaman_login(): void
    {
        $this->actingAs($this->operatorPosko())
            ->get('/login-pelaporan')
            ->assertRedirect(route('pelaporan.posko.beranda'));
    }

    public function test_beranda_posko_menampilkan_nama_kabupaten_kota(): void
    {
        $kabupaten = $this->kabupaten('Kabupaten Kapuas');

        $this->actingAs($this->operatorPosko($kabupaten))
            ->get('/pelaporan/posko')
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p
                ->component('Posko/Beranda')
                ->where('kabupatenKota.id', $kabupaten->id)
                ->where('kabupatenKota.nama', 'Kabupaten Kapuas'));
    }

    public function test_beranda_posko_tidak_untuk_peran_lain(): void
    {
        foreach ([$this->operatorSimpul(), $this->akun('admin-pelaporan'), $this->akun('superadmin')] as $pengguna) {
            $this->actingAs($pengguna)->get('/pelaporan/posko')->assertForbidden();
        }
    }

    public function test_tamu_diarahkan_ke_login_dari_beranda_posko(): void
    {
        $this->get('/pelaporan/posko')->assertRedirect();
    }

    // --- Operator Posko ditolak di halaman lain -------------------------------------------

    public function test_operator_posko_mendapat_403_di_halaman_simpul_laporan_dan_pengelolaan(): void
    {
        $simpul = Simpul::factory()->create();
        $operatorSimpul = $this->operatorSimpul();
        $this->actingAs($this->operatorPosko());

        $this->get('/pelaporan/beranda')->assertForbidden();
        $this->get('/pelaporan/simpul')->assertForbidden();
        $this->get('/pelaporan/laporan')->assertForbidden();
        $this->get("/pelaporan/laporan/{$simpul->id}/2026-12-17")->assertForbidden();
        $this->post("/pelaporan/laporan/{$simpul->id}/2026-12-17/kejadian", [])->assertForbidden();
        $this->get('/pelaporan/jadwal-rutin')->assertForbidden();
        $this->get('/pelaporan/tempat')->assertForbidden();
        $this->get('/pelaporan/periode')->assertForbidden();
        $this->get('/pelaporan/admin-pelaporan')->assertForbidden();
        $this->get('/pelaporan/operator-posko')->assertForbidden();
        $this->get("/pelaporan/simpul/{$simpul->id}/operator")->assertForbidden();
        $this->patch("/pelaporan/operator/{$operatorSimpul->id}/nonaktifkan")->assertForbidden();
        $this->assertTrue($operatorSimpul->fresh()->is_active);
    }

    public function test_operator_posko_mengganti_password_sendiri(): void
    {
        $operator = $this->operatorPosko();

        $this->actingAs($operator)->get('/pelaporan/password')->assertOk();
        $this->put('/pelaporan/password', [
            'current_password' => 'rahasia123',
            'password' => 'baru123456',
            'password_confirmation' => 'baru123456',
        ])->assertRedirect('/pelaporan/password');

        $this->assertTrue(Hash::check('baru123456', $operator->fresh()->password));
    }

    public function test_operator_simpul_tetap_masuk_ke_beranda_simpul(): void
    {
        $operator = $this->operatorSimpul();

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertRedirect(route('pelaporan.beranda'));
    }

    public function test_aksi_akun_tidak_menjangkau_peran_lain(): void
    {
        $superadmin = $this->akun('superadmin');

        $this->actingAs($this->akun('admin-pelaporan', ['username' => 'ap2']))
            ->patch("/pelaporan/operator/{$superadmin->id}/nonaktifkan")
            ->assertNotFound();
        $this->assertTrue($superadmin->fresh()->is_active);
    }
}
