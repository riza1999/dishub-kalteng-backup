<?php

namespace Tests\Feature\Pelaporan;

use App\Livewire\Auth\Login as LoginInternal;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class OperatorSimpulTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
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

    private function operator(?Simpul $simpul = null, array $attrs = []): User
    {
        return $this->akun('operator-simpul', array_merge(['simpul_id' => ($simpul ?? Simpul::factory()->create())->id], $attrs));
    }

    private function dataOperator(array $override = []): array
    {
        return array_merge([
            'name' => 'Budi Operator',
            'username' => 'budi.op',
            'password' => 'awal12345',
        ], $override);
    }

    // --- Pengelolaan akun Operator Simpul -------------------------------------------------

    public function test_daftar_operator_per_simpul_tampil_untuk_admin_pelaporan_dan_superadmin(): void
    {
        $simpul = Simpul::factory()->create();
        $this->operator($simpul, ['username' => 'op1']);
        $lain = Simpul::factory()->create();
        $this->operator($lain, ['username' => 'op2']);

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role))
                ->get("/pelaporan/simpul/{$simpul->id}/operator")
                ->assertOk()
                ->assertInertia(fn (Assert $p) => $p
                    ->component('Operator/Index')
                    ->where('simpul.id', $simpul->id)
                    ->has('operators', 1)
                    ->where('operators.0.username', 'op1'));
        }
    }

    public function test_admin_pelaporan_membuat_operator_untuk_satu_simpul(): void
    {
        $simpul = Simpul::factory()->create();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post("/pelaporan/simpul/{$simpul->id}/operator", $this->dataOperator())
            ->assertRedirect("/pelaporan/simpul/{$simpul->id}/operator");

        $operator = User::where('username', 'budi.op')->firstOrFail();
        $this->assertSame($simpul->id, $operator->simpul_id);
        $this->assertTrue($operator->hasRole('operator-simpul'));
        $this->assertTrue($operator->is_active);
        $this->assertNull($operator->email);
        $this->assertTrue(Hash::check('awal12345', $operator->password));
    }

    public function test_satu_simpul_boleh_punya_beberapa_operator(): void
    {
        $simpul = Simpul::factory()->create();
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->post("/pelaporan/simpul/{$simpul->id}/operator", $this->dataOperator(['username' => 'op.a']));
        $this->actingAs($admin)->post("/pelaporan/simpul/{$simpul->id}/operator", $this->dataOperator(['username' => 'op.b']));

        $this->assertSame(2, User::where('simpul_id', $simpul->id)->count());
    }

    public function test_username_harus_unik(): void
    {
        $simpul = Simpul::factory()->create();
        $this->operator($simpul, ['username' => 'budi.op']);

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post("/pelaporan/simpul/{$simpul->id}/operator", $this->dataOperator())
            ->assertSessionHasErrors('username');

        $this->assertSame(1, User::where('username', 'budi.op')->count());
    }

    public function test_data_operator_divalidasi(): void
    {
        $simpul = Simpul::factory()->create();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->post("/pelaporan/simpul/{$simpul->id}/operator", ['username' => 'a b', 'password' => 'pendek'])
            ->assertSessionHasErrors(['name', 'username', 'password']);
    }

    public function test_operator_tidak_bisa_dibuat_untuk_simpul_yang_tidak_ada(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/simpul/9999/operator', $this->dataOperator())
            ->assertNotFound();
    }

    public function test_admin_pelaporan_mereset_password_operator(): void
    {
        $operator = $this->operator();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->patch("/pelaporan/operator/{$operator->id}/reset-password", ['password' => 'baru123456'])
            ->assertRedirect("/pelaporan/simpul/{$operator->simpul_id}/operator");

        $this->assertTrue(Hash::check('baru123456', $operator->fresh()->password));
    }

    public function test_reset_password_memerlukan_password_yang_valid(): void
    {
        $operator = $this->operator();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->patch("/pelaporan/operator/{$operator->id}/reset-password", ['password' => 'pendek'])
            ->assertSessionHasErrors('password');
    }

    public function test_admin_pelaporan_menonaktifkan_dan_mengaktifkan_operator(): void
    {
        $operator = $this->operator();
        $admin = $this->akun('admin-pelaporan');

        $this->actingAs($admin)->patch("/pelaporan/operator/{$operator->id}/nonaktifkan")
            ->assertRedirect("/pelaporan/simpul/{$operator->simpul_id}/operator");
        $this->assertFalse($operator->fresh()->is_active);

        $this->actingAs($admin)->patch("/pelaporan/operator/{$operator->id}/aktifkan");
        $this->assertTrue($operator->fresh()->is_active);
    }

    public function test_aksi_operator_hanya_berlaku_untuk_akun_operator_simpul(): void
    {
        $superadmin = $this->akun('superadmin');
        $admin = $this->akun('admin-pelaporan', ['username' => 'ap2']);

        $this->actingAs($admin)
            ->patch("/pelaporan/operator/{$superadmin->id}/reset-password", ['password' => 'baru123456'])
            ->assertNotFound();
        $this->actingAs($admin)->patch("/pelaporan/operator/{$superadmin->id}/nonaktifkan")->assertNotFound();

        $this->assertFalse(Hash::check('baru123456', $superadmin->fresh()->password));
        $this->assertTrue($superadmin->fresh()->is_active);
    }

    public function test_pengelolaan_operator_hanya_untuk_admin_pelaporan_dan_superadmin(): void
    {
        $simpul = Simpul::factory()->create();
        $operator = $this->operator($simpul);
        $adminBlog = $this->akun('admin', ['username' => 'blog', 'email' => 'blog@uji.test']);

        foreach ([$operator, $adminBlog] as $pengguna) {
            $this->actingAs($pengguna);
            $this->get("/pelaporan/simpul/{$simpul->id}/operator")->assertForbidden();
            $this->get("/pelaporan/simpul/{$simpul->id}/operator/create")->assertForbidden();
            $this->post("/pelaporan/simpul/{$simpul->id}/operator", $this->dataOperator())->assertForbidden();
            $this->patch("/pelaporan/operator/{$operator->id}/reset-password", ['password' => 'baru123456'])->assertForbidden();
            $this->patch("/pelaporan/operator/{$operator->id}/nonaktifkan")->assertForbidden();
            $this->patch("/pelaporan/operator/{$operator->id}/aktifkan")->assertForbidden();
            $this->get('/pelaporan/simpul')->assertForbidden();
        }

        $this->assertSame(1, User::where('simpul_id', $simpul->id)->count());
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_pengelolaan_operator(): void
    {
        $simpul = Simpul::factory()->create();

        $this->get("/pelaporan/simpul/{$simpul->id}/operator")->assertRedirect();
        $this->post("/pelaporan/simpul/{$simpul->id}/operator", $this->dataOperator())->assertRedirect();
        $this->assertSame(0, User::where('simpul_id', $simpul->id)->count());
    }

    // --- Akun Admin Pelaporan -------------------------------------------------------------

    public function test_superadmin_membuat_akun_admin_pelaporan(): void
    {
        $this->actingAs($this->akun('superadmin'))
            ->post('/pelaporan/admin-pelaporan', $this->dataOperator(['username' => 'staf.dishub']))
            ->assertRedirect('/pelaporan/admin-pelaporan');

        $admin = User::where('username', 'staf.dishub')->firstOrFail();
        $this->assertTrue($admin->hasRole('admin-pelaporan'));
        $this->assertNull($admin->simpul_id);
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('awal12345', $admin->password));
    }

    public function test_superadmin_melihat_daftar_admin_pelaporan(): void
    {
        $this->akun('admin-pelaporan');
        $this->operator();

        $this->actingAs($this->akun('superadmin'))
            ->get('/pelaporan/admin-pelaporan')
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('AdminPelaporan/Index')->has('admins', 1));
    }

    public function test_username_admin_pelaporan_harus_unik(): void
    {
        $this->akun('admin-pelaporan', ['username' => 'staf.dishub']);

        $this->actingAs($this->akun('superadmin'))
            ->post('/pelaporan/admin-pelaporan', $this->dataOperator(['username' => 'staf.dishub']))
            ->assertSessionHasErrors('username');
    }

    public function test_hanya_superadmin_yang_boleh_membuat_admin_pelaporan(): void
    {
        foreach (['admin-pelaporan', 'operator-simpul'] as $role) {
            $pengguna = $role === 'operator-simpul' ? $this->operator() : $this->akun($role);
            $this->actingAs($pengguna);
            $this->get('/pelaporan/admin-pelaporan')->assertForbidden();
            $this->get('/pelaporan/admin-pelaporan/create')->assertForbidden();
            $this->post('/pelaporan/admin-pelaporan', $this->dataOperator())->assertForbidden();
        }

        $this->assertSame(0, User::where('username', 'budi.op')->count());
    }

    // --- Login dan beranda Operator Simpul -----------------------------------------------

    public function test_operator_login_dan_diarahkan_ke_beranda(): void
    {
        $operator = $this->operator();

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertRedirect(route('pelaporan.beranda'));

        $this->assertAuthenticatedAs($operator);
    }

    public function test_login_ditolak_untuk_operator_nonaktif(): void
    {
        $operator = $this->operator(null, ['is_active' => false]);

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_ditolak_bila_simpul_operator_nonaktif(): void
    {
        $operator = $this->operator(Simpul::factory()->nonaktif()->create());

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertSessionHasErrors(['username' => 'Simpul Anda dinonaktifkan. Hubungi Admin Pelaporan.']);

        $this->assertGuest();
    }

    public function test_operator_tanpa_simpul_tidak_bisa_login(): void
    {
        $operator = $this->akun('operator-simpul');

        $this->post('/login-pelaporan', ['username' => $operator->username, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_operator_yang_sudah_login_dialihkan_dari_halaman_login_ke_beranda(): void
    {
        $this->actingAs($this->operator())
            ->get('/login-pelaporan')
            ->assertRedirect(route('pelaporan.beranda'));
    }

    public function test_beranda_operator_menampilkan_placeholder_laporan_harian_hari_ini(): void
    {
        $this->travelTo('2026-12-17 20:00:00'); // WIB
        $simpul = Simpul::factory()->create(['nama' => 'Bandara Uji']);

        $this->actingAs($this->operator($simpul))
            ->get('/pelaporan/beranda')
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p
                ->component('Beranda/Index')
                ->where('simpul.id', $simpul->id)
                ->where('simpul.nama', 'Bandara Uji')
                ->where('tanggal', '2026-12-17'));
    }

    public function test_beranda_operator_tidak_untuk_peran_lain(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role))->get('/pelaporan/beranda')->assertForbidden();
        }
    }

    public function test_operator_tidak_bisa_membuka_halaman_pengelolaan(): void
    {
        $this->actingAs($this->operator())
            ->get('/pelaporan/simpul')
            ->assertForbidden();
    }

    public function test_sesi_operator_berakhir_bila_simpulnya_dinonaktifkan(): void
    {
        $simpul = Simpul::factory()->create();
        $operator = $this->operator($simpul);
        $this->actingAs($operator);
        $simpul->update(['is_active' => false]);

        $this->get('/pelaporan/beranda')->assertRedirect(route('pelaporan.login'));
        $this->assertGuest();
    }

    // --- Ganti password sendiri -----------------------------------------------------------

    public function test_halaman_ganti_password_tampil_untuk_operator(): void
    {
        $this->actingAs($this->operator())
            ->get('/pelaporan/password')
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Akun/Password'));
    }

    public function test_operator_mengganti_password_sendiri(): void
    {
        $operator = $this->operator();

        $this->actingAs($operator)
            ->put('/pelaporan/password', [
                'current_password' => 'rahasia123',
                'password' => 'baru123456',
                'password_confirmation' => 'baru123456',
            ])
            ->assertRedirect('/pelaporan/password');

        $this->assertTrue(Hash::check('baru123456', $operator->fresh()->password));
    }

    public function test_ganti_password_memerlukan_password_saat_ini(): void
    {
        $operator = $this->operator();

        $this->actingAs($operator)
            ->put('/pelaporan/password', [
                'current_password' => 'salah',
                'password' => 'baru123456',
                'password_confirmation' => 'baru123456',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('rahasia123', $operator->fresh()->password));
    }

    public function test_ganti_password_memerlukan_konfirmasi_dan_panjang_minimal(): void
    {
        $this->actingAs($this->operator())
            ->put('/pelaporan/password', [
                'current_password' => 'rahasia123',
                'password' => 'baru123456',
                'password_confirmation' => 'beda',
            ])
            ->assertSessionHasErrors('password');

        $this->put('/pelaporan/password', [
            'current_password' => 'rahasia123',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');
    }

    public function test_tamu_tidak_bisa_mengganti_password(): void
    {
        $this->put('/pelaporan/password', [])->assertRedirect();
    }

    // --- Pintu /akses-internal ------------------------------------------------------------

    public function test_akses_internal_menolak_admin_pelaporan_dan_operator_simpul(): void
    {
        foreach (['admin-pelaporan', 'operator-simpul'] as $role) {
            $pengguna = $this->akun($role, ['email' => $role.'@uji.test', 'simpul_id' => Simpul::factory()->create()->id]);

            Livewire::withQueryParams(['key' => 'dishubkalteng2025'])
                ->test(LoginInternal::class)
                ->set('email', $pengguna->email)
                ->set('password', 'rahasia123')
                ->call('login')
                ->assertHasErrors('email');

            $this->assertGuest();
        }
    }

    public function test_akses_internal_tetap_menerima_superadmin_dan_admin_blog(): void
    {
        $superadmin = $this->akun('superadmin', ['email' => 'sa@uji.test']);
        Livewire::withQueryParams(['key' => 'dishubkalteng2025'])
            ->test(LoginInternal::class)
            ->set('email', 'sa@uji.test')
            ->set('password', 'rahasia123')
            ->call('login')
            ->assertRedirect(route('superadmin.dashboard'));
        $this->assertAuthenticatedAs($superadmin);
    }
}
