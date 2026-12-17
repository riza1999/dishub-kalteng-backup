<?php

namespace Tests\Feature\Pelaporan;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LoginPelaporanTest extends TestCase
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

    public function test_halaman_login_bisa_dibuka_tamu(): void
    {
        $this->get('/login-pelaporan')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Login'));
    }

    public function test_login_berada_di_bawah_block_ip_dan_throttle_login(): void
    {
        $routes = app('router')->getRoutes();
        foreach (['pelaporan.login', 'pelaporan.login.store'] as $name) {
            $middleware = $routes->getByName($name)->gatherMiddleware();
            $this->assertContains('block.ip', $middleware);
            $this->assertContains('throttle:login', $middleware);
        }
    }

    public function test_admin_pelaporan_berhasil_login_dan_diarahkan_ke_pengelolaan(): void
    {
        $user = $this->akun('admin-pelaporan');

        $this->post('/login-pelaporan', ['username' => $user->username, 'password' => 'rahasia123'])
            ->assertRedirect(route('pelaporan.simpul.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_superadmin_berhasil_login_dan_diarahkan_ke_pengelolaan(): void
    {
        $user = $this->akun('superadmin');

        $this->post('/login-pelaporan', ['username' => $user->username, 'password' => 'rahasia123'])
            ->assertRedirect(route('pelaporan.simpul.index'));
    }

    public function test_password_salah_ditolak(): void
    {
        $user = $this->akun('admin-pelaporan');

        $this->post('/login-pelaporan', ['username' => $user->username, 'password' => 'salah'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_username_tidak_dikenal_ditolak_dengan_pesan_yang_sama(): void
    {
        $this->post('/login-pelaporan', ['username' => 'hantu', 'password' => 'apa-saja'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_akun_nonaktif_ditolak_dengan_pesan_jelas(): void
    {
        $user = $this->akun('admin-pelaporan', ['is_active' => false]);

        $this->post('/login-pelaporan', ['username' => $user->username, 'password' => 'rahasia123'])
            ->assertSessionHasErrors(['username' => 'Akun Anda dinonaktifkan. Hubungi Admin Pelaporan.']);

        $this->assertGuest();
    }

    public function test_akun_tanpa_peran_pelaporan_ditolak(): void
    {
        $user = $this->akun('admin');

        $this->post('/login-pelaporan', ['username' => $user->username, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_username_dan_password_wajib_diisi(): void
    {
        $this->post('/login-pelaporan', [])->assertSessionHasErrors(['username', 'password']);
    }

    public function test_yang_sudah_login_dialihkan_dari_halaman_login(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->get('/login-pelaporan')
            ->assertRedirect(route('pelaporan.simpul.index'));
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))
            ->post('/pelaporan/logout')
            ->assertRedirect(route('pelaporan.login'));

        $this->assertGuest();
    }
}
