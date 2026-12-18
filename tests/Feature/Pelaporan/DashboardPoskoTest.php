<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Instansi;
use App\Models\KabupatenKota;
use App\Models\LaporanPosko;
use App\Models\Posko;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPoskoTest extends TestCase
{
    use RefreshDatabase;

    private KabupatenKota $palangka;

    private KabupatenKota $kotawaringin;

    private Instansi $tni;

    private Instansi $polri;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo(Carbon::parse('2026-12-24 10:00:00', 'Asia/Jakarta'));
        $this->palangka = KabupatenKota::where('nama', 'Kota Palangka Raya')->firstOrFail();
        $this->kotawaringin = KabupatenKota::where('nama', 'like', '%Kotawaringin Barat%')->firstOrFail();
        Instansi::query()->delete();
        $this->tni = Instansi::factory()->create(['nama' => 'TNI', 'urutan' => 1]);
        $this->polri = Instansi::factory()->create(['nama' => 'Polri', 'urutan' => 2]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function posko(string $nama, ?KabupatenKota $kab = null, string $mulai = '2026-12-20', string $selesai = '2027-01-05'): Posko
    {
        $posko = Posko::factory()->create(['nama' => $nama, 'kabupaten_kota_id' => ($kab ?? $this->palangka)->id]);
        $posko->masaOperasionals()->create(['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai]);

        return $posko;
    }

    /** @param array<int, int> $personil instansi_id => jumlah */
    private function laporan(Posko $posko, string $tanggal, array $personil = [], array $o = []): LaporanPosko
    {
        $laporan = LaporanPosko::create(array_merge([
            'posko_id' => $posko->id,
            'tanggal' => $tanggal,
            'kondisi_lalu_lintas' => 'lancar',
            'kondisi_cuaca' => 'cerah',
            'pengunjung_posko' => 0,
            'pelayanan_kesehatan' => 0,
            'pelayanan_informasi' => 0,
            'penggunaan_rest_area' => 0,
        ], $o));
        foreach ($personil as $instansiId => $jumlah) {
            $laporan->personils()->create(['instansi_id' => $instansiId, 'jumlah' => $jumlah]);
        }

        return $laporan;
    }

    private function props(string $query = '?dari=2026-12-20&sampai=2026-12-24', ?User $user = null): array
    {
        $req = $user ? $this->actingAs($user) : $this;

        return $req->get('/dashboard-transportasi'.$query)->assertOk()->viewData('page')['props'];
    }

    public function test_tanpa_posko_ringkasan_nol_dan_daftar_kosong(): void
    {
        $p = $this->props()['posko'];

        $this->assertSame(0, $p['ringkasan']['posko_aktif']);
        $this->assertSame(0, $p['ringkasan']['personil_terbanyak']);
        $this->assertSame(['pengunjung_posko' => 0, 'pelayanan_kesehatan' => 0, 'pelayanan_informasi' => 0, 'penggunaan_rest_area' => 0], $p['ringkasan']['pelayanan']);
        $this->assertSame([], $p['personil_per_instansi']);
        $this->assertSame([], $p['kabupaten_kota']);
    }

    public function test_posko_aktif_dihitung_bila_masa_operasional_beririsan_dengan_rentang(): void
    {
        $this->posko('Dalam');
        $this->posko('Setelah', null, '2026-12-26', '2027-01-05');
        $this->posko('Sebelum', null, '2026-11-01', '2026-11-30');
        Posko::factory()->nonaktif()->create(['kabupaten_kota_id' => $this->palangka->id])
            ->masaOperasionals()->create(['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2027-01-05']);

        $p = $this->props()['posko'];

        $this->assertSame(1, $p['ringkasan']['posko_aktif']);
        $this->assertSame(['Dalam'], collect($p['kabupaten_kota'])->pluck('posko')->flatten(1)->pluck('nama')->all());
    }

    public function test_personil_terbanyak_adalah_hari_tersibuk_bukan_jumlah_antarhari(): void
    {
        $a = $this->posko('A');
        $b = $this->posko('B');
        $this->laporan($a, '2026-12-21', [$this->tni->id => 10, $this->polri->id => 5]);   // hari 21: 15 + 4 = 19
        $this->laporan($b, '2026-12-21', [$this->tni->id => 4]);
        $this->laporan($a, '2026-12-22', [$this->tni->id => 12, $this->polri->id => 3]);   // hari 22: 15
        $this->laporan($b, '2026-12-23', [$this->tni->id => 1]);                           // hari 23: 1

        $p = $this->props()['posko'];

        $this->assertSame(19, $p['ringkasan']['personil_terbanyak']);
        $per = collect($p['personil_per_instansi'])->keyBy('nama');
        $this->assertSame(14, $per['TNI']['jumlah']);   // 21: 10+4, 22: 12 -> terbanyak 14
        $this->assertSame(5, $per['Polri']['jumlah']);
        $this->assertSame(['TNI', 'Polri'], collect($p['personil_per_instansi'])->pluck('nama')->all());
    }

    public function test_pelayanan_masyarakat_dijumlahkan_antarhari(): void
    {
        $a = $this->posko('A');
        $b = $this->posko('B');
        $this->laporan($a, '2026-12-21', [], ['pengunjung_posko' => 10, 'pelayanan_kesehatan' => 1, 'pelayanan_informasi' => 2, 'penggunaan_rest_area' => 3]);
        $this->laporan($a, '2026-12-22', [], ['pengunjung_posko' => 5]);
        $this->laporan($b, '2026-12-22', [], ['pengunjung_posko' => 7, 'penggunaan_rest_area' => 4]);

        $this->assertSame(
            ['pengunjung_posko' => 22, 'pelayanan_kesehatan' => 1, 'pelayanan_informasi' => 2, 'penggunaan_rest_area' => 7],
            $this->props()['posko']['ringkasan']['pelayanan'],
        );
    }

    public function test_laporan_di_luar_rentang_atau_belum_melapor_tidak_dihitung(): void
    {
        $a = $this->posko('A');
        $this->laporan($a, '2026-12-19', [$this->tni->id => 99], ['pengunjung_posko' => 99]);
        $this->laporan($a, '2026-12-22', [$this->tni->id => 50], ['pengunjung_posko' => 50, 'kondisi_cuaca' => null]);

        $p = $this->props()['posko'];

        $this->assertSame(0, $p['ringkasan']['personil_terbanyak']);
        $this->assertSame(0, $p['ringkasan']['pelayanan']['pengunjung_posko']);
    }

    public function test_filter_kabupaten_kota_membatasi_semua_angka_dan_tersimpan_di_filter(): void
    {
        $a = $this->posko('Palangka', $this->palangka);
        $b = $this->posko('Kobar', $this->kotawaringin);
        $this->laporan($a, '2026-12-22', [$this->tni->id => 3], ['pengunjung_posko' => 3]);
        $this->laporan($b, '2026-12-22', [$this->tni->id => 8], ['pengunjung_posko' => 8]);

        $props = $this->props("?dari=2026-12-20&sampai=2026-12-24&kabupaten_kota={$this->kotawaringin->id}");

        $this->assertSame($this->kotawaringin->id, $props['filter']['kabupaten_kota']);
        $this->assertSame(1, $props['posko']['ringkasan']['posko_aktif']);
        $this->assertSame(8, $props['posko']['ringkasan']['personil_terbanyak']);
        $this->assertSame(8, $props['posko']['ringkasan']['pelayanan']['pengunjung_posko']);
        $this->assertSame([$this->kotawaringin->id], collect($props['posko']['kabupaten_kota'])->pluck('id')->all());
    }

    public function test_opsi_kabupaten_kota_memuat_daerah_yang_punya_posko(): void
    {
        $this->posko('A', $this->palangka);
        $this->posko('B', $this->kotawaringin);

        $opsi = collect($this->props()['opsi']['kabupaten_kota']);

        $this->assertEqualsCanonicalizing([$this->palangka->id, $this->kotawaringin->id], $opsi->pluck('id')->all());
    }

    public function test_filter_kabupaten_kota_tidak_valid_diabaikan(): void
    {
        $this->posko('A');

        $props = $this->props('?dari=2026-12-20&sampai=2026-12-24&kabupaten_kota=abc');

        $this->assertNull($props['filter']['kabupaten_kota']);
        $this->assertSame(1, $props['posko']['ringkasan']['posko_aktif']);
    }

    public function test_accordion_dikelompokkan_per_kabupaten_kota_dengan_baris_per_hari(): void
    {
        $kobar = $this->posko('Kobar', $this->kotawaringin);
        $pky = $this->posko('Pky', $this->palangka);
        $this->laporan($pky, '2026-12-21', [$this->tni->id => 2, $this->polri->id => 3], ['kondisi_lalu_lintas' => 'ramai_lancar', 'kondisi_cuaca' => 'hujan', 'pengunjung_posko' => 4, 'pelayanan_kesehatan' => 1]);
        $this->laporan($pky, '2026-12-24', [$this->tni->id => 1], ['kondisi_lalu_lintas' => 'macet']);

        $grup = $this->props()['posko']['kabupaten_kota'];

        $this->assertSame([$this->kotawaringin->nama, 'Kota Palangka Raya'], collect($grup)->pluck('nama')->all());
        $posko = $grup[1]['posko'][0];
        $this->assertSame('Pky', $posko['nama']);
        $this->assertSame('Macet', $posko['kondisi_terakhir']['label']);
        $this->assertSame('2026-12-24', $posko['kondisi_terakhir']['tanggal']);
        $this->assertSame(['2026-12-24', '2026-12-21'], collect($posko['hari'])->pluck('tanggal')->all());
        $this->assertSame([
            'tanggal' => '2026-12-21',
            'kondisi_lalu_lintas' => 'Ramai Lancar',
            'kondisi_cuaca' => 'Hujan',
            'personil_total' => 5,
            'pelayanan' => ['pengunjung_posko' => 4, 'pelayanan_kesehatan' => 1, 'pelayanan_informasi' => 0, 'penggunaan_rest_area' => 0],
        ], $posko['hari'][1]);
        $this->assertNull($grup[0]['posko'][0]['kondisi_terakhir']);
        $this->assertSame($kobar->id, $grup[0]['posko'][0]['id']);
    }

    public function test_belum_lapor_hanya_untuk_tanggal_dalam_masa_operasional(): void
    {
        // Masa mulai 22 Des: 20-21 di luar masa, jadi bukan Belum Lapor. 22, 23, 24 dihitung; 23 sudah lapor.
        $posko = $this->posko('A', null, '2026-12-22', '2027-01-05');
        $this->laporan($posko, '2026-12-23');

        $baris = $this->props()['posko']['kabupaten_kota'][0]['posko'][0];

        $this->assertSame(['2026-12-24', '2026-12-22'], $baris['belum_lapor']);
    }

    public function test_belum_lapor_tidak_menghitung_tanggal_setelah_masa_selesai(): void
    {
        $posko = $this->posko('A', null, '2026-12-20', '2026-12-22');

        $baris = $this->props()['posko']['kabupaten_kota'][0]['posko'][0];

        $this->assertSame(['2026-12-22', '2026-12-21', '2026-12-20'], $baris['belum_lapor']);
    }

    public function test_laporan_tanpa_kondisi_tetap_belum_lapor(): void
    {
        $posko = $this->posko('A', null, '2026-12-24', '2026-12-24');
        $this->laporan($posko, '2026-12-24', [], ['kondisi_lalu_lintas' => null]);

        $baris = $this->props()['posko']['kabupaten_kota'][0]['posko'][0];

        $this->assertSame(['2026-12-24'], $baris['belum_lapor']);
        $this->assertSame([], $baris['hari']);
    }

    public function test_catatan_petugas_tidak_pernah_ada_di_props_termasuk_untuk_admin_pelaporan(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create(['username' => 'admin-pelaporan', 'email' => null]);
        $admin->assignRole('admin-pelaporan');
        $posko = $this->posko('A');
        $this->laporan($posko, '2026-12-22', [], ['catatan_petugas' => 'RAHASIA-INTERNAL-XYZ']);

        $this->assertStringNotContainsString('RAHASIA-INTERNAL-XYZ', json_encode($this->props(user: $admin)));
        $this->assertStringNotContainsString('RAHASIA-INTERNAL-XYZ', json_encode($this->props()));
        $this->assertStringNotContainsString('catatan_petugas', json_encode($this->props(user: $admin)['posko']));
    }
    private function akunPelaporan(string $role): User
    {
        $user = User::factory()->create(['username' => $role.'-uji', 'email' => $role.'@uji.test']);
        $user->assignRole($role);

        return $user;
    }

    private function bariskuPosko(array $props, string $nama): array
    {
        return collect($props['posko']['kabupaten_kota'])->pluck('posko')->flatten(1)->firstWhere('nama', $nama);
    }

    public function test_marker_membawa_titik_kondisi_dan_cuaca_pada_tanggal_terakhir_rentang(): void
    {
        $posko = $this->posko('Bundaran');
        $posko->update(['latitude' => -2.21, 'longitude' => 113.92]);
        $this->laporan($posko, '2026-12-22', [], ['kondisi_lalu_lintas' => 'lengang']);
        $this->laporan($posko, '2026-12-24', [], ['kondisi_lalu_lintas' => 'macet_total', 'kondisi_cuaca' => 'hujan']);

        $baris = $this->bariskuPosko($this->props(), 'Bundaran');

        $this->assertSame(-2.21, $baris['latitude']);
        $this->assertSame(113.92, $baris['longitude']);
        $this->assertSame('lapor', $baris['status_terakhir']);
        $this->assertSame('macet_total', $baris['kondisi_terakhir']['value']);
        $this->assertSame('Macet Total', $baris['kondisi_terakhir']['label']);
        $this->assertSame('#7f1d1d', $baris['kondisi_terakhir']['warna']);
        $this->assertSame('Hujan', $baris['kondisi_terakhir']['cuaca']);
        $this->assertSame('Kota Palangka Raya', $baris['kabupaten_kota']);
    }

    public function test_tanggal_terakhir_mengikuti_rentang_filter(): void
    {
        $posko = $this->posko('Bundaran');
        $this->laporan($posko, '2026-12-22', [], ['kondisi_lalu_lintas' => 'lengang']);
        $this->laporan($posko, '2026-12-24', [], ['kondisi_lalu_lintas' => 'macet']);

        $baris = $this->bariskuPosko($this->props('?dari=2026-12-20&sampai=2026-12-22'), 'Bundaran');

        $this->assertSame('lengang', $baris['kondisi_terakhir']['value']);
        $this->assertSame('2026-12-22', $baris['kondisi_terakhir']['tanggal']);
    }

    public function test_posko_belum_lapor_pada_tanggal_terakhir_ditandai(): void
    {
        $posko = $this->posko('Bundaran');
        $this->laporan($posko, '2026-12-22');

        $baris = $this->bariskuPosko($this->props(), 'Bundaran');

        $this->assertSame('belum_lapor', $baris['status_terakhir']);
        $this->assertNull($baris['kondisi_terakhir']);
    }

    public function test_posko_di_luar_masa_operasional_pada_tanggal_terakhir_bukan_belum_lapor(): void
    {
        $this->posko('Selesai Dini', null, '2026-12-20', '2026-12-22');

        $baris = $this->bariskuPosko($this->props(), 'Selesai Dini');

        $this->assertSame('di_luar_masa', $baris['status_terakhir']);
    }

    public function test_posko_tanpa_titik_lokasi_tetap_ada_di_accordion_dengan_koordinat_kosong(): void
    {
        $this->posko('Tanpa Titik');

        $baris = $this->bariskuPosko($this->props(), 'Tanpa Titik');

        $this->assertNull($baris['latitude']);
        $this->assertNull($baris['longitude']);
    }

    public function test_jumlah_posko_tanpa_titik_lokasi_hanya_untuk_admin_pelaporan(): void
    {
        $this->posko('Ada Titik')->update(['latitude' => -2.21, 'longitude' => 113.92]);
        $this->posko('Kosong A');
        $this->posko('Kosong B');

        $this->assertNull($this->props()['poskoTanpaTitikLokasi']);
        $this->assertNull($this->props('?dari=2026-12-20&sampai=2026-12-24', $this->akunPelaporan('operator-posko'))['poskoTanpaTitikLokasi']);

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->assertSame(2, $this->props('?dari=2026-12-20&sampai=2026-12-24', $this->akunPelaporan($role))['poskoTanpaTitikLokasi']);
        }
    }

    public function test_jumlah_posko_tanpa_titik_lokasi_mengikuti_filter_kabupaten_kota(): void
    {
        $this->posko('Palangka Kosong');
        $this->posko('Kotawaringin Kosong', $this->kotawaringin);

        $props = $this->props('?dari=2026-12-20&sampai=2026-12-24&kabupaten_kota='.$this->kotawaringin->id, $this->akunPelaporan('admin-pelaporan'));

        $this->assertSame(1, $props['poskoTanpaTitikLokasi']);
    }
}
