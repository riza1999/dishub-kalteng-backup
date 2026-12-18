<?php

namespace Tests\Feature\Pelaporan;

use App\Enums\Moda;
use App\Models\Dokumentasi;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DokumentasiTest extends TestCase
{
    use RefreshDatabase;

    private Simpul $simpul;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(RoleSeeder::class);
        $this->travelTo('2026-12-17 20:00:00');
        $this->simpul = Simpul::factory()->create(['nama' => 'Bandara Uji', 'moda' => Moda::Udara]);
    }

    private function akun(string $role, array $attrs = []): User
    {
        $user = User::factory()->create(array_merge(['username' => $role.'-'.uniqid(), 'email' => null], $attrs));
        $user->assignRole($role);

        return $user;
    }

    private function operator(?Simpul $simpul = null): User
    {
        return $this->akun('operator-simpul', ['simpul_id' => ($simpul ?? $this->simpul)->id]);
    }

    private function admin(): User
    {
        return $this->akun('admin-pelaporan');
    }

    private function kejadian(array $o = []): KejadianMenonjol
    {
        return KejadianMenonjol::forceCreate(array_merge([
            'simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-17', 'waktu' => '06:30',
            'judul' => 'Kabut tebal', 'uraian' => 'Jarak pandang 500 m.',
        ], $o));
    }

    private function laporan(array $o = []): LaporanHarian
    {
        return LaporanHarian::create(array_merge(['simpul_id' => $this->simpul->id, 'tanggal' => '2026-12-17'], $o));
    }

    /** Dokumentasi langsung di DB + berkas palsu, tanpa lewat unggahan. */
    private function foto($induk, ?User $pengunggah = null): Dokumentasi
    {
        $path = 'pelaporan/dokumentasi/'.uniqid().'.jpg';
        Storage::disk('public')->put($path, 'x');

        return $induk->dokumentasis()->create(['path' => $path, 'diunggah_oleh' => $pengunggah?->id]);
    }

    private function urlLaporan(string $tanggal = '2026-12-17', ?Simpul $s = null): string
    {
        return '/pelaporan/laporan/'.($s ?? $this->simpul)->id.'/'.$tanggal.'/dokumentasi';
    }

    private function urlKejadian(KejadianMenonjol $k): string
    {
        return '/pelaporan/kejadian/'.$k->id.'/dokumentasi';
    }

    private function jpg(string $nama = 'foto.jpg', int $w = 800, int $h = 600): UploadedFile
    {
        return UploadedFile::fake()->image($nama, $w, $h);
    }

    private function publik(string $query = ''): array
    {
        $props = null;
        $this->get('/dashboard-transportasi'.$query)->assertOk()
            ->assertInertia(function (Assert $page) use (&$props) {
                $props = $page->toArray()['props'];
            });

        return $props;
    }

    // --- Unggah ---------------------------------------------------------------------------

    public function test_operator_mengunggah_ke_laporan_harian_simpulnya_dan_penyunting_terakhir_diperbarui(): void
    {
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlLaporan(), ['foto' => [$this->jpg('a.jpg'), $this->jpg('b.jpg')]])
            ->assertRedirect('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17')
            ->assertSessionHasNoErrors();

        $laporan = LaporanHarian::where('simpul_id', $this->simpul->id)->firstOrFail();
        $this->assertSame(2, $laporan->dokumentasis()->count());
        $this->assertSame($op->id, $laporan->diubah_oleh);
        $this->assertNotNull($laporan->diubah_pada);
        foreach ($laporan->dokumentasis as $d) {
            $this->assertSame($op->id, $d->diunggah_oleh);
            Storage::disk('public')->assertExists($d->path);
        }
    }

    public function test_unggah_ke_laporan_harian_memperbarui_penyunting_terakhir_laporan_yang_sudah_ada(): void
    {
        $lama = $this->operator();
        $laporan = $this->laporan(['diubah_oleh' => $lama->id, 'diubah_pada' => '2026-12-17 01:00:00']);
        $admin = $this->admin();

        $this->actingAs($admin)->post($this->urlLaporan(), ['foto' => [$this->jpg()]])->assertRedirect();

        $this->assertSame($admin->id, $laporan->fresh()->diubah_oleh);
    }

    public function test_operator_mengunggah_ke_kejadian_menonjol_simpulnya(): void
    {
        $k = $this->kejadian();
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlKejadian($k), ['foto' => [$this->jpg()]])
            ->assertRedirect('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17');

        $this->assertSame(1, $k->dokumentasis()->count());
        Storage::disk('public')->assertExists($k->dokumentasis()->first()->path);
    }

    public function test_admin_pelaporan_boleh_mengunggah_ke_simpul_mana_pun(): void
    {
        $lain = Simpul::factory()->create();
        $k = $this->kejadian(['simpul_id' => $lain->id]);
        $admin = $this->admin();

        $this->actingAs($admin)->post($this->urlLaporan('2026-12-17', $lain), ['foto' => [$this->jpg()]])->assertRedirect();
        $this->actingAs($admin)->post($this->urlKejadian($k), ['foto' => [$this->jpg()]])->assertRedirect();

        $this->assertSame(2, Dokumentasi::count());
    }

    public function test_operator_simpul_lain_ditolak_mengunggah(): void
    {
        $lain = Simpul::factory()->create();
        $k = $this->kejadian(['simpul_id' => $lain->id]);
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlLaporan('2026-12-17', $lain), ['foto' => [$this->jpg()]])->assertForbidden();
        $this->actingAs($op)->post($this->urlKejadian($k), ['foto' => [$this->jpg()]])->assertForbidden();

        $this->assertSame(0, Dokumentasi::count());
    }

    public function test_tamu_tidak_bisa_mengunggah(): void
    {
        $this->post($this->urlLaporan(), ['foto' => [$this->jpg()]])->assertRedirect();
        $this->assertSame(0, Dokumentasi::count());
    }

    public function test_unggah_ke_tanggal_masa_depan_ditolak(): void
    {
        $this->actingAs($this->operator())->post($this->urlLaporan('2026-12-18'), ['foto' => [$this->jpg()]])->assertNotFound();
        $this->assertSame(0, Dokumentasi::count());
    }

    // --- Penolakan ------------------------------------------------------------------------

    public function test_foto_keenam_ditolak_baik_satu_per_satu_maupun_sekaligus(): void
    {
        $op = $this->operator();
        $laporan = $this->laporan();
        foreach (range(1, 5) as $_) {
            $this->foto($laporan, $op);
        }

        $this->actingAs($op)->post($this->urlLaporan(), ['foto' => [$this->jpg()]])->assertSessionHasErrors('foto');
        $this->assertSame(5, $laporan->dokumentasis()->count());

        $k = $this->kejadian();
        $this->foto($k, $op);
        $this->foto($k, $op);
        $this->actingAs($op)->post($this->urlKejadian($k), ['foto' => [$this->jpg(), $this->jpg(), $this->jpg(), $this->jpg()]])
            ->assertSessionHasErrors('foto');
        $this->assertSame(2, $k->dokumentasis()->count());

        $this->actingAs($op)->post($this->urlKejadian($k), ['foto' => [$this->jpg(), $this->jpg(), $this->jpg()]])
            ->assertSessionHasNoErrors();
        $this->assertSame(5, $k->dokumentasis()->count());
    }

    public function test_batas_lima_dihitung_per_induk(): void
    {
        $op = $this->operator();
        $laporan = $this->laporan();
        foreach (range(1, 5) as $_) {
            $this->foto($laporan, $op);
        }
        $k = $this->kejadian();

        $this->actingAs($op)->post($this->urlKejadian($k), ['foto' => [$this->jpg()]])->assertSessionHasNoErrors();
        $this->assertSame(1, $k->dokumentasis()->count());
    }

    public function test_berkas_lebih_dari_2_mb_ditolak(): void
    {
        $besar = UploadedFile::fake()->image('besar.jpg', 800, 600)->size(2049);

        $this->actingAs($this->operator())->post($this->urlLaporan(), ['foto' => [$besar]])
            ->assertSessionHasErrors('foto.0');
        $this->assertSame(0, Dokumentasi::count());
    }

    public function test_berkas_tepat_2_mb_diterima(): void
    {
        $pas = UploadedFile::fake()->image('pas.jpg', 800, 600)->size(2048);

        $this->actingAs($this->operator())->post($this->urlLaporan(), ['foto' => [$pas]])->assertSessionHasNoErrors();
        $this->assertSame(1, Dokumentasi::count());
    }

    public function test_berkas_bukan_gambar_ditolak(): void
    {
        $op = $this->operator();

        $this->actingAs($op)->post($this->urlLaporan(), ['foto' => [UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')]])
            ->assertSessionHasErrors('foto.0');
        // Ekstensi gambar tetapi isinya bukan gambar.
        $this->actingAs($op)->post($this->urlLaporan(), ['foto' => [UploadedFile::fake()->createWithContent('palsu.jpg', 'bukan gambar')]])
            ->assertSessionHasErrors('foto.0');
        // SVG dapat memuat skrip: bukan foto.
        $this->actingAs($op)->post($this->urlLaporan(), ['foto' => [UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>')]])
            ->assertSessionHasErrors('foto.0');

        $this->assertSame(0, Dokumentasi::count());
    }

    public function test_foto_wajib_diisi(): void
    {
        $this->actingAs($this->operator())->post($this->urlLaporan(), [])->assertSessionHasErrors('foto');
        $this->actingAs($this->operator())->post($this->urlLaporan(), ['foto' => []])->assertSessionHasErrors('foto');
    }

    // --- Kompresi -------------------------------------------------------------------------

    public function test_foto_besar_diperkecil_dimensinya_dan_ukurannya_tidak_lebih_besar_dari_aslinya(): void
    {
        $asli = $this->jpg('besar.jpg', 4000, 3000);
        $ukuranAsli = $asli->getSize();

        $this->actingAs($this->operator())->post($this->urlLaporan(), ['foto' => [$asli]])->assertSessionHasNoErrors();

        $d = Dokumentasi::firstOrFail();
        $isi = Storage::disk('public')->get($d->path);
        [$lebar, $tinggi] = getimagesizefromstring($isi);

        $this->assertLessThanOrEqual(1600, max($lebar, $tinggi));
        $this->assertEqualsWithDelta(4000 / 3000, $lebar / $tinggi, 0.01, 'Rasio aspek terjaga');
        // getSize() UploadedFile palsu dalam byte.
        $this->assertLessThanOrEqual($ukuranAsli, strlen($isi));
    }

    public function test_foto_kecil_tidak_diperbesar_dan_tidak_lebih_besar_dari_aslinya(): void
    {
        $asli = $this->jpg('kecil.jpg', 120, 80);
        $ukuranAsli = $asli->getSize();

        $this->actingAs($this->operator())->post($this->urlLaporan(), ['foto' => [$asli]])->assertSessionHasNoErrors();

        $isi = Storage::disk('public')->get(Dokumentasi::firstOrFail()->path);
        [$lebar, $tinggi] = getimagesizefromstring($isi);
        $this->assertSame([120, 80], [$lebar, $tinggi]);
        $this->assertLessThanOrEqual($ukuranAsli, strlen($isi));
    }

    public function test_png_diterima_dan_tersimpan_sebagai_gambar_valid(): void
    {
        $this->actingAs($this->operator())->post($this->urlLaporan(), ['foto' => [UploadedFile::fake()->image('a.png', 2400, 1200)]])
            ->assertSessionHasNoErrors();

        $isi = Storage::disk('public')->get(Dokumentasi::firstOrFail()->path);
        $info = getimagesizefromstring($isi);
        $this->assertNotFalse($info);
        $this->assertLessThanOrEqual(1600, max($info[0], $info[1]));
    }

    // --- Hapus ----------------------------------------------------------------------------

    public function test_pengunggah_menghapus_fotonya_dan_berkasnya_ikut_terhapus_serta_penyunting_terakhir_diperbarui(): void
    {
        $op = $this->operator();
        $laporan = $this->laporan();
        $d = $this->foto($laporan, $op);

        $this->actingAs($op)->delete('/pelaporan/dokumentasi/'.$d->id)
            ->assertRedirect('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17');

        $this->assertDatabaseMissing('dokumentasis', ['id' => $d->id]);
        Storage::disk('public')->assertMissing($d->path);
        $this->assertSame($op->id, $laporan->fresh()->diubah_oleh);
    }

    public function test_admin_pelaporan_menghapus_foto_siapa_pun(): void
    {
        $k = $this->kejadian();
        $d = $this->foto($k, $this->operator());

        $this->actingAs($this->admin())->delete('/pelaporan/dokumentasi/'.$d->id)->assertRedirect();

        $this->assertDatabaseMissing('dokumentasis', ['id' => $d->id]);
        Storage::disk('public')->assertMissing($d->path);
    }

    public function test_operator_simpul_lain_ditolak_menghapus(): void
    {
        $lain = Simpul::factory()->create();
        $d = $this->foto($this->laporan(), $this->operator());

        $this->actingAs($this->operator($lain))->delete('/pelaporan/dokumentasi/'.$d->id)->assertForbidden();

        $this->assertDatabaseHas('dokumentasis', ['id' => $d->id]);
        Storage::disk('public')->assertExists($d->path);
    }

    public function test_operator_satu_simpul_yang_bukan_pengunggah_tidak_boleh_menghapus(): void
    {
        $d = $this->foto($this->kejadian(), $this->operator());

        $this->actingAs($this->operator())->delete('/pelaporan/dokumentasi/'.$d->id)->assertForbidden();

        $this->assertDatabaseHas('dokumentasis', ['id' => $d->id]);
    }

    public function test_menghapus_kejadian_menghapus_foto_dan_berkasnya(): void
    {
        $op = $this->operator();
        $k = $this->kejadian();
        $d = $this->foto($k, $op);

        $this->actingAs($op)->delete('/pelaporan/kejadian/'.$k->id)->assertRedirect();

        $this->assertDatabaseMissing('dokumentasis', ['id' => $d->id]);
        Storage::disk('public')->assertMissing($d->path);
    }

    // --- Halaman input --------------------------------------------------------------------

    public function test_halaman_laporan_memuat_dokumentasi_dan_hak_hapus(): void
    {
        $op = $this->operator();
        $lain = $this->operator();
        $laporan = $this->laporan();
        $k = $this->kejadian();
        $milik = $this->foto($laporan, $op);
        $orangLain = $this->foto($k, $lain);

        $this->actingAs($op)->get('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('dokumentasi', 1)
                ->where('dokumentasi.0.id', $milik->id)
                ->where('dokumentasi.0.bisa_hapus', true)
                ->has('kejadian.0.dokumentasi', 1)
                ->where('kejadian.0.dokumentasi.0.id', $orangLain->id)
                ->where('kejadian.0.dokumentasi.0.bisa_hapus', false));

        $this->actingAs($this->admin())->get('/pelaporan/laporan/'.$this->simpul->id.'/2026-12-17')
            ->assertInertia(fn (Assert $page) => $page
                ->where('dokumentasi.0.bisa_hapus', true)
                ->where('kejadian.0.dokumentasi.0.bisa_hapus', true));
    }

    // --- Galeri dashboard publik ----------------------------------------------------------

    public function test_galeri_publik_memuat_foto_laporan_dan_kejadian_dalam_rentang_terbaru_dulu(): void
    {
        $a = $this->foto($this->laporan(['tanggal' => '2026-12-15']));
        $b = $this->foto($this->kejadian(['tanggal' => '2026-12-16']));
        $c = $this->foto($this->laporan(['tanggal' => '2026-12-17']));
        $this->foto($this->laporan(['tanggal' => '2026-12-01']));

        $galeri = $this->publik('?dari=2026-12-15&sampai=2026-12-17')['dokumentasi'];

        $this->assertSame([$c->id, $b->id, $a->id], array_column($galeri, 'id'));
        $this->assertSame(['id', 'url', 'tanggal', 'sumber', 'simpul', 'label', 'kabupaten_kota'], array_keys($galeri[0]));
        $this->assertSame('Bandara Uji', $galeri[0]['simpul']);
        $this->assertSame('2026-12-17', $galeri[0]['tanggal']);
        $this->assertSame(Storage::disk('public')->url($c->path), $galeri[0]['url']);
    }

    public function test_galeri_publik_mengikuti_filter_moda_dan_simpul(): void
    {
        $laut = Simpul::factory()->create(['nama' => 'Pelabuhan Uji', 'moda' => Moda::LautSungai]);
        $udara = $this->foto($this->laporan());
        $air = $this->foto(LaporanHarian::create(['simpul_id' => $laut->id, 'tanggal' => '2026-12-17']));
        $airKejadian = $this->foto($this->kejadian(['simpul_id' => $laut->id]));

        $ids = fn (string $q) => collect($this->publik($q)['dokumentasi'])->pluck('id')->sort()->values()->all();

        $this->assertSame(collect([$udara->id, $air->id, $airKejadian->id])->sort()->values()->all(), $ids(''));
        $this->assertSame(collect([$air->id, $airKejadian->id])->sort()->values()->all(), $ids('?moda=laut_sungai'));
        $this->assertSame([$udara->id], $ids('?simpul='.$this->simpul->id));
    }

    public function test_galeri_publik_mengecualikan_foto_kejadian_yang_disembunyikan(): void
    {
        $k = $this->kejadian();
        $d = $this->foto($k);
        $tampil = $this->foto($this->laporan());

        $k->forceFill(['is_hidden' => true])->save();

        $props = $this->publik();
        $this->assertSame([$tampil->id], array_column($props['dokumentasi'], 'id'));
        $this->assertStringNotContainsString($d->path, json_encode($props));

        $k->forceFill(['is_hidden' => false])->save();
        $this->assertContains($d->id, array_column($this->publik()['dokumentasi'], 'id'));
    }
}
