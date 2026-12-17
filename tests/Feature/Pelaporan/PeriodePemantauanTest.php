<?php

namespace Tests\Feature\Pelaporan;

use App\Models\PeriodePemantauan;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PeriodePemantauanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00'); // WIB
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
            'nama' => 'Nataru 2025/26',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-30',
            'hari_h' => '2026-12-25',
        ], $override);
    }

    private function periode(array $override = []): PeriodePemantauan
    {
        return PeriodePemantauan::create($this->data($override));
    }

    private function dashboard(string $query = ''): array
    {
        $props = null;
        $this->get('/dashboard-transportasi'.$query)->assertOk()
            ->assertInertia(function (Assert $page) use (&$props) {
                $props = $page->toArray()['props'];
            });

        return $props;
    }

    public function test_admin_pelaporan_dan_superadmin_mengelola_periode(): void
    {
        foreach (['admin-pelaporan', 'superadmin'] as $role) {
            $this->actingAs($this->akun($role))
                ->get('/pelaporan/periode')
                ->assertOk()
                ->assertInertia(fn (Assert $p) => $p->component('Periode/Index'));
            $this->get('/pelaporan/periode/create')->assertOk()->assertInertia(fn (Assert $p) => $p->component('Periode/Form'));
        }
    }

    public function test_peran_lain_dan_tamu_ditolak(): void
    {
        $periode = $this->periode();
        $endpoints = [
            ['get', '/pelaporan/periode'],
            ['get', '/pelaporan/periode/create'],
            ['post', '/pelaporan/periode'],
            ['get', "/pelaporan/periode/{$periode->id}/edit"],
            ['put', "/pelaporan/periode/{$periode->id}"],
            ['delete', "/pelaporan/periode/{$periode->id}"],
        ];

        foreach (['admin', 'operator-simpul'] as $role) {
            $user = $this->akun($role);
            foreach ($endpoints as [$method, $url]) {
                $this->actingAs($user)->$method($url, $this->data(['nama' => 'Ubahan']))->assertForbidden();
            }
        }

        auth()->logout();
        foreach ($endpoints as [$method, $url]) {
            $this->$method($url, $this->data())->assertRedirect(route('pelaporan.login'));
        }
        $this->assertDatabaseCount('periode_pemantauans', 1);
        $this->assertSame('Nataru 2025/26', $periode->fresh()->nama);
    }

    public function test_membuat_mengubah_dan_menghapus_periode(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/periode', $this->data())->assertRedirect(route('pelaporan.periode.index'));
        $this->assertDatabaseHas('periode_pemantauans', $this->data());

        $periode = PeriodePemantauan::firstOrFail();
        $this->get("/pelaporan/periode/{$periode->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $p) => $p->component('Periode/Form')->where('periode.id', $periode->id));

        $this->put("/pelaporan/periode/{$periode->id}", $this->data(['nama' => 'Nama Baru']))
            ->assertRedirect(route('pelaporan.periode.index'));
        $this->assertSame('Nama Baru', $periode->fresh()->nama);

        $this->delete("/pelaporan/periode/{$periode->id}")->assertRedirect(route('pelaporan.periode.index'));
        $this->assertDatabaseCount('periode_pemantauans', 0);
    }

    public function test_validasi_periode(): void
    {
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/periode', [])
            ->assertSessionHasErrors(['nama', 'tanggal_mulai', 'tanggal_selesai', 'hari_h']);
        $this->post('/pelaporan/periode', $this->data(['nama' => '']))->assertSessionHasErrors('nama');
        $this->post('/pelaporan/periode', $this->data(['tanggal_selesai' => '2026-12-09']))->assertSessionHasErrors('tanggal_selesai');
        $this->post('/pelaporan/periode', $this->data(['hari_h' => '2026-12-09']))->assertSessionHasErrors('hari_h');
        $this->post('/pelaporan/periode', $this->data(['hari_h' => '2026-12-31']))->assertSessionHasErrors('hari_h');
        $this->post('/pelaporan/periode', $this->data(['tanggal_mulai' => 'bukan-tanggal']))->assertSessionHasErrors('tanggal_mulai');
        $this->assertDatabaseCount('periode_pemantauans', 0);

        // Batas rentang boleh sama dengan Hari-H, dan periode satu hari valid.
        $this->post('/pelaporan/periode', $this->data(['hari_h' => '2026-12-10']))->assertSessionHasNoErrors();
        $this->post('/pelaporan/periode', $this->data(['nama' => 'Sehari', 'tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2026-12-20', 'hari_h' => '2026-12-20']))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('periode_pemantauans', 2);
    }

    public function test_validasi_saat_mengubah_periode(): void
    {
        $periode = $this->periode();

        $this->actingAs($this->akun('admin-pelaporan'))
            ->put("/pelaporan/periode/{$periode->id}", $this->data(['hari_h' => '2027-01-05']))
            ->assertSessionHasErrors('hari_h');
        $this->assertSame('2026-12-25', $periode->fresh()->hari_h->format('Y-m-d'));
    }

    public function test_dashboard_menyertakan_daftar_periode(): void
    {
        $a = $this->periode(['nama' => 'Lama', 'tanggal_mulai' => '2025-12-10', 'tanggal_selesai' => '2025-12-30', 'hari_h' => '2025-12-25']);
        $b = $this->periode();

        $periodes = $this->dashboard()['periodes'];

        $this->assertSame([$b->id, $a->id], array_column($periodes, 'id')); // terbaru dulu
        $this->assertSame(
            ['id' => $b->id, 'nama' => 'Nataru 2025/26', 'dari' => '2026-12-10', 'sampai' => '2026-12-30', 'hari_h' => '2026-12-25'],
            $periodes[0],
        );
    }

    public function test_memilih_periode_mengatur_rentang_tanggal(): void
    {
        $periode = $this->periode(['tanggal_mulai' => '2026-12-01', 'tanggal_selesai' => '2026-12-14', 'hari_h' => '2026-12-07']);

        $filter = $this->dashboard("?periode={$periode->id}")['filter'];

        $this->assertSame('2026-12-01', $filter['dari']);
        $this->assertSame('2026-12-14', $filter['sampai']);
        $this->assertSame($periode->id, $filter['periode']);
    }

    public function test_periode_yang_masih_berjalan_dipotong_di_hari_ini(): void
    {
        $periode = $this->periode();

        $props = $this->dashboard("?periode={$periode->id}");

        $this->assertSame('2026-12-10', $props['filter']['dari']);
        $this->assertSame('2026-12-17', $props['filter']['sampai']);
    }

    public function test_periode_yang_belum_mulai_jatuh_ke_default_tujuh_hari(): void
    {
        $periode = $this->periode(['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2026-12-30', 'hari_h' => '2026-12-25']);

        $filter = $this->dashboard("?periode={$periode->id}")['filter'];

        $this->assertSame('2026-12-11', $filter['dari']);
        $this->assertSame('2026-12-17', $filter['sampai']);
        $this->assertNull($filter['periode']);
    }

    public function test_periode_tidak_dikenal_jatuh_ke_default(): void
    {
        $filter = $this->dashboard('?periode=999')['filter'];

        $this->assertSame('2026-12-11', $filter['dari']);
        $this->assertNull($filter['periode']);
    }

    public function test_label_h_benar_untuk_setiap_tanggal_periode(): void
    {
        $periode = $this->periode(['tanggal_mulai' => '2026-12-10', 'tanggal_selesai' => '2026-12-16', 'hari_h' => '2026-12-13']);

        $props = $this->dashboard("?periode={$periode->id}");

        $this->assertSame([
            '2026-12-10' => 'H-3',
            '2026-12-11' => 'H-2',
            '2026-12-12' => 'H-1',
            '2026-12-13' => 'H',
            '2026-12-14' => 'H+1',
            '2026-12-15' => 'H+2',
            '2026-12-16' => 'H+3',
        ], $props['labelH']);
        $this->assertSame(array_keys($props['labelH']), array_column($props['rekap']['tren'], 'tanggal'));
    }

    public function test_label_h_melintasi_pergantian_bulan_dan_tahun(): void
    {
        $this->travelTo('2027-01-10 08:00:00');
        $periode = $this->periode(['tanggal_mulai' => '2026-12-25', 'tanggal_selesai' => '2027-01-03', 'hari_h' => '2026-12-31']);

        $label = $this->dashboard("?periode={$periode->id}")['labelH'];

        $this->assertSame('H-6', $label['2026-12-25']);
        $this->assertSame('H', $label['2026-12-31']);
        $this->assertSame('H+1', $label['2027-01-01']);
        $this->assertSame('H+3', $label['2027-01-03']);
    }

    public function test_tanpa_periode_tidak_ada_label_h(): void
    {
        $this->assertSame([], $this->dashboard()['labelH']);
    }

    public function test_default_memakai_periode_yang_mencakup_hari_ini(): void
    {
        $this->periode(['nama' => 'Lampau', 'tanggal_mulai' => '2026-11-01', 'tanggal_selesai' => '2026-11-30', 'hari_h' => '2026-11-15']);
        $berjalan = $this->periode(['tanggal_mulai' => '2026-12-14', 'tanggal_selesai' => '2026-12-20', 'hari_h' => '2026-12-17']);

        $props = $this->dashboard();

        $this->assertSame('2026-12-14', $props['filter']['dari']);
        $this->assertSame('2026-12-17', $props['filter']['sampai']);
        $this->assertSame($berjalan->id, $props['filter']['periode']);
        $this->assertSame('H', $props['labelH']['2026-12-17']);
    }

    public function test_default_periode_mencakup_hari_ini_pada_batas_awal_dan_akhir(): void
    {
        $akhir = $this->periode(['tanggal_mulai' => '2026-12-01', 'tanggal_selesai' => '2026-12-17', 'hari_h' => '2026-12-05']);
        $this->assertSame($akhir->id, $this->dashboard()['filter']['periode']);

        $akhir->delete();
        $awal = $this->periode(['tanggal_mulai' => '2026-12-17', 'tanggal_selesai' => '2026-12-25', 'hari_h' => '2026-12-20']);
        $this->assertSame($awal->id, $this->dashboard()['filter']['periode']);
    }

    public function test_default_periode_tumpang_tindih_memilih_mulai_terbaru_lalu_id_terbesar(): void
    {
        $this->periode(['nama' => 'Mulai awal', 'tanggal_mulai' => '2026-12-01', 'tanggal_selesai' => '2026-12-31', 'hari_h' => '2026-12-15']);
        $terbaru = $this->periode(['nama' => 'Mulai akhir', 'tanggal_mulai' => '2026-12-15', 'tanggal_selesai' => '2026-12-31', 'hari_h' => '2026-12-20']);
        $this->assertSame($terbaru->id, $this->dashboard()['filter']['periode']);

        $kembar = $this->periode(['nama' => 'Kembar', 'tanggal_mulai' => '2026-12-15', 'tanggal_selesai' => '2026-12-20', 'hari_h' => '2026-12-18']);
        $this->assertSame($kembar->id, $this->dashboard()['filter']['periode']);
    }

    public function test_default_tujuh_hari_bila_tidak_ada_periode_yang_mencakup_hari_ini(): void
    {
        $this->periode(['tanggal_mulai' => '2026-12-01', 'tanggal_selesai' => '2026-12-16', 'hari_h' => '2026-12-05']);

        $filter = $this->dashboard()['filter'];

        $this->assertSame('2026-12-11', $filter['dari']);
        $this->assertSame('2026-12-17', $filter['sampai']);
        $this->assertNull($filter['periode']);
    }

    public function test_filter_tanggal_eksplisit_mengalahkan_default_periode(): void
    {
        $this->periode(['tanggal_mulai' => '2026-12-14', 'tanggal_selesai' => '2026-12-20', 'hari_h' => '2026-12-17']);

        $filter = $this->dashboard('?dari=2026-12-01&sampai=2026-12-05')['filter'];

        $this->assertSame('2026-12-01', $filter['dari']);
        $this->assertSame('2026-12-05', $filter['sampai']);
        $this->assertNull($filter['periode']);
    }

    public function test_filter_moda_saja_tetap_memakai_default_periode(): void
    {
        $periode = $this->periode(['tanggal_mulai' => '2026-12-14', 'tanggal_selesai' => '2026-12-20', 'hari_h' => '2026-12-17']);

        $filter = $this->dashboard('?moda=udara')['filter'];

        $this->assertSame($periode->id, $filter['periode']);
        $this->assertSame('2026-12-14', $filter['dari']);
        $this->assertSame('udara', $filter['moda']);
    }

    private function lama(): PeriodePemantauan
    {
        return $this->periode(['nama' => 'Nataru 2024/25', 'tanggal_mulai' => '2025-12-10', 'tanggal_selesai' => '2025-12-30', 'hari_h' => '2025-12-25']);
    }

    public function test_admin_menetapkan_mengubah_dan_mengosongkan_periode_pembanding(): void
    {
        $lama = $this->lama();
        $lebihLama = $this->periode(['nama' => 'Nataru 2023/24', 'tanggal_mulai' => '2024-12-10', 'tanggal_selesai' => '2024-12-30', 'hari_h' => '2024-12-25']);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/periode', $this->data(['periode_pembanding_id' => $lama->id]))
            ->assertRedirect(route('pelaporan.periode.index'));
        $baru = PeriodePemantauan::where('nama', 'Nataru 2025/26')->firstOrFail();
        $this->assertSame($lama->id, $baru->periode_pembanding_id);

        $this->put("/pelaporan/periode/{$baru->id}", $this->data(['periode_pembanding_id' => $lebihLama->id]))
            ->assertSessionHasNoErrors();
        $this->assertSame($lebihLama->id, $baru->fresh()->periode_pembanding_id);

        $this->put("/pelaporan/periode/{$baru->id}", $this->data(['periode_pembanding_id' => null]))
            ->assertSessionHasNoErrors();
        $this->assertNull($baru->fresh()->periode_pembanding_id);
    }

    public function test_periode_pembanding_ditolak_bila_diri_sendiri_atau_tidak_berakhir_sebelum_mulai(): void
    {
        $periode = $this->periode();
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->put("/pelaporan/periode/{$periode->id}", $this->data(['periode_pembanding_id' => $periode->id]))
            ->assertSessionHasErrors('periode_pembanding_id');

        $tumpang = $this->periode(['nama' => 'Tumpang', 'tanggal_mulai' => '2026-11-20', 'tanggal_selesai' => '2026-12-10', 'hari_h' => '2026-12-01']);
        $this->put("/pelaporan/periode/{$periode->id}", $this->data(['periode_pembanding_id' => $tumpang->id]))
            ->assertSessionHasErrors('periode_pembanding_id');

        $sesudah = $this->periode(['nama' => 'Sesudah', 'tanggal_mulai' => '2027-12-10', 'tanggal_selesai' => '2027-12-30', 'hari_h' => '2027-12-25']);
        $this->put("/pelaporan/periode/{$periode->id}", $this->data(['periode_pembanding_id' => $sesudah->id]))
            ->assertSessionHasErrors('periode_pembanding_id');

        $this->post('/pelaporan/periode', $this->data(['nama' => 'Baru', 'periode_pembanding_id' => 9999]))
            ->assertSessionHasErrors('periode_pembanding_id');

        $this->assertNull($periode->fresh()->periode_pembanding_id);
    }

    public function test_periode_pembanding_boleh_berakhir_sehari_sebelum_mulai(): void
    {
        $sebelum = $this->periode(['nama' => 'Sebelum', 'tanggal_mulai' => '2026-11-20', 'tanggal_selesai' => '2026-12-09', 'hari_h' => '2026-12-01']);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->post('/pelaporan/periode', $this->data(['nama' => 'Baru', 'periode_pembanding_id' => $sebelum->id]))
            ->assertSessionHasNoErrors();
    }

    public function test_menghapus_periode_pembanding_mengosongkan_pasangan_tanpa_menghapus_periode_lain(): void
    {
        $lama = $this->lama();
        $baru = $this->periode(['periode_pembanding_id' => $lama->id]);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->delete("/pelaporan/periode/{$lama->id}")->assertRedirect(route('pelaporan.periode.index'));

        $this->assertNotNull($baru->fresh());
        $this->assertNull($baru->fresh()->periode_pembanding_id);
    }

    public function test_daftar_pengelolaan_dan_form_menampilkan_periode_pembanding(): void
    {
        $lama = $this->lama();
        $baru = $this->periode(['periode_pembanding_id' => $lama->id]);
        $this->actingAs($this->akun('admin-pelaporan'));

        $this->get('/pelaporan/periode')->assertInertia(function (Assert $p) use ($lama, $baru) {
            $rows = collect($p->toArray()['props']['periodes'])->keyBy('id');
            $this->assertSame('Nataru 2024/25', $rows[$baru->id]['pembanding']);
            $this->assertNull($rows[$lama->id]['pembanding']);
        });

        $this->get("/pelaporan/periode/{$baru->id}/edit")->assertInertia(
            fn (Assert $p) => $p->where('periode.periode_pembanding_id', $lama->id)->has('kandidatPembanding', 1)
        );
    }

    public function test_dashboard_publik_tidak_berubah_oleh_periode_pembanding(): void
    {
        $lama = $this->lama();
        $baru = $this->periode(['periode_pembanding_id' => $lama->id]);

        $this->assertSame(
            ['id' => $baru->id, 'nama' => 'Nataru 2025/26', 'dari' => '2026-12-10', 'sampai' => '2026-12-30', 'hari_h' => '2026-12-25'],
            $this->dashboard()['periodes'][0],
        );
    }
}
