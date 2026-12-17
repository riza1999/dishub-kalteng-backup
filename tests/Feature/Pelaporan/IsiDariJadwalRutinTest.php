<?php

namespace Tests\Feature\Pelaporan;

use App\Models\JadwalRutin;
use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IsiDariJadwalRutinTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00'); // Kamis (hari ISO 4)
        $this->simpul = Simpul::factory()->create();
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.uniqid(), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operator(?Simpul $s = null): User
    {
        return $this->akun('operator-simpul', ['simpul_id' => ($s ?? $this->simpul)->id]);
    }

    private function tempat(string $kode, ?Simpul $s = null): Tempat
    {
        return Tempat::factory()->create(['kode' => $kode, 'moda' => ($s ?? $this->simpul)->moda]);
    }

    private function jadwal(array $hari, string $lawan, array $attrs = [], ?Simpul $s = null): JadwalRutin
    {
        return JadwalRutin::factory()->for($s ?? $this->simpul)->create(array_merge([
            'hari' => $hari, 'tempat_lawan_id' => $this->tempat($lawan, $s)->id,
        ], $attrs));
    }

    private function url(string $tanggal = '2026-12-17', ?Simpul $s = null): string
    {
        return '/pelaporan/laporan/'.($s ?? $this->simpul)->id.'/'.$tanggal.'/isi-jadwal';
    }

    public function test_hanya_baris_yang_berlaku_pada_hari_tanggal_disalin_dengan_nilai_baku(): void
    {
        $a = $this->tempat('AAA');
        $j = $this->jadwal([4, 5], 'CGK', ['arah' => 'datang', 'kendaraan' => 'GA-123', 'waktu' => '08:30']);
        $j->simpanPersinggahan([$a->id]);
        $this->jadwal([1, 2, 3], 'SUB'); // bukan Kamis

        $this->actingAs($this->operator())->post($this->url())
            ->assertRedirect('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17')
            ->assertSessionHasNoErrors();

        $laporan = LaporanHarian::where('tanggal', '2026-12-17')->firstOrFail();
        $this->assertSame(1, $laporan->perjalanans()->count());
        $p = $laporan->perjalanans()->with('persinggahans')->first();
        $this->assertSame('datang', $p->arah->value);
        $this->assertSame($j->tempat_lawan_id, $p->tempat_lawan_id);
        $this->assertSame('GA-123', $p->kendaraan);
        $this->assertSame('08:30', $p->waktu);
        $this->assertSame('normal', $p->status->value);
        $this->assertSame(0, $p->penumpang);
        $this->assertNull($p->kargo_kg);
        $this->assertSame(['AAA'], $p->persinggahans->pluck('kode')->all());
    }

    public function test_hari_ditentukan_dari_tanggal_laporan_bukan_hari_ini(): void
    {
        $this->jadwal([3], 'RABU');
        $this->jadwal([4], 'KAMIS');

        $this->actingAs($this->operator())->post($this->url('2026-12-16'))->assertSessionHasNoErrors(); // Rabu

        $this->assertSame(['RABU'], LaporanHarian::where('tanggal', '2026-12-16')->first()->perjalanans()->with('tempatLawan')->get()->pluck('tempatLawan.kode')->all());
    }

    public function test_jadwal_simpul_lain_tidak_ikut(): void
    {
        $this->jadwal([4], 'LAIN', [], Simpul::factory()->create());
        $this->jadwal([4], 'SAYA');

        $this->actingAs($this->operator())->post($this->url())->assertSessionHasNoErrors();

        $this->assertSame(['SAYA'], Perjalanan::with('tempatLawan')->get()->pluck('tempatLawan.kode')->all());
    }

    public function test_ditolak_jika_laporan_sudah_punya_perjalanan_dan_tidak_menggandakan(): void
    {
        $this->jadwal([4], 'JADWAL');
        $laporan = LaporanHarian::create(['simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-17']);
        Perjalanan::factory()->for($laporan)->create(['tempat_lawan_id' => $this->tempat('ADA')->id]);

        $this->actingAs($this->operator())->post($this->url())
            ->assertSessionHasErrors(['isiJadwal' => 'Laporan Harian tanggal ini sudah punya Perjalanan, tidak bisa diisi dari Jadwal Rutin.']);

        $this->assertSame(['ADA'], $laporan->perjalanans()->with('tempatLawan')->get()->pluck('tempatLawan.kode')->all());
    }

    public function test_tanpa_baris_yang_berlaku_tidak_membuat_apa_apa_dan_ada_pesan(): void
    {
        $this->jadwal([1], 'SENIN');

        $this->actingAs($this->operator())->post($this->url())
            ->assertSessionHasErrors(['isiJadwal' => 'Tidak ada Jadwal Rutin yang berlaku pada hari Kamis.']);

        $this->assertSame(0, Perjalanan::count());
        $this->assertNull(LaporanHarian::where('tanggal', '2026-12-17')->first()?->diubah_pada);
    }

    public function test_memperbarui_pengubah_terakhir_dan_waktu_ubah(): void
    {
        $this->jadwal([4], 'CGK');
        $operator = $this->operator();

        $this->actingAs($operator)->post($this->url())->assertSessionHasNoErrors();

        $laporan = LaporanHarian::where('tanggal', '2026-12-17')->firstOrFail();
        $this->assertSame($operator->id, $laporan->diubah_oleh);
        $this->assertNotNull($laporan->diubah_pada);
    }

    public function test_otorisasi_operator_hanya_simpulnya_sendiri_dan_admin_boleh_semua(): void
    {
        $lain = Simpul::factory()->create();
        $this->jadwal([4], 'LAIN', [], $lain);

        $this->actingAs($this->operator())->post($this->url('2026-12-17', $lain))->assertForbidden();
        $this->assertSame(0, Perjalanan::count());

        $this->actingAs($this->akun('admin-pelaporan'))->post($this->url('2026-12-17', $lain))->assertSessionHasNoErrors();
        $this->assertSame(1, Perjalanan::count());

        auth()->logout();
        $this->post($this->url())->assertRedirect(route('pelaporan.login'));
    }

    public function test_tanggal_masa_depan_ditolak(): void
    {
        $this->actingAs($this->operator())->post($this->url('2026-12-18'))->assertNotFound();
    }

    public function test_jadwal_tidak_mengisi_laporan_sendiri_sehingga_tanggal_tetap_belum_lapor(): void
    {
        $this->jadwal([1, 2, 3, 4, 5, 6, 7], 'CGK');

        $this->travel(3)->days();

        $this->assertSame(0, LaporanHarian::count());
        $this->assertSame(0, Perjalanan::count());
    }
}
