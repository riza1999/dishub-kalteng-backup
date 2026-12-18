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
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LaporanPoskoPersonilTest extends TestCase
{
    use RefreshDatabase;

    private Posko $posko;

    private User $operator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->travelTo(Carbon::parse('2026-12-24 10:00:00', 'Asia/Jakarta'));

        $kab = KabupatenKota::where('nama', 'Kota Palangka Raya')->firstOrFail();
        $this->posko = Posko::factory()->create(['kabupaten_kota_id' => $kab->id]);
        $this->posko->masaOperasionals()->create(['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2027-01-05']);
        $this->operator = User::factory()->create(['username' => 'opr-posko', 'email' => null, 'kabupaten_kota_id' => $kab->id]);
        $this->operator->assignRole('operator-posko');
        Instansi::query()->delete();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function url(string $tanggal = '2026-12-24'): string
    {
        return "/pelaporan/laporan-posko/{$this->posko->id}/{$tanggal}";
    }

    private function isian(array $personil = [], array $o = []): array
    {
        return array_merge([
            'kondisi_lalu_lintas' => 'lancar',
            'kondisi_cuaca' => 'cerah',
            'personil' => $personil,
        ], $o);
    }

    private function simpan(array $personil, string $tanggal = '2026-12-24')
    {
        return $this->actingAs($this->operator)->put($this->url($tanggal), $this->isian($personil));
    }

    public function test_form_menampilkan_instansi_aktif_sesuai_urutan_dengan_nilai_awal_nol(): void
    {
        $b = Instansi::factory()->create(['nama' => 'Polri', 'urutan' => 2]);
        $a = Instansi::factory()->create(['nama' => 'TNI', 'urutan' => 1]);
        Instansi::factory()->nonaktif()->create(['nama' => 'Lama', 'urutan' => 3]);

        $this->actingAs($this->operator)->get($this->url())->assertInertia(fn (Assert $p) => $p
            ->has('personil', 2)
            ->where('personil.0.instansi_id', $a->id)
            ->where('personil.0.nama', 'TNI')
            ->where('personil.0.jumlah', 0)
            ->where('personil.1.instansi_id', $b->id)
            ->where('total_personil', 0));
    }

    public function test_menyimpan_personil_per_instansi_dan_total_di_ringkasan(): void
    {
        $a = Instansi::factory()->create(['urutan' => 1]);
        $b = Instansi::factory()->create(['urutan' => 2]);

        $this->simpan([$a->id => 4, $b->id => 6])->assertSessionHasNoErrors();

        $laporan = LaporanPosko::firstOrFail();
        $this->assertSame(4, $laporan->personils()->where('instansi_id', $a->id)->value('jumlah'));
        $this->actingAs($this->operator)->get($this->url())->assertInertia(fn (Assert $p) => $p
            ->where('personil.0.jumlah', 4)
            ->where('personil.1.jumlah', 6)
            ->where('total_personil', 10));
    }

    public function test_menyimpan_ulang_memperbarui_angka_tanpa_menggandakan_baris(): void
    {
        $a = Instansi::factory()->create();

        $this->simpan([$a->id => 4])->assertSessionHasNoErrors();
        $this->simpan([$a->id => 9])->assertSessionHasNoErrors();

        $this->assertSame(1, LaporanPosko::firstOrFail()->personils()->count());
        $this->assertSame(9, LaporanPosko::firstOrFail()->personils()->first()->jumlah);
    }

    public function test_isian_kosong_dihitung_nol(): void
    {
        $a = Instansi::factory()->create();

        $this->simpan([$a->id => ''])->assertSessionHasNoErrors();

        $this->assertSame(0, LaporanPosko::firstOrFail()->personils()->first()->jumlah);
    }

    public function test_angka_negatif_pecahan_dan_instansi_tak_dikenal_ditolak(): void
    {
        $a = Instansi::factory()->create();

        $this->simpan([$a->id => -1])->assertSessionHasErrors("personil.{$a->id}");
        $this->simpan([$a->id => 1.5])->assertSessionHasErrors("personil.{$a->id}");
        $this->simpan([$a->id => 'abc'])->assertSessionHasErrors("personil.{$a->id}");
        $this->simpan([999999 => 3])->assertSessionHasErrors('personil.999999');
        $this->assertSame(0, LaporanPosko::count());
    }

    public function test_instansi_nonaktif_tidak_muncul_di_laporan_baru_dan_ditolak(): void
    {
        $lama = Instansi::factory()->nonaktif()->create();

        $this->actingAs($this->operator)->get($this->url())->assertInertia(fn (Assert $p) => $p->has('personil', 0));
        $this->simpan([$lama->id => 3])->assertSessionHasErrors("personil.{$lama->id}");
        $this->assertSame(0, LaporanPosko::count());
    }

    public function test_instansi_nonaktif_tetap_tampil_dan_bisa_diubah_di_laporan_lama(): void
    {
        $a = Instansi::factory()->create(['urutan' => 1]);
        $lama = Instansi::factory()->create(['urutan' => 2]);
        $this->simpan([$a->id => 1, $lama->id => 5])->assertSessionHasNoErrors();
        $lama->update(['is_active' => false]);

        $this->actingAs($this->operator)->get($this->url())->assertInertia(fn (Assert $p) => $p
            ->has('personil', 2)
            ->where('personil.1.nama', $lama->nama)
            ->where('personil.1.aktif', false)
            ->where('total_personil', 6));
        $this->actingAs($this->operator)->get($this->url('2026-12-23'))->assertInertia(fn (Assert $p) => $p->has('personil', 1));

        $this->simpan([$a->id => 1, $lama->id => 8])->assertSessionHasNoErrors();
        $this->assertSame(8, LaporanPosko::firstOrFail()->personils()->where('instansi_id', $lama->id)->value('jumlah'));
    }

    public function test_instansi_nonaktif_bernilai_nol_tidak_tampil_di_laporan_lama(): void
    {
        $a = Instansi::factory()->create(['urutan' => 1]);
        $lama = Instansi::factory()->create(['urutan' => 2]);
        $this->simpan([$a->id => 1, $lama->id => 0])->assertSessionHasNoErrors();
        $lama->update(['is_active' => false]);

        $this->actingAs($this->operator)->get($this->url())->assertInertia(fn (Assert $p) => $p->has('personil', 1));
        $this->simpan([$lama->id => 2])->assertSessionHasErrors("personil.{$lama->id}");
    }

    public function test_menyimpan_personil_memperbarui_jejak_terakhir_diubah(): void
    {
        $a = Instansi::factory()->create();
        $this->simpan([$a->id => 1])->assertSessionHasNoErrors();
        $this->assertSame('2026-12-24 10:00', LaporanPosko::firstOrFail()->diubah_pada->setTimezone('Asia/Jakarta')->format('Y-m-d H:i'));

        $this->travelTo(Carbon::parse('2026-12-24 15:30:00', 'Asia/Jakarta'));
        $admin = User::factory()->create(['username' => 'adm-pel', 'email' => null]);
        $admin->assignRole('admin-pelaporan');
        $this->actingAs($admin)->put($this->url(), $this->isian([$a->id => 7]))->assertSessionHasNoErrors();

        $laporan = LaporanPosko::firstOrFail();
        $this->assertSame('2026-12-24 15:30', $laporan->diubah_pada->setTimezone('Asia/Jakarta')->format('Y-m-d H:i'));
        $this->assertSame($admin->id, $laporan->diubah_oleh);
    }

    public function test_personil_tidak_dikirim_tidak_mengubah_isian_yang_ada(): void
    {
        $a = Instansi::factory()->create();
        $this->simpan([$a->id => 4])->assertSessionHasNoErrors();

        $this->actingAs($this->operator)->put($this->url(), $this->isian([]))->assertSessionHasNoErrors();

        $this->assertSame(4, LaporanPosko::firstOrFail()->personils()->first()->jumlah);
    }
}
