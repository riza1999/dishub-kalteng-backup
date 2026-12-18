<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Moda;
use App\Models\JadwalRutin;
use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class JadwalRutinTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->simpul = Simpul::factory()->create(['moda' => Moda::Udara]);
        $this->simpul->tempat->update(['kode' => 'PKY']);
    }

    private function akun(string $role, ?Simpul $s = null): User
    {
        $user = User::factory()->create(['username' => $role.uniqid(), 'email' => null, 'simpul_id' => $role === 'operator-simpul' ? ($s ?? $this->simpul)->id : null]);
        $user->assignRole($role);

        return $user;
    }

    private function tempat(string $kode, array $o = []): Tempat
    {
        return Tempat::factory()->create($o + ['kode' => $kode, 'moda' => Moda::Udara]);
    }

    private function url(?Simpul $s = null): string
    {
        return '/pelaporan/jadwal-rutin/'.($s ?? $this->simpul)->id;
    }

    private function data(array $o = []): array
    {
        return $o + ['arah' => 'berangkat', 'tempat_lawan_id' => $this->tempat('CGK'.uniqid())->id, 'hari' => [1, 3, 5]];
    }

    private function simpan(User $u, array $o = [], ?Simpul $s = null): TestResponse
    {
        return $this->actingAs($u)->post($this->url($s), $this->data($o));
    }

    public function test_operator_membuat_mengubah_dan_menghapus_jadwal_rutin_simpulnya(): void
    {
        $op = $this->akun('operator-simpul');
        [$lawan, $a, $b] = [$this->tempat('CGK'), $this->tempat('AAA'), $this->tempat('BBB')];

        $this->simpan($op, ['tempat_lawan_id' => $lawan->id, 'persinggahan' => [$b->id, $a->id], 'kendaraan' => 'GA-123', 'waktu' => '06:30', 'hari' => [5, 1]])
            ->assertRedirect($this->url())->assertSessionHasNoErrors();

        $j = JadwalRutin::with('persinggahans')->firstOrFail();
        $this->assertSame($this->simpul->id, $j->simpul_id);
        $this->assertSame($lawan->id, $j->tempat_lawan_id);
        $this->assertSame(['BBB', 'AAA'], $j->persinggahans->pluck('kode')->all());
        $this->assertSame('GA-123', $j->kendaraan);
        $this->assertSame('06:30', $j->waktu);
        $this->assertSame([1, 5], $j->hari);

        $this->actingAs($op)->put($this->url().'/'.$j->id, $this->data(['arah' => 'datang', 'tempat_lawan_id' => $lawan->id, 'hari' => [2], 'kendaraan' => '']))
            ->assertRedirect($this->url())->assertSessionHasNoErrors();
        $j->refresh();
        $this->assertSame('datang', $j->arah->value);
        $this->assertSame([2], $j->hari);
        $this->assertSame([], $j->persinggahans->pluck('id')->all());
        $this->assertNull($j->kendaraan);

        $this->actingAs($op)->delete($this->url().'/'.$j->id)->assertRedirect($this->url());
        $this->assertSame(0, JadwalRutin::count());
    }

    public function test_admin_pelaporan_dan_superadmin_mengelola_semua_simpul(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $u = $this->akun($role);
            $this->actingAs($u)->get($this->url())->assertOk();
            $this->simpan($u)->assertSessionHasNoErrors();
        }
        $this->assertSame(2, JadwalRutin::count());
        $j = JadwalRutin::first();
        $this->actingAs($this->akun('admin-pelaporan'))->put($this->url().'/'.$j->id, $this->data(['hari' => [7]]))->assertSessionHasNoErrors();
        $this->assertSame([7], $j->fresh()->hari);
        $this->actingAs($this->akun('superadmin'))->delete($this->url().'/'.$j->id);
        $this->assertSame(1, JadwalRutin::count());
    }

    public function test_operator_ditolak_untuk_jadwal_rutin_simpul_lain(): void
    {
        $lain = Simpul::factory()->create(['moda' => Moda::Udara]);
        $j = JadwalRutin::factory()->for($lain)->create();
        $op = $this->akun('operator-simpul');

        $this->actingAs($op)->get($this->url($lain))->assertForbidden();
        $this->simpan($op, [], $lain)->assertForbidden();
        $this->actingAs($op)->put($this->url($lain).'/'.$j->id, $this->data())->assertForbidden();
        $this->actingAs($op)->delete($this->url($lain).'/'.$j->id)->assertForbidden();
        // Id Jadwal Rutin Simpul lain lewat URL Simpul sendiri tidak cocok.
        $this->actingAs($op)->delete($this->url().'/'.$j->id)->assertNotFound();
        $this->actingAs($op)->put($this->url().'/'.$j->id, $this->data(['hari' => [7]]))->assertNotFound();
        $this->assertNotSame([7], $j->fresh()->hari);
        $this->assertSame(1, JadwalRutin::count());
    }

    public function test_peran_admin_blog_dan_tamu_ditolak(): void
    {
        $admin = $this->akun('admin');
        $this->actingAs($admin)->get($this->url())->assertForbidden();
        $this->simpan($admin)->assertForbidden();
        auth()->logout();
        $this->get($this->url())->assertRedirect();
        $this->assertSame(0, JadwalRutin::count());
    }

    public function test_tempat_lawan_wajib_aktif_semoda_dan_bukan_tempat_simpul(): void
    {
        $op = $this->akun('operator-simpul');
        $this->simpan($op, ['tempat_lawan_id' => null])->assertSessionHasErrors('tempat_lawan_id');
        $this->simpan($op, ['tempat_lawan_id' => $this->tempat('DRT', ['moda' => Moda::Darat])->id])->assertSessionHasErrors('tempat_lawan_id');
        $this->simpan($op, ['tempat_lawan_id' => $this->tempat('OFF', ['is_active' => false])->id])->assertSessionHasErrors('tempat_lawan_id');
        $this->simpan($op, ['tempat_lawan_id' => $this->simpul->tempat_id])->assertSessionHasErrors('tempat_lawan_id');
        $this->assertSame(0, JadwalRutin::count());
    }

    public function test_persinggahan_wajib_aktif_dan_semoda(): void
    {
        $op = $this->akun('operator-simpul');
        $this->simpan($op, ['persinggahan' => [$this->tempat('DRT', ['moda' => Moda::Darat])->id]])->assertSessionHasErrors('persinggahan.0');
        $this->simpan($op, ['persinggahan' => [$this->tempat('OFF', ['is_active' => false])->id]])->assertSessionHasErrors('persinggahan.0');
        $this->assertSame(0, JadwalRutin::count());
    }

    public function test_tempat_nonaktif_yang_sudah_tercatat_boleh_dipertahankan_saat_mengubah(): void
    {
        $op = $this->akun('operator-simpul');
        $lawan = $this->tempat('CGK');
        $this->simpan($op, ['tempat_lawan_id' => $lawan->id]);
        $lawan->update(['is_active' => false]);
        $j = JadwalRutin::firstOrFail();

        $this->actingAs($op)->put($this->url().'/'.$j->id, $this->data(['tempat_lawan_id' => $lawan->id, 'kendaraan' => 'X']))->assertSessionHasNoErrors();
        $this->assertSame('X', $j->fresh()->kendaraan);
    }

    public function test_minimal_satu_hari_dan_nilai_hari_valid(): void
    {
        $op = $this->akun('operator-simpul');
        $this->simpan($op, ['hari' => []])->assertSessionHasErrors('hari');
        $this->simpan($op, ['hari' => null])->assertSessionHasErrors('hari');
        $this->simpan($op, ['hari' => [0]])->assertSessionHasErrors('hari.0');
        $this->simpan($op, ['hari' => [8]])->assertSessionHasErrors('hari.0');
        $this->simpan($op, ['hari' => [1, 1]])->assertSessionHasErrors();
        $this->assertSame(0, JadwalRutin::count());
    }

    public function test_kendaraan_dan_jam_opsional_tetapi_jam_harus_valid(): void
    {
        $op = $this->akun('operator-simpul');
        $this->simpan($op, ['waktu' => '25:99'])->assertSessionHasErrors('waktu');
        $this->simpan($op, ['kendaraan' => '', 'waktu' => ''])->assertSessionHasNoErrors();
        $j = JadwalRutin::firstOrFail();
        $this->assertNull($j->kendaraan);
        $this->assertNull($j->waktu);
    }

    public function test_halaman_menampilkan_baris_rute_dan_pilihan_tempat(): void
    {
        $lawan = $this->tempat('CGK', ['nama' => 'Soekarno-Hatta']);
        $singgah = $this->tempat('SGH');
        $j = JadwalRutin::factory()->for($this->simpul)->create(['arah' => 'datang', 'tempat_lawan_id' => $lawan->id, 'hari' => [6, 7], 'waktu' => '08:00']);
        $j->simpanPersinggahan([$singgah->id]);
        JadwalRutin::factory()->for(Simpul::factory()->create(['moda' => Moda::Udara]))->create();

        $this->actingAs($this->akun('operator-simpul'))->get($this->url())->assertInertia(fn (Assert $page) => $page
            ->component('JadwalRutin/Index')
            ->where('simpul.id', $this->simpul->id)
            ->has('jadwals', 1)
            ->where('jadwals.0.rute', 'CGK-SGH-PKY')
            ->where('jadwals.0.hari', [6, 7])
            ->where('jadwals.0.persinggahan', [$singgah->id])
            ->where('jadwals.0.waktu', '08:00')
            ->where('bisaPilihSimpul', false)
            ->where('tempatOptions', fn ($o) => collect($o)->pluck('kode')->contains('CGK')));
    }

    public function test_pengelola_melihat_daftar_simpul_dengan_jumlah_jadwal_dan_operator_diarahkan_ke_simpulnya(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'))->get($this->url())->assertInertia(fn (Assert $page) => $page
            ->where('bisaPilihSimpul', true)->has('simpuls'));
        $this->actingAs($this->akun('admin-pelaporan'))->get('/pelaporan/jadwal-rutin')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('JadwalRutin/Daftar')
                ->has('simpuls.0', fn ($s) => $s->hasAll(['id', 'nama', 'moda', 'moda_label', 'is_active', 'jumlah_jadwal'])));
        $op = $this->akun('operator-simpul');
        $this->actingAs($op)->get('/pelaporan/jadwal-rutin')->assertRedirect($this->url());
    }

    public function test_mengelola_jadwal_rutin_tidak_membuat_laporan_harian_dan_tidak_mengubah_perjalanan(): void
    {
        $laporan = LaporanHarian::create(['simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-16']);
        $p = Perjalanan::factory()->for($laporan)->create(['penumpang' => 42]);
        $sebelum = $p->fresh()->toArray();
        $op = $this->akun('operator-simpul');

        $this->simpan($op);
        $j = JadwalRutin::firstOrFail();
        $this->actingAs($op)->put($this->url().'/'.$j->id, $this->data(['hari' => [2]]));
        $this->actingAs($op)->get($this->url());
        $this->actingAs($op)->delete($this->url().'/'.$j->id);

        $this->assertSame(1, LaporanHarian::count());
        $this->assertSame(1, Perjalanan::count());
        $this->assertEquals($sebelum, $p->fresh()->toArray());
    }

    public function test_seeder_mengisi_jadwal_rutin_dari_workbook_dan_aman_dijalankan_ulang(): void
    {
        $this->seed(\Database\Seeders\JadwalRutinSeeder::class);
        $jumlah = JadwalRutin::count();
        $this->assertGreaterThan(0, $jumlah);

        $pky = Simpul::whereHas('tempat', fn ($q) => $q->where('moda', 'darat')->where('kode', 'PKY'))->firstOrFail();
        $ke_pbun = $pky->jadwalRutins()->whereHas('tempatLawan', fn ($q) => $q->where('kode', 'P.BUN'))->where('arah', 'berangkat')->with('persinggahans')->firstOrFail();
        $this->assertSame('PKY-SMPT-P.BUN', $ke_pbun->rute('PKY'));
        $this->assertSame([1, 2, 3, 4, 5, 6, 7], $ke_pbun->hari);

        // Rute yang tidak pernah berjalan di workbook tidak dibuat.
        $this->assertFalse($pky->jadwalRutins()->whereHas('tempatLawan', fn ($q) => $q->where('kode', 'PARAHANGAN'))->where('arah', 'berangkat')->exists());

        // Jadwal buatan operator dipertahankan; menjalankan ulang tidak menggandakan.
        $ke_pbun->update(['hari' => [1]]);
        $milik_operator = JadwalRutin::factory()->for($pky)->create();
        $this->seed(\Database\Seeders\JadwalRutinSeeder::class);
        $this->assertSame($jumlah + 1, JadwalRutin::count());
        $this->assertTrue(JadwalRutin::whereKey($milik_operator->id)->exists());
        $this->assertSame([1, 2, 3, 4, 5, 6, 7], $ke_pbun->fresh()->hari);
    }
}
