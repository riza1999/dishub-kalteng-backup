<?php

namespace Tests\Feature\Pelaporan;

use App\Models\LaporanHarian;
use App\Models\MasaOperasional;
use App\Models\PeriodePemantauan;
use App\Models\Perjalanan;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Database\Seeders\ProduksiSeeder;
use Database\Seeders\RiwayatNataru202526Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProduksiSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_bagi_bulat_selalu_berjumlah_tepat(): void
    {
        $this->assertSame([34, 33, 33], RiwayatNataru202526Seeder::bagiBulat(100, [1, 1, 1]));
        $this->assertSame(100, array_sum(RiwayatNataru202526Seeder::bagiBulat(100, [263, 110, 47, 13])));
        $this->assertSame([0, 0], RiwayatNataru202526Seeder::bagiBulat(0, [5, 5]));
    }

    public function test_bagi_perjalanan_mengikuti_armada_dan_total_agregat(): void
    {
        $trips = RiwayatNataru202526Seeder::bagiPerjalanan([
            'penumpang' => 433, 'kargo' => null, 'armada' => 21,
            'rute' => [
                ['lawan' => 'P.BUN', 'via' => ['SMPT'], 'penumpang' => 263],
                ['lawan' => 'BJM', 'via' => [], 'penumpang' => 110],
                ['lawan' => 'LAMANDAU', 'via' => [], 'penumpang' => 47],
                ['lawan' => 'GADABUNG', 'via' => [], 'penumpang' => 13],
            ],
        ]);

        $this->assertCount(21, $trips);
        $this->assertSame(433, array_sum(array_column($trips, 'penumpang')));
        $this->assertSame(['P.BUN', 'BJM', 'LAMANDAU', 'GADABUNG'], array_values(array_unique(array_column($trips, 'lawan'))));
    }

    public function test_rute_lebih_banyak_dari_armada_tetap_satu_perjalanan_per_rute(): void
    {
        $trips = RiwayatNataru202526Seeder::bagiPerjalanan([
            'penumpang' => 100, 'kargo' => 90, 'armada' => 1,
            'rute' => [['lawan' => 'CGK', 'via' => [], 'penumpang' => 60], ['lawan' => 'SUB', 'via' => [], 'penumpang' => 40]],
        ]);

        $this->assertCount(2, $trips);
        $this->assertSame(100, array_sum(array_column($trips, 'penumpang')));
        $this->assertSame(90, array_sum(array_column($trips, 'kargo')));
    }

    public function test_tanpa_rute_perjalanan_tanpa_tempat_lawan_dan_hari_kosong_tanpa_perjalanan(): void
    {
        $trips = RiwayatNataru202526Seeder::bagiPerjalanan(['penumpang' => 10, 'kargo' => null, 'armada' => 3, 'rute' => []]);
        $this->assertCount(3, $trips);
        $this->assertNull($trips[0]['lawan']);
        $this->assertSame(10, array_sum(array_column($trips, 'penumpang')));

        $this->assertSame([], RiwayatNataru202526Seeder::bagiPerjalanan(['penumpang' => 0, 'kargo' => null, 'armada' => 0, 'rute' => []]));
    }

    public function test_seeder_produksi_memuat_riwayat_akun_dan_aman_diulang(): void
    {
        $this->seed(ProduksiSeeder::class);

        $this->assertSame(16, Simpul::count());
        $this->assertSame('Nataru 2025/26', PeriodePemantauan::first()->nama);
        // 11 Simpul punya data × 19 hari.
        $this->assertSame(11 * 19, LaporanHarian::count());

        // Total Bandara Tjilik Riwut sama dengan baris TOTAL workbook: 26.290 berangkat, 23.534 datang, 195/197 pesawat.
        $pky = Simpul::where('nama', 'Bandara Tjilik Riwut')->first();
        $p = Perjalanan::whereIn('laporan_harian_id', $pky->hasMany(LaporanHarian::class)->select('id'));
        $this->assertSame(26290, (int) (clone $p)->where('arah', 'berangkat')->sum('penumpang'));
        $this->assertSame(23534, (int) (clone $p)->where('arah', 'datang')->sum('penumpang'));
        $this->assertSame(195, (clone $p)->where('arah', 'berangkat')->count());
        $this->assertSame(197, (clone $p)->where('arah', 'datang')->count());

        $this->assertTrue(User::where('username', 'adminpelaporan')->first()->hasRole('admin-pelaporan'));
        $operator = User::where('username', 'operator-udara-pky')->first();
        $this->assertTrue($operator->hasRole('operator-simpul'));
        $this->assertSame($pky->id, $operator->simpul_id);
        $this->assertSame(16, User::role('operator-simpul')->count());

        $this->assertSame(21, Posko::count());
        $pky = Posko::where('nama', 'Posko Terpadu Palangka Raya')->firstOrFail();
        $this->assertSame('Kota Palangka Raya', $pky->kabupatenKota->nama);
        $this->assertNotNull($pky->latitude);
        $this->assertSame(0, Posko::whereNull('latitude')->orWhereNull('longitude')->count());
        $this->assertSame(21, User::role('operator-posko')->count());
        $this->assertSame(21, MasaOperasional::where('tanggal_mulai', '2026-12-18')->where('tanggal_selesai', '2027-01-05')->count());
        $opPosko = User::where('username', 'operator-posko-6271')->firstOrFail();
        $this->assertSame($pky->kabupaten_kota_id, $opPosko->kabupaten_kota_id);
        $this->assertTrue($opPosko->can('kelola', $pky));

        // Posko BPJN: akun sendiri yang hanya mengelola Posko-nya; operator kabupaten tidak ikut mengelolanya.
        $bpjn = Posko::where('nama', 'Posko BPJN 1.1 Kujan–Runtu')->firstOrFail();
        $opBpjn = User::where('username', 'posko-bpjn-11')->firstOrFail();
        $this->assertSame($bpjn->id, $opBpjn->posko_id);
        $this->assertTrue($opBpjn->hasRole('operator-posko'));
        $this->assertTrue($opBpjn->can('kelola', $bpjn));
        $this->assertFalse($opBpjn->can('kelola', Posko::where('nama', 'Posko BPJN 1.2 Pangkalan Lada–Asam Baru')->firstOrFail()));
        $this->assertFalse($opBpjn->can('kelola', Posko::where('nama', 'Posko Terpadu Pangkalan Bun')->firstOrFail()));
        $opKobar = User::where('username', 'operator-posko-6201')->firstOrFail();
        $this->assertFalse($opKobar->can('kelola', $bpjn));
        $this->assertTrue($opKobar->can('kelola', Posko::where('nama', 'Posko Terpadu Pangkalan Bun')->firstOrFail()));

        $hash = $operator->password;
        $perjalanan = Perjalanan::count();
        $this->seed(ProduksiSeeder::class);
        $this->assertSame($perjalanan, Perjalanan::count());
        $this->assertSame(11 * 19, LaporanHarian::count());
        $this->assertSame($hash, $operator->fresh()->password);
        $this->assertSame(16, User::role('operator-simpul')->count());
        $this->assertSame(21, Posko::count());
        $this->assertSame(21, User::role('operator-posko')->count());
        $this->assertSame(21, MasaOperasional::count());
    }
}
