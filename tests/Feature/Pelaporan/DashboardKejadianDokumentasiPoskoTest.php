<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\LaporanPosko;
use App\Models\PeriodePemantauan;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardKejadianDokumentasiPoskoTest extends TestCase
{
    use RefreshDatabase;

    private Posko $posko;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(RoleSeeder::class);
        $this->travelTo(Carbon::parse('2026-12-24 10:00:00', 'Asia/Jakarta'));

        $this->posko = Posko::factory()->create([
            'nama' => 'Posko Km 10',
            'kabupaten_kota_id' => KabupatenKota::where('nama', 'Kota Palangka Raya')->firstOrFail()->id,
        ]);
        $this->simpul = Simpul::factory()->create(['nama' => 'Bandara Tjilik Riwut']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function akun(string $role): User
    {
        $user = User::factory()->create(['username' => $role.'-'.uniqid(), 'email' => null]);
        $user->assignRole($role);

        return $user;
    }

    private function kejadianPosko(array $o = []): KejadianMenonjol
    {
        return KejadianMenonjol::forceCreate(array_merge([
            'posko_id' => $this->posko->id, 'tanggal' => '2026-12-24', 'waktu' => '14:10',
            'judul' => 'Kecelakaan Km 22', 'uraian' => 'Truk terguling.',
        ], $o));
    }

    private function kejadianSimpul(array $o = []): KejadianMenonjol
    {
        return KejadianMenonjol::forceCreate(array_merge([
            'simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-24', 'waktu' => '08:00',
            'judul' => 'Kabut tebal', 'uraian' => 'Jarak pandang pendek.',
        ], $o));
    }

    private function foto($induk): int
    {
        $path = 'pelaporan/dokumentasi/'.uniqid().'.jpg';
        Storage::disk('public')->put($path, 'x');

        return $induk->dokumentasis()->create(['path' => $path])->id;
    }

    private function laporanPosko(string $tanggal = '2026-12-24'): LaporanPosko
    {
        return LaporanPosko::create(['posko_id' => $this->posko->id, 'tanggal' => $tanggal]);
    }

    private function props(?User $user = null, string $query = '?dari=2026-12-20&sampai=2026-12-24'): array
    {
        $r = ($user ? $this->actingAs($user) : $this)->get('/dashboard-transportasi'.$query)->assertOk();

        return $r->viewData('page')['props'];
    }

    public function test_kejadian_posko_tampil_di_publik_berlabel_posko_dan_kabupaten_kota(): void
    {
        $this->kejadianPosko();
        $this->kejadianSimpul();

        $kejadian = collect($this->props()['kejadian'])->keyBy('judul');

        $this->assertCount(2, $kejadian);
        $this->assertSame('posko', $kejadian['Kecelakaan Km 22']['sumber']);
        $this->assertSame('Posko Km 10', $kejadian['Kecelakaan Km 22']['label']);
        $this->assertSame('Kota Palangka Raya', $kejadian['Kecelakaan Km 22']['kabupaten_kota']);
        $this->assertSame('simpul', $kejadian['Kabut tebal']['sumber']);
        $this->assertSame('Bandara Tjilik Riwut', $kejadian['Kabut tebal']['label']);
        $this->assertNull($kejadian['Kabut tebal']['kabupaten_kota']);
    }

    public function test_kejadian_posko_tersembunyi_hanya_terlihat_pengelola(): void
    {
        $this->kejadianPosko(['judul' => 'Tersembunyi', 'is_hidden' => true]);
        $this->kejadianPosko(['judul' => 'Tampil']);

        $this->assertSame(['Tampil'], array_column($this->props()['kejadian'], 'judul'));
        $this->assertSame(['Tampil'], array_column($this->props($this->akun('operator-posko'))['kejadian'], 'judul'));

        foreach (['admin-pelaporan', 'superadmin'] as $peran) {
            $kejadian = collect($this->props($this->akun($peran))['kejadian'])->keyBy('judul');
            $this->assertCount(2, $kejadian, $peran);
            $this->assertTrue($kejadian['Tersembunyi']['disembunyikan']);
            $this->assertFalse($kejadian['Tampil']['disembunyikan']);
        }
    }

    public function test_kejadian_gabungan_urut_terbaru_dulu(): void
    {
        $this->kejadianSimpul(['judul' => 'Pagi', 'waktu' => '08:00']);
        $this->kejadianPosko(['judul' => 'Siang', 'waktu' => '14:10']);
        $this->kejadianPosko(['judul' => 'Kemarin', 'tanggal' => '2026-12-23']);

        $this->assertSame(['Siang', 'Pagi', 'Kemarin'], array_column($this->props()['kejadian'], 'judul'));
    }

    public function test_dokumentasi_posko_dari_laporan_dan_kejadian_tampil_berlabel_posko(): void
    {
        $dariLaporan = $this->foto($this->laporanPosko());
        $dariKejadian = $this->foto($this->kejadianPosko());
        $tersembunyi = $this->foto($this->kejadianPosko(['is_hidden' => true]));
        $dariSimpul = $this->foto($this->kejadianSimpul());

        $galeri = collect($this->props()['dokumentasi'])->keyBy('id');

        $this->assertEqualsCanonicalizing([$dariLaporan, $dariKejadian, $dariSimpul], $galeri->keys()->all());
        $this->assertArrayNotHasKey($tersembunyi, $galeri->all());
        foreach ([$dariLaporan, $dariKejadian] as $id) {
            $this->assertSame('posko', $galeri[$id]['sumber']);
            $this->assertSame('Posko Km 10', $galeri[$id]['label']);
            $this->assertSame('Kota Palangka Raya', $galeri[$id]['kabupaten_kota']);
        }
        $this->assertSame('simpul', $galeri[$dariSimpul]['sumber']);
        $this->assertSame('Bandara Tjilik Riwut', $galeri[$dariSimpul]['label']);
    }

    public function test_filter_moda_atau_simpul_mengecualikan_data_posko(): void
    {
        $this->kejadianPosko();
        $this->kejadianSimpul();
        $this->foto($this->laporanPosko());
        $this->foto($this->kejadianPosko(['judul' => 'Lain']));
        $fotoSimpul = $this->foto($this->kejadianSimpul(['judul' => 'Foto']));

        foreach (['?moda='.$this->simpul->moda->value, '?simpul='.$this->simpul->id] as $q) {
            $props = $this->props(null, $q.'&dari=2026-12-20&sampai=2026-12-24');
            $this->assertSame(['posko' => false], ['posko' => in_array('posko', array_column($props['kejadian'], 'sumber'), true)], $q);
            $this->assertCount(2, $props['kejadian'], $q);
            $this->assertSame(['simpul'], array_values(array_unique(array_column($props['dokumentasi'], 'sumber'))), $q);
            $this->assertSame([$fotoSimpul], array_column($props['dokumentasi'], 'id'), $q);
        }
    }

    public function test_filter_tanggal_dan_periode_berlaku_untuk_data_posko(): void
    {
        $this->kejadianPosko(['judul' => 'Dalam', 'tanggal' => '2026-12-22']);
        $this->kejadianPosko(['judul' => 'Luar', 'tanggal' => '2026-12-18']);
        $dalam = $this->foto($this->laporanPosko('2026-12-22'));
        $this->foto($this->laporanPosko('2026-12-18'));

        $props = $this->props(null, '?dari=2026-12-21&sampai=2026-12-23');
        $this->assertSame(['Dalam'], array_column($props['kejadian'], 'judul'));
        $this->assertSame([$dalam], array_column($props['dokumentasi'], 'id'));

        $periode = PeriodePemantauan::create(['nama' => 'Nataru', 'tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2027-01-05', 'hari_h' => '2026-12-25']);
        $props = $this->props(null, '?periode='.$periode->id);
        $this->assertSame(['Dalam'], array_column($props['kejadian'], 'judul'));
        $this->assertSame([$dalam], array_column($props['dokumentasi'], 'id'));
    }

    public function test_foto_laporan_harian_simpul_tetap_tampil(): void
    {
        $laporan = LaporanHarian::create(['simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-24']);
        $id = $this->foto($laporan);

        $this->assertSame([$id], array_column($this->props()['dokumentasi'], 'id'));
    }
}
