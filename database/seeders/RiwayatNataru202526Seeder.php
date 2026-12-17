<?php

namespace Database\Seeders;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use App\Models\LaporanHarian;
use App\Models\PeriodePemantauan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Riwayat Nataru 2025/26 (H-7 sampai H+11, 18 Des 2025 – 5 Jan 2026) dari workbook DATA NATARU 2025_26.xlsx,
 * dibaca dari database/data/nataru-2025-26.json (dibuat oleh scripts/ekstrak_nataru_2025_26.py).
 *
 *   php artisan db:seed --class=RiwayatNataru202526Seeder
 *
 * Prasyarat: Simpul dan Tempat sudah ada (SimpulSeeder) dan akun admin-pelaporan (AkunAwalSeeder).
 * Aman dijalankan ulang: Laporan Harian pada tanggal yang sama ditimpa, tidak diduplikasi.
 *
 * Aturan pemetaan workbook → data:
 *  - Total penumpang, kargo, dan jumlah Perjalanan (Armada) per hari dan arah mengikuti lembar agregat.
 *  - Pembagian Tempat Lawan mengikuti lembar OD: penumpang agregat dibagi menurut porsi tiap Rute.
 *  - Simpul tanpa data OD (Bandara Tjilik Riwut, Terminal Patih Rumbih) tetap diimpor, tanpa Tempat Lawan.
 *  - Semua Perjalanan berstatus Normal; workbook tidak mencatat Delay, Cancel, atau Divert.
 */
class RiwayatNataru202526Seeder extends Seeder
{
    public function run(): void
    {
        $berkas = database_path('data/nataru-2025-26.json');
        $data = json_decode(file_get_contents($berkas), true, flags: JSON_THROW_ON_ERROR);

        $admin = User::where('username', 'adminpelaporan')->first()
            ?? throw new RuntimeException('Akun adminpelaporan belum ada. Jalankan AkunAwalSeeder lebih dulu.');

        $p = $data['periode'];
        PeriodePemantauan::updateOrCreate(
            ['nama' => $p['nama']],
            ['tanggal_mulai' => $p['tanggal_mulai'], 'tanggal_selesai' => $p['tanggal_selesai'], 'hari_h' => $p['hari_h']],
        );

        $laporanDibuat = 0;
        $perjalananDibuat = 0;

        foreach ($data['simpuls'] as $entri) {
            $simpul = Simpul::whereHas('tempat', fn ($q) => $q->where('moda', $entri['moda'])->where('kode', $entri['kode']))->first()
                ?? throw new RuntimeException("Simpul {$entri['moda']}:{$entri['kode']} tidak ditemukan. Jalankan SimpulSeeder lebih dulu.");
            $tempat = Tempat::where('moda', $entri['moda'])->pluck('id', 'kode');

            foreach ($entri['hari'] as $tanggal => $hari) {
                $laporan = LaporanHarian::firstOrCreate(['simpul_id' => $simpul->id, 'tanggal' => $tanggal]);
                $laporan->perjalanans()->delete();

                foreach (Arah::cases() as $arah) {
                    foreach (self::bagiPerjalanan($hari[$arah->value]) as $trip) {
                        $perjalanan = $laporan->perjalanans()->create([
                            'arah' => $arah,
                            'tempat_lawan_id' => $trip['lawan'] === null ? null : ($tempat[$trip['lawan']] ?? throw new RuntimeException("Tempat {$trip['lawan']} ({$entri['moda']}) belum ada di TempatSeeder.")),
                            'penumpang' => $trip['penumpang'],
                            'kargo_kg' => $trip['kargo'],
                            'status' => StatusOperasional::Normal,
                        ]);
                        $perjalanan->simpanPersinggahan(array_map(
                            fn ($k) => $tempat[$k] ?? throw new RuntimeException("Tempat $k ({$entri['moda']}) belum ada di TempatSeeder."),
                            $trip['via'],
                        ));
                        $perjalananDibuat++;
                    }
                }

                $laporan->forceFill(['catatan' => $hari['catatan'] ?? null])->save();
                $laporan->tandaiDiubah($admin);
                $laporanDibuat++;
            }
        }

        $this->command?->info("Riwayat {$p['nama']}: $laporanDibuat Laporan Harian, $perjalananDibuat Perjalanan.");
    }

