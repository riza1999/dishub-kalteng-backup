<?php

namespace Tests\Feature\Pelaporan;

use App\Models\Dokumentasi;
use App\Models\KabupatenKota;
use App\Models\KejadianMenonjol;
use App\Models\LaporanPosko;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class KejadianDokumentasiPoskoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(RoleSeeder::class);
        $this->travelTo(Carbon::parse('2026-12-24 10:00:00', 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.uniqid(), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operator(string $kab = 'Kota Palangka Raya'): User
    {
        return $this->akun('operator-posko', ['kabupaten_kota_id' => KabupatenKota::where('nama', $kab)->firstOrFail()->id]);
    }

    private function posko(string $kab = 'Kota Palangka Raya'): Posko
    {
        $posko = Posko::factory()->create(['kabupaten_kota_id' => KabupatenKota::where('nama', $kab)->firstOrFail()->id]);
        $posko->masaOperasionals()->create(['tanggal_mulai' => '2026-12-20', 'tanggal_selesai' => '2027-01-05']);

        return $posko;
    }

    private function data(array $o = []): array
    {
        return array_merge(['judul' => 'Kecelakaan Km 22', 'uraian' => 'Truk terguling, lalu lintas dialihkan.', 'waktu' => '14:10'], $o);
    }

    private function kejadian(Posko $posko, array $o = []): KejadianMenonjol
    {
        return KejadianMenonjol::forceCreate(array_merge([
            'posko_id' => $posko->id, 'tanggal' => '2026-12-24', 'waktu' => '14:10',
            'judul' => 'Kecelakaan Km 22', 'uraian' => 'Truk terguling.',
        ], $o));
    }

    private function urlKejadian(Posko $posko, string $tanggal = '2026-12-24'): string
    {
        return "/pelaporan/laporan-posko/{$posko->id}/{$tanggal}/kejadian";
    }

    private function urlFoto(Posko $posko, string $tanggal = '2026-12-24'): string
    {
        return "/pelaporan/laporan-posko/{$posko->id}/{$tanggal}/dokumentasi";
    }

    private function jpg(string $nama = 'foto.jpg'): UploadedFile
    {
        return UploadedFile::fake()->image($nama, 800, 600);
    }

    private function foto($induk, ?User $pengunggah = null): Dokumentasi
    {
        $path = 'pelaporan/dokumentasi/'.uniqid().'.jpg';
        Storage::disk('public')->put($path, 'x');

        return $induk->dokumentasis()->create(['path' => $path, 'diunggah_oleh' => $pengunggah?->id]);
    }

    // --- Kejadian Menonjol Posko ---------------------------------------------------------

    public function test_operator_posko_menambah_kejadian_dan_satu_tanggal_boleh_banyak(): void
    {
        $posko = $this->posko();
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlKejadian($posko), $this->data())
            ->assertRedirect("/pelaporan/laporan-posko/{$posko->id}/2026-12-24")->assertSessionHasNoErrors();
        $this->actingAs($op)->post($this->urlKejadian($posko), $this->data(['judul' => 'Pohon tumbang']))->assertSessionHasNoErrors();

        $this->assertSame(2, KejadianMenonjol::where('posko_id', $posko->id)->where('tanggal', '2026-12-24')->count());
        $k = KejadianMenonjol::first();
        $this->assertNull($k->simpul_id);
        $this->assertSame($op->id, $k->diubah_oleh);
        $this->assertFalse($k->is_hidden);
    }

    public function test_operator_posko_mengubah_dan_menghapus_kejadian_beserta_fotonya(): void
    {
        $posko = $this->posko();
        $op = $this->operator();
        $k = $this->kejadian($posko);
        $foto = $this->foto($k, $op);

        $this->actingAs($op)->put('/pelaporan/kejadian/'.$k->id, $this->data(['judul' => 'Sudah ditangani', 'waktu' => '16:00']))->assertRedirect("/pelaporan/laporan-posko/{$posko->id}/2026-12-24");
        $this->assertSame('Sudah ditangani', $k->fresh()->judul);

        $this->actingAs($op)->delete('/pelaporan/kejadian/'.$k->id)->assertRedirect("/pelaporan/laporan-posko/{$posko->id}/2026-12-24");
        $this->assertDatabaseMissing('kejadian_menonjols', ['id' => $k->id]);
        $this->assertDatabaseMissing('dokumentasis', ['id' => $foto->id]);
        Storage::disk('public')->assertMissing($foto->path);
    }

    public function test_judul_dan_uraian_wajib(): void
    {
        $this->actingAs($this->operator())->post($this->urlKejadian($this->posko()), ['judul' => '', 'uraian' => ''])
            ->assertSessionHasErrors(['judul', 'uraian']);
        $this->assertSame(0, KejadianMenonjol::count());
    }

    public function test_tanggal_setelah_hari_ini_dan_di_luar_masa_operasional_ditolak(): void
    {
        $posko = $this->posko();
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlKejadian($posko, '2026-12-25'), $this->data())->assertNotFound();
        $this->actingAs($op)->post($this->urlKejadian($posko, '2026-12-19'), $this->data())->assertSessionHasErrors('tanggal');
        $this->assertSame(0, KejadianMenonjol::count());

        $this->actingAs($op)->post($this->urlKejadian($posko, '2026-12-20'), $this->data())->assertSessionHasNoErrors();
        $this->assertSame(1, KejadianMenonjol::count());
    }

    public function test_pembuatan_kejadian_tidak_membuat_laporan_posko(): void
    {
        $posko = $this->posko();
        $this->actingAs($this->operator())->post($this->urlKejadian($posko), $this->data())->assertRedirect();
        $this->assertSame(0, LaporanPosko::count());
    }

    public function test_admin_dan_superadmin_boleh_mengelola_kejadian_posko_mana_pun(): void
    {
        $posko = $this->posko();
        foreach (['admin-pelaporan', 'superadmin'] as $peran) {
            $this->actingAs($this->akun($peran))->post($this->urlKejadian($posko), $this->data(['judul' => $peran]))->assertSessionHasNoErrors();
        }
        $this->assertSame(2, KejadianMenonjol::where('posko_id', $posko->id)->count());
    }

    public function test_batas_akses_kejadian_posko(): void
    {
        $posko = $this->posko();
        $k = $this->kejadian($posko);
        $asing = $this->operator('Kabupaten Kotawaringin Barat');
        $simpul = $this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]);

        foreach ([$asing, $simpul] as $akun) {
            $this->actingAs($akun)->post($this->urlKejadian($posko), $this->data())->assertForbidden();
            $this->actingAs($akun)->put('/pelaporan/kejadian/'.$k->id, $this->data(['judul' => 'X']))->assertForbidden();
            $this->actingAs($akun)->delete('/pelaporan/kejadian/'.$k->id)->assertForbidden();
        }
        $this->assertSame(1, KejadianMenonjol::count());
        $this->assertSame('Kecelakaan Km 22', $k->fresh()->judul);
    }

    public function test_operator_posko_tidak_bisa_menyentuh_kejadian_simpul(): void
    {
        $kejadianSimpul = KejadianMenonjol::forceCreate([
            'simpul_id' => Simpul::factory()->create()->id, 'tanggal' => '2026-12-24', 'judul' => 'Kabut', 'uraian' => 'Tebal.',
        ]);
        $op = $this->operator();

        $this->actingAs($op)->put('/pelaporan/kejadian/'.$kejadianSimpul->id, $this->data())->assertForbidden();
        $this->actingAs($op)->delete('/pelaporan/kejadian/'.$kejadianSimpul->id)->assertForbidden();
        $this->actingAs($op)->post('/pelaporan/kejadian/'.$kejadianSimpul->id.'/dokumentasi', ['foto' => [$this->jpg()]])->assertForbidden();
    }

    public function test_hanya_admin_atau_superadmin_menyembunyikan_dan_menampilkan_kejadian_posko(): void
    {
        $posko = $this->posko();
        $k = $this->kejadian($posko);
        $op = $this->operator();

        $this->actingAs($op)->patch('/pelaporan/kejadian/'.$k->id.'/sembunyikan')->assertForbidden();
        $this->actingAs($op)->put('/pelaporan/kejadian/'.$k->id, $this->data(['is_hidden' => true]))->assertRedirect();
        $this->assertFalse($k->fresh()->is_hidden);

        foreach (['admin-pelaporan', 'superadmin'] as $peran) {
            $pengelola = $this->akun($peran);
            $this->actingAs($pengelola)->patch('/pelaporan/kejadian/'.$k->id.'/sembunyikan')
                ->assertRedirect("/pelaporan/laporan-posko/{$posko->id}/2026-12-24");
            $this->assertTrue($k->fresh()->is_hidden);

            $this->actingAs($op)->patch('/pelaporan/kejadian/'.$k->id.'/tampilkan')->assertForbidden();
            $this->actingAs($pengelola)->patch('/pelaporan/kejadian/'.$k->id.'/tampilkan')->assertRedirect();
            $this->assertFalse($k->fresh()->is_hidden);
        }
    }

    public function test_kejadian_punya_tepat_satu_pemilik(): void
    {
        $posko = $this->posko();
        $simpul = Simpul::factory()->create();
        $dasar = ['tanggal' => '2026-12-24', 'judul' => 'X', 'uraian' => 'Y'];

        foreach ([[], ['simpul_id' => $simpul->id, 'posko_id' => $posko->id]] as $pemilik) {
            try {
                KejadianMenonjol::forceCreate($dasar + $pemilik);
                $this->fail('Kejadian tanpa pemilik tunggal seharusnya ditolak.');
            } catch (\LogicException) {
                $this->assertSame(0, KejadianMenonjol::count());
            }
        }

        KejadianMenonjol::forceCreate($dasar + ['posko_id' => $posko->id]);
        KejadianMenonjol::forceCreate($dasar + ['simpul_id' => $simpul->id]);
        $this->assertSame(2, KejadianMenonjol::count());
    }

    // --- Dokumentasi Posko ---------------------------------------------------------------

    public function test_operator_mengunggah_foto_ke_laporan_posko_dengan_kompresi_dan_pengubah_tercatat(): void
    {
        $posko = $this->posko();
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlFoto($posko), ['foto' => [$this->jpg('a.jpg'), $this->jpg('b.jpg')]])
            ->assertRedirect("/pelaporan/laporan-posko/{$posko->id}/2026-12-24")->assertSessionHasNoErrors();

        $laporan = LaporanPosko::where('posko_id', $posko->id)->firstOrFail();
        $this->assertSame(2, $laporan->dokumentasis()->count());
        $this->assertSame($op->id, $laporan->diubah_oleh);
        foreach ($laporan->dokumentasis as $d) {
            $this->assertSame($op->id, $d->diunggah_oleh);
            Storage::disk('public')->assertExists($d->path);
        }
        // Foto saja tidak membuat Posko dianggap sudah lapor.
        $this->assertSame(0, LaporanPosko::melapor()->count());
    }

    public function test_operator_mengunggah_foto_ke_kejadian_posko(): void
    {
        $posko = $this->posko();
        $k = $this->kejadian($posko);

        $this->actingAs($this->operator())->post('/pelaporan/kejadian/'.$k->id.'/dokumentasi', ['foto' => [$this->jpg()]])
            ->assertRedirect("/pelaporan/laporan-posko/{$posko->id}/2026-12-24")->assertSessionHasNoErrors();
        $this->assertSame(1, $k->dokumentasis()->count());
    }

    public function test_aturan_unggah_sama_dengan_simpul(): void
    {
        $posko = $this->posko();
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlFoto($posko), ['foto' => []])->assertSessionHasErrors('foto');
        $this->actingAs($op)->post($this->urlFoto($posko), ['foto' => [UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]])->assertSessionHasErrors('foto.0');
        $this->actingAs($op)->post($this->urlFoto($posko), ['foto' => [UploadedFile::fake()->image('besar.jpg', 100, 100)->size(3000)]])->assertSessionHasErrors('foto.0');

        $this->actingAs($op)->post($this->urlFoto($posko), ['foto' => array_map(fn ($n) => $this->jpg("f$n.jpg"), range(1, 5))])->assertSessionHasNoErrors();
        $this->actingAs($op)->post($this->urlFoto($posko), ['foto' => [$this->jpg()]])->assertSessionHasErrors('foto');
        $this->assertSame(5, Dokumentasi::count());
    }

    public function test_tanggal_foto_laporan_posko_mengikuti_aturan_tanggal(): void
    {
        $posko = $this->posko();
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlFoto($posko, '2026-12-25'), ['foto' => [$this->jpg()]])->assertNotFound();
        $this->actingAs($op)->post($this->urlFoto($posko, '2026-12-19'), ['foto' => [$this->jpg()]])->assertSessionHasErrors('tanggal');
        $this->assertSame(0, Dokumentasi::count());
        $this->assertSame(0, LaporanPosko::count());
    }

    public function test_batas_akses_unggah_laporan_posko(): void
    {
        $posko = $this->posko();
        $k = $this->kejadian($posko);
        $asing = $this->operator('Kabupaten Kotawaringin Barat');
        $simpul = $this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]);

        foreach ([$asing, $simpul] as $akun) {
            $this->actingAs($akun)->post($this->urlFoto($posko), ['foto' => [$this->jpg()]])->assertForbidden();
            $this->actingAs($akun)->post('/pelaporan/kejadian/'.$k->id.'/dokumentasi', ['foto' => [$this->jpg()]])->assertForbidden();
        }
        $this->assertSame(0, Dokumentasi::count());
    }

    public function test_hapus_foto_oleh_pengunggah_dan_admin_tapi_tidak_oleh_rekan_lain(): void
    {
        $posko = $this->posko();
        $laporan = LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-24']);
        $op = $this->operator();
        $rekan = $this->operator();
        $asing = $this->operator('Kabupaten Kotawaringin Barat');
        $foto = $this->foto($laporan, $op);

        $this->actingAs($asing)->delete('/pelaporan/dokumentasi/'.$foto->id)->assertForbidden();
        $this->actingAs($rekan)->delete('/pelaporan/dokumentasi/'.$foto->id)->assertForbidden();
        $this->assertDatabaseHas('dokumentasis', ['id' => $foto->id]);

        $this->actingAs($op)->delete('/pelaporan/dokumentasi/'.$foto->id)
            ->assertRedirect("/pelaporan/laporan-posko/{$posko->id}/2026-12-24");
        $this->assertDatabaseMissing('dokumentasis', ['id' => $foto->id]);
        Storage::disk('public')->assertMissing($foto->path);

        $lain = $this->foto($this->kejadian($posko), $op);
        $this->actingAs($this->akun('admin-pelaporan'))->delete('/pelaporan/dokumentasi/'.$lain->id)->assertRedirect();
        $this->assertDatabaseMissing('dokumentasis', ['id' => $lain->id]);
    }

    public function test_operator_simpul_tidak_bisa_menghapus_foto_posko(): void
    {
        $posko = $this->posko();
        $foto = $this->foto($this->kejadian($posko), $this->operator());
        $simpul = $this->akun('operator-simpul', ['simpul_id' => Simpul::factory()->create()->id]);

        $this->actingAs($simpul)->delete('/pelaporan/dokumentasi/'.$foto->id)->assertForbidden();
        $this->assertDatabaseHas('dokumentasis', ['id' => $foto->id]);
    }

    // --- Halaman dan dashboard -----------------------------------------------------------

    public function test_halaman_laporan_posko_memuat_kejadian_dan_dokumentasi_hari_itu(): void
    {
        $posko = $this->posko();
        $op = $this->operator();
        $k = $this->kejadian($posko);
        $this->kejadian($posko, ['judul' => 'Hari lain', 'tanggal' => '2026-12-23']);
        $this->kejadian($posko, ['judul' => 'Tersembunyi', 'is_hidden' => true]);
        $this->foto($k, $op);
        $this->foto(LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-24']), $op);

        $this->actingAs($op)->get("/pelaporan/laporan-posko/{$posko->id}/2026-12-24")
            ->assertInertia(fn (Assert $p) => $p
                ->has('kejadian', 2)
                ->has('kejadian.0.dokumentasi', 1)
                ->has('dokumentasi', 1)
                ->where('bisaSembunyikan', false)
                ->where('maksFoto', Dokumentasi::MAKS_PER_INDUK));

        $this->actingAs($this->akun('admin-pelaporan'))->get("/pelaporan/laporan-posko/{$posko->id}/2026-12-24")
            ->assertInertia(fn (Assert $p) => $p->where('bisaSembunyikan', true));
    }

    public function test_dashboard_publik_tetap_jalan_dan_belum_memuat_item_posko(): void
    {
        $posko = $this->posko();
        $k = $this->kejadian($posko);
        $this->foto($k, $this->operator());
        $this->foto(LaporanPosko::create(['posko_id' => $posko->id, 'tanggal' => '2026-12-24']), $this->operator());

        $this->get('/dashboard-transportasi?dari=2026-12-20&sampai=2026-12-24')->assertOk()
            ->assertInertia(fn (Assert $p) => $p->where('kejadian', [])->where('dokumentasi', []));
    }

    public function test_masa_operasional_tidak_bisa_dipersempit_melewati_tanggal_kejadian(): void
    {
        $posko = $this->posko();
        $this->kejadian($posko, ['tanggal' => '2026-12-22']);
        $masa = $posko->masaOperasionals()->first();

        $this->actingAs($this->operator())->put("/pelaporan/kelola-posko/{$posko->id}/masa-operasional/{$masa->id}", [
            'tanggal_mulai' => '2026-12-23', 'tanggal_selesai' => '2027-01-05',
        ])->assertSessionHasErrors();
        $this->assertSame('2026-12-20', $masa->fresh()->tanggal_mulai->format('Y-m-d'));
    }
}
