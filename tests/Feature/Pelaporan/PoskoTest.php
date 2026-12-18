<?php

namespace Tests\Feature\Pelaporan;

use App\Models\KabupatenKota;
use App\Models\MasaOperasional;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PoskoTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/pelaporan/kelola-posko';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function kabupaten(string $nama = 'Kota Palangka Raya'): KabupatenKota
    {
        return KabupatenKota::where('nama', $nama)->firstOrFail();
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.fake()->unique()->numerify('###'), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operatorPosko(string $kabupaten = 'Kota Palangka Raya'): User
    {
        return $this->akun('operator-posko', ['kabupaten_kota_id' => $this->kabupaten($kabupaten)->id]);
    }

    private function admin(string $role = 'admin-pelaporan'): User
    {
        return $this->akun($role);
    }

    private function posko(string $kabupaten = 'Kota Palangka Raya', array $attrs = []): Posko
    {
        return Posko::factory()->create(array_merge(['kabupaten_kota_id' => $this->kabupaten($kabupaten)->id], $attrs));
    }

    private function masa(Posko $posko, string $mulai, string $selesai): MasaOperasional
    {
        return $posko->masaOperasionals()->create(['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai]);
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'nama' => 'Posko Rest Area Km 20',
            'kabupaten_kota_id' => $this->kabupaten()->id,
            'keterangan_lokasi' => 'Rest area Km 20 jalan Trans Kalimantan',
            'latitude' => '',
            'longitude' => '',
        ], $override);
    }

    // --- Akses ---------------------------------------------------------------------------------

    public function test_tamu_dan_operator_simpul_tidak_bisa_mengelola_posko(): void
    {
        $this->get(self::URL)->assertRedirect();

        $operatorSimpul = $this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]);
        $this->actingAs($operatorSimpul)->get(self::URL)->assertForbidden();
        $this->actingAs($operatorSimpul)->post(self::URL, $this->data())->assertForbidden();
        $this->assertSame(0, Posko::count());
    }

    // --- Menambah ------------------------------------------------------------------------------

    public function test_admin_pelaporan_dan_superadmin_menambah_posko_di_daerah_mana_pun(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $i => $role) {
            $kab = $this->kabupaten($i === 0 ? 'Kota Palangka Raya' : 'Kabupaten Kotawaringin Barat');

            $this->actingAs($this->admin($role))
                ->post(self::URL, $this->data(['nama' => "Posko {$i}", 'kabupaten_kota_id' => $kab->id, 'latitude' => '-2.224195', 'longitude' => '113.945254']))
                ->assertRedirect(self::URL);

            $posko = Posko::where('nama', "Posko {$i}")->firstOrFail();
            $this->assertSame($kab->id, $posko->kabupaten_kota_id);
            $this->assertSame('Rest area Km 20 jalan Trans Kalimantan', $posko->keterangan_lokasi);
            $this->assertEqualsWithDelta(-2.224195, $posko->latitude, 0.000001);
            $this->assertEqualsWithDelta(113.945254, $posko->longitude, 0.000001);
            $this->assertTrue($posko->is_active);
        }
    }

    public function test_operator_posko_menambah_posko_dan_daerahnya_diambil_dari_akun(): void
    {
        $operator = $this->operatorPosko('Kota Palangka Raya');
        $lain = $this->kabupaten('Kabupaten Kotawaringin Barat');

        // Isian kabupaten/kota diabaikan, daerah selalu dari akun.
        $this->actingAs($operator)
            ->post(self::URL, $this->data(['kabupaten_kota_id' => $lain->id]))
            ->assertRedirect(self::URL);

        $this->assertSame($operator->kabupaten_kota_id, Posko::firstOrFail()->kabupaten_kota_id);

        // Tanpa isian kabupaten/kota pun berhasil.
        $payload = $this->data();
        unset($payload['kabupaten_kota_id']);
        $this->actingAs($operator)->post(self::URL, array_merge($payload, ['nama' => 'Posko B']))->assertSessionHasNoErrors();
        $this->assertSame(2, Posko::where('kabupaten_kota_id', $operator->kabupaten_kota_id)->count());
    }

    public function test_admin_wajib_memilih_kabupaten_kota_dari_kalimantan_tengah(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(self::URL, $this->data(['kabupaten_kota_id' => null]))->assertSessionHasErrors('kabupaten_kota_id');
        $this->actingAs($admin)->post(self::URL, $this->data(['kabupaten_kota_id' => 999999]))->assertSessionHasErrors('kabupaten_kota_id');

        $luar = KabupatenKota::whereHas('provinsi', fn ($q) => $q->where('nama', '!=', 'Kalimantan Tengah'))->firstOrFail();
        $this->actingAs($admin)->post(self::URL, $this->data(['kabupaten_kota_id' => $luar->id]))->assertSessionHasErrors('kabupaten_kota_id');

        $this->assertSame(0, Posko::count());
    }

    public function test_nama_dan_keterangan_lokasi_wajib(): void
    {
        $this->actingAs($this->admin())
            ->post(self::URL, $this->data(['nama' => '', 'keterangan_lokasi' => '']))
            ->assertSessionHasErrors(['nama', 'keterangan_lokasi']);
    }

    // --- Titik Lokasi --------------------------------------------------------------------------

    public function test_titik_lokasi_boleh_kosong(): void
    {
        $this->actingAs($this->admin())->post(self::URL, $this->data())->assertSessionHasNoErrors();

        $posko = Posko::firstOrFail();
        $this->assertNull($posko->latitude);
        $this->assertNull($posko->longitude);
    }

    public function test_titik_lokasi_harus_terisi_keduanya_atau_kosong_keduanya(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(self::URL, $this->data(['latitude' => '-2.2']))->assertSessionHasErrors('longitude');
        $this->actingAs($admin)->post(self::URL, $this->data(['longitude' => '113.9']))->assertSessionHasErrors('latitude');
        $this->assertSame(0, Posko::count());
    }

    public function test_titik_lokasi_harus_di_dalam_kalimantan_tengah(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(self::URL, $this->data(['latitude' => '-6.2', 'longitude' => '113.9']))->assertSessionHasErrors('latitude');
        $this->actingAs($admin)->post(self::URL, $this->data(['latitude' => '-2.2', 'longitude' => '106.8']))->assertSessionHasErrors('longitude');
        $this->assertSame(0, Posko::count());
    }

    // --- Mengubah, menonaktifkan, mengaktifkan --------------------------------------------------

    public function test_admin_mengubah_posko_termasuk_kabupaten_kotanya(): void
    {
        $posko = $this->posko();
        $baru = $this->kabupaten('Kabupaten Kotawaringin Barat');

        $this->actingAs($this->admin())
            ->put(self::URL."/{$posko->id}", $this->data(['nama' => 'Nama Baru', 'kabupaten_kota_id' => $baru->id]))
            ->assertRedirect(self::URL);

        $posko->refresh();
        $this->assertSame('Nama Baru', $posko->nama);
        $this->assertSame($baru->id, $posko->kabupaten_kota_id);
    }

    public function test_operator_posko_mengubah_posko_daerahnya_tanpa_bisa_memindahkan_daerah(): void
    {
        $operator = $this->operatorPosko();
        $posko = $this->posko();
        $lain = $this->kabupaten('Kabupaten Kotawaringin Barat');

        $this->actingAs($operator)
            ->put(self::URL."/{$posko->id}", $this->data(['nama' => 'Diubah Operator', 'kabupaten_kota_id' => $lain->id]))
            ->assertRedirect(self::URL);

        $posko->refresh();
        $this->assertSame('Diubah Operator', $posko->nama);
        $this->assertSame($operator->kabupaten_kota_id, $posko->kabupaten_kota_id);
    }

    public function test_posko_dinonaktifkan_dan_diaktifkan_kembali_bukan_dihapus(): void
    {
        $posko = $this->posko();

        $this->actingAs($this->operatorPosko())->patch(self::URL."/{$posko->id}/nonaktifkan")->assertRedirect(self::URL);
        $this->assertFalse($posko->fresh()->is_active);

        $this->actingAs($this->admin())->patch(self::URL."/{$posko->id}/aktifkan")->assertRedirect(self::URL);
        $this->assertTrue($posko->fresh()->is_active);
    }

    // --- Batas antardaerah ---------------------------------------------------------------------

    public function test_operator_posko_tidak_bisa_mengubah_atau_mengganti_status_posko_daerah_lain(): void
    {
        $operator = $this->operatorPosko('Kota Palangka Raya');
        $asing = $this->posko('Kabupaten Kotawaringin Barat', ['nama' => 'Posko Asing']);

        $this->actingAs($operator)->put(self::URL."/{$asing->id}", $this->data(['nama' => 'Dibajak']))->assertForbidden();
        $this->actingAs($operator)->patch(self::URL."/{$asing->id}/nonaktifkan")->assertForbidden();
        $this->actingAs($operator)->patch(self::URL."/{$asing->id}/aktifkan")->assertForbidden();

        $asing->refresh();
        $this->assertSame('Posko Asing', $asing->nama);
        $this->assertTrue($asing->is_active);
    }

    public function test_operator_posko_tidak_bisa_mengelola_masa_operasional_posko_daerah_lain(): void
    {
        $operator = $this->operatorPosko('Kota Palangka Raya');
        $asing = $this->posko('Kabupaten Kotawaringin Barat');
        $masa = $this->masa($asing, '2026-12-20', '2027-01-05');
        $url = self::URL."/{$asing->id}/masa-operasional";

        $this->actingAs($operator)->get($url)->assertForbidden();
        $this->actingAs($operator)->post($url, ['tanggal_mulai' => '2027-02-01', 'tanggal_selesai' => '2027-02-10'])->assertForbidden();
        $this->actingAs($operator)->put("{$url}/{$masa->id}", ['tanggal_mulai' => '2026-12-21', 'tanggal_selesai' => '2027-01-05'])->assertForbidden();
        $this->actingAs($operator)->delete("{$url}/{$masa->id}")->assertForbidden();

        $this->assertSame(1, $asing->masaOperasionals()->count());
        $this->assertSame('2026-12-20', $masa->fresh()->tanggal_mulai->format('Y-m-d'));
    }

    public function test_masa_operasional_harus_milik_posko_di_url(): void
    {
        $a = $this->posko(attrs: ['nama' => 'A']);
        $b = $this->posko(attrs: ['nama' => 'B']);
        $masaB = $this->masa($b, '2026-12-20', '2027-01-05');

        $this->actingAs($this->admin())
            ->delete(self::URL."/{$a->id}/masa-operasional/{$masaB->id}")
            ->assertNotFound();
        $this->assertSame(1, MasaOperasional::count());
    }

    // --- Daftar --------------------------------------------------------------------------------

    public function test_operator_posko_hanya_melihat_posko_daerahnya(): void
    {
        $operator = $this->operatorPosko('Kota Palangka Raya');
        $this->posko('Kota Palangka Raya', ['nama' => 'Posko Sendiri']);
        $this->posko('Kota Palangka Raya', ['nama' => 'Posko Nonaktif', 'is_active' => false]);
        $this->posko('Kabupaten Kotawaringin Barat', ['nama' => 'Posko Asing']);

        $this->actingAs($operator)->get(self::URL)->assertOk()->assertInertia(fn (Assert $p) => $p
            ->component('Posko/Index')
            ->has('poskos', 2)
            ->where('poskos.0.nama', 'Posko Nonaktif')
            ->where('poskos.1.nama', 'Posko Sendiri')
            ->where('bisaPilihDaerah', false)
            ->where('daerah.nama', 'Kota Palangka Raya'));

        // Operator tidak bisa melebar ke daerah lain lewat filter.
        $asing = $this->kabupaten('Kabupaten Kotawaringin Barat');
        $this->actingAs($operator)->get(self::URL.'?kabupaten_kota_id='.$asing->id)
            ->assertInertia(fn (Assert $p) => $p->has('poskos', 2));
    }

    public function test_admin_melihat_semua_posko_dan_bisa_memfilter_kabupaten_kota(): void
    {
        $this->posko('Kota Palangka Raya', ['nama' => 'PKY 1']);
        $this->posko('Kabupaten Kotawaringin Barat', ['nama' => 'KOBAR 1']);
        $kobar = $this->kabupaten('Kabupaten Kotawaringin Barat');

        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $admin = $this->admin($role);

            $this->actingAs($admin)->get(self::URL)->assertOk()->assertInertia(fn (Assert $p) => $p
                ->has('poskos', 2)
                ->where('bisaPilihDaerah', true)
                ->has('wilayahOptions')
                ->where('filters.kabupaten_kota_id', null));

            $this->actingAs($admin)->get(self::URL.'?kabupaten_kota_id='.$kobar->id)
                ->assertInertia(fn (Assert $p) => $p
                    ->has('poskos', 1)
                    ->where('poskos.0.nama', 'KOBAR 1')
                    ->where('filters.kabupaten_kota_id', $kobar->id));
        }
    }

    // --- Masa Operasional ----------------------------------------------------------------------

    public function test_menambah_mengubah_dan_menghapus_masa_operasional(): void
    {
        $operator = $this->operatorPosko();
        $posko = $this->posko();
        $url = self::URL."/{$posko->id}/masa-operasional";

        $this->actingAs($operator)->post($url, ['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2027-01-05'])
            ->assertRedirect($url);
        $masa = $posko->masaOperasionals()->firstOrFail();
        $this->assertSame('2026-12-20', $masa->tanggal_mulai->format('Y-m-d'));
        $this->assertSame('2027-01-05', $masa->tanggal_selesai->format('Y-m-d'));

        $this->actingAs($operator)->put("{$url}/{$masa->id}", ['tanggal_mulai' => '2026-12-22', 'tanggal_selesai' => '2027-01-03'])
            ->assertRedirect($url);
        $this->assertSame('2026-12-22', $masa->fresh()->tanggal_mulai->format('Y-m-d'));

        $this->actingAs($operator)->delete("{$url}/{$masa->id}")->assertRedirect($url);
        $this->assertSame(0, $posko->masaOperasionals()->count());
    }

    public function test_satu_posko_boleh_punya_beberapa_masa_operasional_dan_admin_mengelolanya(): void
    {
        $posko = $this->posko('Kabupaten Kotawaringin Barat');
        $url = self::URL."/{$posko->id}/masa-operasional";
        $admin = $this->admin();

        $this->actingAs($admin)->post($url, ['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2027-01-05'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post($url, ['tanggal_mulai' => '2027-03-25', 'tanggal_selesai' => '2027-04-05'])->assertSessionHasNoErrors();

        $this->assertSame(2, $posko->masaOperasionals()->count());

        $this->actingAs($admin)->get($url)->assertOk()->assertInertia(fn (Assert $p) => $p
            ->component('Posko/MasaOperasional')
            ->where('posko.id', $posko->id)
            ->has('masas', 2)
            ->where('masas.0.dari', '2026-12-20'));
    }

    public function test_tanggal_selesai_tidak_boleh_sebelum_tanggal_mulai_tetapi_satu_hari_boleh(): void
    {
        $posko = $this->posko();
        $url = self::URL."/{$posko->id}/masa-operasional";
        $admin = $this->admin();

        $this->actingAs($admin)->post($url, ['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2026-12-19'])
            ->assertSessionHasErrors('tanggal_selesai');
        $this->actingAs($admin)->post($url, ['tanggal_mulai' => '', 'tanggal_selesai' => 'kemarin'])
            ->assertSessionHasErrors(['tanggal_mulai', 'tanggal_selesai']);
        $this->assertSame(0, $posko->masaOperasionals()->count());

        $this->actingAs($admin)->post($url, ['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2026-12-20'])
            ->assertSessionHasNoErrors();
        $this->assertSame(1, $posko->masaOperasionals()->count());
    }

    public function test_masa_operasional_yang_tumpang_tindih_di_posko_yang_sama_ditolak_dengan_pesan_jelas(): void
    {
        $posko = $this->posko();
        $this->masa($posko, '2026-12-20', '2027-01-05');
        $url = self::URL."/{$posko->id}/masa-operasional";
        $admin = $this->admin();

        // Tumpang-tindih sebagian, di dalam, membungkus, dan bersentuhan di satu hari yang sama.
        foreach ([['2027-01-03', '2027-01-10'], ['2026-12-25', '2026-12-26'], ['2026-12-01', '2027-02-01'], ['2026-12-10', '2026-12-20'], ['2027-01-05', '2027-01-09']] as [$mulai, $selesai]) {
            $this->actingAs($admin)->post($url, ['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai])
                ->assertSessionHasErrors(['tanggal_mulai' => 'Tumpang-tindih dengan Masa Operasional 20 Des 2026 – 5 Jan 2027. Pilih tanggal di luar rentang itu.']);
        }
        $this->assertSame(1, $posko->masaOperasionals()->count());

        // Berurutan tanpa menyentuh boleh.
        $this->actingAs($admin)->post($url, ['tanggal_mulai' => '2027-01-06', 'tanggal_selesai' => '2027-01-10'])->assertSessionHasNoErrors();
        $this->assertSame(2, $posko->masaOperasionals()->count());
    }

    public function test_masa_operasional_posko_lain_tidak_dihitung_tumpang_tindih(): void
    {
        $a = $this->posko(attrs: ['nama' => 'A']);
        $b = $this->posko(attrs: ['nama' => 'B']);
        $this->masa($a, '2026-12-20', '2027-01-05');

        $this->actingAs($this->admin())
            ->post(self::URL."/{$b->id}/masa-operasional", ['tanggal_mulai' => '2026-12-22', 'tanggal_selesai' => '2027-01-02'])
            ->assertSessionHasNoErrors();
        $this->assertSame(1, $b->masaOperasionals()->count());
    }

    public function test_mengubah_masa_operasional_tidak_bentrok_dengan_dirinya_sendiri_tetapi_dengan_yang_lain(): void
    {
        $posko = $this->posko();
        $pertama = $this->masa($posko, '2026-12-20', '2027-01-05');
        $this->masa($posko, '2027-03-25', '2027-04-05');
        $url = self::URL."/{$posko->id}/masa-operasional/{$pertama->id}";
        $admin = $this->admin();

        $this->actingAs($admin)->put($url, ['tanggal_mulai' => '2026-12-18', 'tanggal_selesai' => '2027-01-08'])->assertSessionHasNoErrors();
        $this->assertSame('2026-12-18', $pertama->fresh()->tanggal_mulai->format('Y-m-d'));

        $this->actingAs($admin)->put($url, ['tanggal_mulai' => '2026-12-18', 'tanggal_selesai' => '2027-03-30'])
            ->assertSessionHasErrors('tanggal_mulai');
        $this->assertSame('2027-01-08', $pertama->fresh()->tanggal_selesai->format('Y-m-d'));
    }

    // --- Beranda Operator Posko ----------------------------------------------------------------

    public function test_beranda_menampilkan_posko_daerah_dengan_masa_operasional_yang_berjalan(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-25 10:00', 'Asia/Jakarta'));
        $operator = $this->operatorPosko();
        $posko = $this->posko('Kota Palangka Raya', ['nama' => 'Posko Berjalan']);
        $this->masa($posko, '2026-11-01', '2026-11-10');
        $this->masa($posko, '2026-12-20', '2027-01-05');
        $this->masa($posko, '2027-03-25', '2027-04-05');
        $this->posko('Kabupaten Kotawaringin Barat', ['nama' => 'Posko Asing']);

        $this->actingAs($operator)->get('/pelaporan/posko')->assertOk()->assertInertia(fn (Assert $p) => $p
            ->component('Posko/Beranda')
            ->has('poskos', 1)
            ->where('poskos.0.nama', 'Posko Berjalan')
            ->where('poskos.0.masa.dari', '2026-12-20')
            ->where('poskos.0.masa.sampai', '2027-01-05')
            ->where('poskos.0.masa.berjalan', true));
    }

    public function test_beranda_menampilkan_masa_berikutnya_bila_belum_berjalan_dan_kosong_bila_sudah_lewat_semua(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-10 23:30', 'Asia/Jakarta'));
        $operator = $this->operatorPosko();
        $akanDatang = $this->posko(attrs: ['nama' => 'Akan Datang']);
        $this->masa($akanDatang, '2026-11-01', '2026-11-10');
        $this->masa($akanDatang, '2026-12-20', '2027-01-05');
        $lewat = $this->posko(attrs: ['nama' => 'Sudah Lewat']);
        $this->masa($lewat, '2026-11-01', '2026-11-10');
        $this->posko(attrs: ['nama' => 'Tanpa Masa']);

        $this->actingAs($operator)->get('/pelaporan/posko')->assertInertia(fn (Assert $p) => $p
            ->has('poskos', 3)
            ->where('poskos.0.nama', 'Akan Datang')
            ->where('poskos.0.masa.dari', '2026-12-20')
            ->where('poskos.0.masa.berjalan', false)
            ->where('poskos.1.nama', 'Sudah Lewat')
            ->where('poskos.1.masa', null)
            ->where('poskos.2.nama', 'Tanpa Masa')
            ->where('poskos.2.masa', null));
    }

    public function test_hari_ini_dihitung_menurut_wib(): void
    {
        // 17:30 UTC tanggal 24 sudah 25 Desember 00:30 WIB.
        Carbon::setTestNow(Carbon::parse('2026-12-24 17:30', 'UTC'));
        $operator = $this->operatorPosko();
        $posko = $this->posko();
        $this->masa($posko, '2026-12-25', '2026-12-31');

        $this->actingAs($operator)->get('/pelaporan/posko')->assertInertia(fn (Assert $p) => $p
            ->where('poskos.0.masa.berjalan', true));
    }
}