    /**
     * Pecah total satu arah (penumpang, kargo, armada, rute dari OD) menjadi Perjalanan.
     *
     * Jumlah Perjalanan = Armada di workbook; bila Rute yang berpenumpang lebih banyak dari Armada,
     * tiap Rute tetap mendapat satu Perjalanan. Total penumpang dan kargo selalu sama dengan lembar agregat.
     *
     * @param  array{penumpang: int, kargo: ?int, armada: int, rute: list<array{lawan: string, via: list<string>, penumpang: int}>}  $arah
     * @return list<array{lawan: ?string, via: list<string>, penumpang: int, kargo: ?int}>
     */
    public static function bagiPerjalanan(array $arah): array
    {
        $rute = $arah['rute'];
        $total = $arah['penumpang'];

        if ($rute === []) {
            $jumlah = max($arah['armada'], $total > 0 ? 1 : 0);
            $rute = $jumlah === 0 ? [] : array_fill(0, $jumlah, ['lawan' => null, 'via' => [], 'penumpang' => 1]);
            $armadaPerRute = array_fill(0, $jumlah, 1);
        } else {
            $armada = max($arah['armada'], count($rute));
            // Satu Perjalanan per Rute, sisa Armada dibagi menurut porsi penumpang.
            $tambahan = self::bagiBulat($armada - count($rute), array_column($rute, 'penumpang'));
            $armadaPerRute = array_map(fn ($t) => 1 + $t, $tambahan);
        }
        if ($rute === []) {
            return [];
        }

        $bobotRute = array_column($rute, 'penumpang');
        $penumpangRute = self::bagiBulat($total > 0 ? $total : array_sum($bobotRute), $bobotRute);

        $trips = [];
        foreach ($rute as $i => $r) {
            $perTrip = self::bagiBulat($penumpangRute[$i], array_fill(0, $armadaPerRute[$i], 1));
            foreach ($perTrip as $penumpang) {
                $trips[] = ['lawan' => $r['lawan'], 'via' => $r['via'], 'penumpang' => $penumpang, 'kargo' => null];
            }
        }

        if ($arah['kargo'] !== null) {
            $kargo = self::bagiBulat($arah['kargo'], array_map(fn ($t) => max($t['penumpang'], 1), $trips));
            foreach ($trips as $i => $t) {
                $trips[$i]['kargo'] = $kargo[$i];
            }
        }

        return $trips;
    }

    /**
     * Bagi bilangan bulat $total menurut $bobot, hasil bulat berjumlah tepat $total (metode sisa terbesar).
     *
     * @param  list<int|float>  $bobot
     * @return list<int>
     */
    public static function bagiBulat(int $total, array $bobot): array
    {
        $jumlahBobot = array_sum($bobot);
        if ($bobot === [] || $total <= 0) {
            return array_fill(0, count($bobot), 0);
        }
        if ($jumlahBobot <= 0) {
            $bobot = array_fill(0, count($bobot), 1);
            $jumlahBobot = count($bobot);
        }

        $hasil = [];
        $sisa = [];
        foreach ($bobot as $i => $b) {
            $eksak = $total * $b / $jumlahBobot;
            $hasil[$i] = (int) floor($eksak);
            $sisa[$i] = $eksak - $hasil[$i];
        }
        $kurang = $total - array_sum($hasil);
        arsort($sisa); // urutan stabil: sisa terbesar dulu
        foreach (array_slice(array_keys($sisa), 0, $kurang) as $i) {
            $hasil[$i]++;
        }
        ksort($hasil);

        return array_values($hasil);
    }
}
