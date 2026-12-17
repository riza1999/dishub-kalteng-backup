<?php

namespace Database\Seeders;

use App\Enums\Arah;
use App\Enums\Moda;
use App\Enums\StatusOperasional;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\PeriodePemantauan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * Data dummy untuk mencoba Pelaporan Transportasi (hanya untuk lokal/staging):
 *   php artisan db:seed --class=DataDummyPelaporanSeeder
 *
 * Aman dijalankan ulang: Laporan Harian dan Perjalanan dummy pada tanggal yang sama
 * ditimpa, akun dan Periode Pemantauan tidak diduplikasi. Tidak ada Dokumentasi (foto).
 * Volume dan Rute mengikuti workbook DATA NATARU 2025/26 untuk Simpul di Kalimantan Tengah (lihat PROFIL).
 */
class DataDummyPelaporanSeeder extends Seeder
{
    private const HARI = 14;

    /**
     * Profil lalu lintas tiap Simpul, mengikuti workbook DATA NATARU 2025/26 (tab OD): hanya Simpul
     * di Kalimantan Tengah. Kunci "moda:kode Tempat Simpul". Per arah: rata-rata Perjalanan per hari,
     * rata-rata penumpang per Perjalanan, dan daftar Rute [kode Tempat Lawan, kode Persinggahan, bobot
     * (porsi penumpang di workbook), kendaraan]. Simpul tanpa data di workbook (bandara perintis,
     * Terminal Sampit) memakai angka perkiraan kecil.
     *
     * @var array<string, array<string, array{perHari: float, perTrip: int, rute: list<array{0:string,1:list<string>,2:int,3:string}>}>>
     */
    private const PROFIL = [
        'udara:PKY' => [
            'berangkat' => ['perHari' => 9, 'perTrip' => 155, 'rute' => [
                ['CGK', [], 40, 'Batik Air ID 6571'], ['SUB', [], 20, 'Lion Air JT 691'], ['BPN', [], 10, 'Citilink QG 733'], ['SRG', [], 8, 'Super Air Jet IU 761'],
                ['YIA', [], 6, 'Batik Air ID 6585'], ['DPS', [], 4, 'Lion Air JT 697'], ['UPG', [], 3, 'Wings Air IW 1895'], ['LOP', [], 2, 'Citilink QG 745'],
                ['HMS', [], 3, 'Wings Air IW 1881'], ['PCU', [], 2, 'Susi Air 5Y 421'], ['KLP', [], 2, 'Susi Air 5Y 425'],
            ]],
            'datang' => ['perHari' => 9, 'perTrip' => 140, 'rute' => [
                ['CGK', [], 40, 'Batik Air ID 6572'], ['SUB', [], 20, 'Lion Air JT 692'], ['BPN', [], 10, 'Citilink QG 734'], ['SRG', [], 8, 'Super Air Jet IU 762'],
                ['YIA', [], 6, 'Batik Air ID 6586'], ['DPS', [], 4, 'Lion Air JT 698'], ['UPG', [], 3, 'Wings Air IW 1896'], ['LOP', [], 2, 'Citilink QG 746'],
                ['HMS', [], 3, 'Wings Air IW 1882'], ['PCU', [], 2, 'Susi Air 5Y 422'], ['KLP', [], 2, 'Susi Air 5Y 426'],
            ]],
        ],
        'udara:SMQ' => [
            'berangkat' => ['perHari' => 4, 'perTrip' => 115, 'rute' => [['CGK', [], 41, 'Batik Air ID 6521'], ['SUB', [], 39, 'Lion Air JT 685'], ['SRG', [], 20, 'Wings Air IW 1871']]],
            'datang' => ['perHari' => 4, 'perTrip' => 108, 'rute' => [['CGK', [], 41, 'Batik Air ID 6522'], ['SUB', [], 39, 'Lion Air JT 686'], ['SRG', [], 20, 'Wings Air IW 1872']]],
        ],
        'udara:PKN' => [
            'berangkat' => ['perHari' => 12.5, 'perTrip' => 125, 'rute' => [['CGK', [], 42, 'Batik Air ID 6531'], ['SUB', [], 25, 'Lion Air JT 687'], ['SRG', [], 33, 'Citilink QG 725']]],
            'datang' => ['perHari' => 12.5, 'perTrip' => 118, 'rute' => [['CGK', [], 41, 'Batik Air ID 6532'], ['SUB', [], 24, 'Lion Air JT 688'], ['SRG', [], 35, 'Citilink QG 726']]],
        ],
        'udara:HMS' => [
            'berangkat' => ['perHari' => 3.3, 'perTrip' => 30, 'rute' => [['BDJ', [], 96, 'Wings Air IW 1881'], ['BPN', [], 4, 'Wings Air IW 1883']]],
            'datang' => ['perHari' => 3.3, 'perTrip' => 28, 'rute' => [['BDJ', [], 95, 'Wings Air IW 1882'], ['BPN', [], 5, 'Wings Air IW 1884']]],
        ],
        'udara:TBS' => [
            'berangkat' => ['perHari' => 0.4, 'perTrip' => 9, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 431']]],
            'datang' => ['perHari' => 0.4, 'perTrip' => 9, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 432']]],
        ],
        'udara:KKR' => [
            'berangkat' => ['perHari' => 0.4, 'perTrip' => 8, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 433']]],
            'datang' => ['perHari' => 0.4, 'perTrip' => 8, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 434']]],
        ],
        'udara:KLP' => [
            'berangkat' => ['perHari' => 0.5, 'perTrip' => 10, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 425']]],
            'datang' => ['perHari' => 0.5, 'perTrip' => 10, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 426']]],
        ],
        'udara:SGU' => [
            'berangkat' => ['perHari' => 0.3, 'perTrip' => 7, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 435']]],
            'datang' => ['perHari' => 0.3, 'perTrip' => 7, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 436']]],
        ],
        'udara:PCU' => [
            'berangkat' => ['perHari' => 0.5, 'perTrip' => 9, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 421']]],
            'datang' => ['perHari' => 0.5, 'perTrip' => 9, 'rute' => [['PKY', [], 100, 'Susi Air 5Y 422']]],
        ],
        'laut_sungai:KUMAI' => [
            'berangkat' => ['perHari' => 1.4, 'perTrip' => 580, 'rute' => [['SMG', [], 57, 'KM Kelud'], ['SBY', [], 43, 'KM Dharma Kencana']]],
            'datang' => ['perHari' => 1.3, 'perTrip' => 610, 'rute' => [['SMG', [], 56, 'KM Kelud'], ['SBY', [], 44, 'KM Dharma Kencana']]],
        ],
        'laut_sungai:SAMPIT' => [
            'berangkat' => ['perHari' => 1.2, 'perTrip' => 260, 'rute' => [['SMG', [], 70, 'KM Bukit Raya'], ['SBY', [], 30, 'KM Lawit']]],
            'datang' => ['perHari' => 1.3, 'perTrip' => 215, 'rute' => [['SBY', [], 55, 'KM Lawit'], ['SMG', [], 45, 'KM Bukit Raya']]],
        ],
        'laut_sungai:BAHAUR' => [
            'berangkat' => ['perHari' => 0.1, 'perTrip' => 60, 'rute' => [['PACIRAN', [], 100, 'KM Sinar Bahaur']]],
            'datang' => ['perHari' => 0.05, 'perTrip' => 63, 'rute' => [['PACIRAN', [], 100, 'KM Sinar Bahaur']]],
        ],
        'darat:PKY' => [
            'berangkat' => ['perHari' => 22, 'perTrip' => 25, 'rute' => [
                ['P.BUN', ['SMPT'], 61, 'PO Tunas Mulya'], ['BJM', [], 25, 'PO Kapuas Jaya'], ['LAMANDAU', [], 9, 'PO Borneo Trans'],
                ['PONTIANAK', [], 3, 'PO Borneo Trans'], ['GADABUNG', [], 2, 'PO Barito Lestari'], ['BUNTOK', [], 1, 'PO Barito Lestari'], ['MUARA TEWEH', ['BUNTOK'], 1, 'PO Barito Lestari'],
            ]],
            'datang' => ['perHari' => 21, 'perTrip' => 25, 'rute' => [
                ['P.BUN', ['SMPT'], 58, 'PO Tunas Mulya'], ['BJM', [], 29, 'PO Kapuas Jaya'], ['LAMANDAU', [], 10, 'PO Borneo Trans'],
                ['PONTIANAK', [], 2, 'PO Borneo Trans'], ['GADABUNG', [], 1, 'PO Barito Lestari'],
            ]],
        ],
        'darat:P.BUN' => [
            'berangkat' => ['perHari' => 12, 'perTrip' => 28, 'rute' => [['PKY', ['SMPT'], 94, 'PO Tunas Mulya'], ['PONTIANAK', [], 6, 'PO Borneo Trans']]],
            'datang' => ['perHari' => 12, 'perTrip' => 26, 'rute' => [['PKY', ['SMPT'], 95, 'PO Tunas Mulya'], ['PONTIANAK', [], 5, 'PO Borneo Trans']]],
        ],
        'darat:SMPT' => [
            'berangkat' => ['perHari' => 6, 'perTrip' => 22, 'rute' => [['PKY', [], 55, 'PO Tunas Mulya'], ['P.BUN', [], 35, 'PO Tunas Mulya'], ['BJM', [], 10, 'PO Kapuas Jaya']]],
            'datang' => ['perHari' => 6, 'perTrip' => 20, 'rute' => [['PKY', [], 55, 'PO Tunas Mulya'], ['P.BUN', [], 35, 'PO Tunas Mulya'], ['BJM', [], 10, 'PO Kapuas Jaya']]],
        ],
    ];

    public function run(): void
    {
        $this->call([RoleSeeder::class, SimpulSeeder::class]);

        mt_srand(2026); // hasil sama setiap dijalankan

        $admin = User::firstOrCreate(
            ['username' => 'adminpelaporan'],
            ['name' => 'Admin Pelaporan', 'password' => Hash::make('123456')],
        );
        $admin->assignRole('admin-pelaporan');

        $hariIni = now('Asia/Jakarta')->startOfDay();

        // Rantai Periode Pembanding: Dummy → Nataru 2025/26 → Nataru 2024/25.
        $nataru2425 = PeriodePemantauan::firstOrCreate(
            ['nama' => 'Nataru 2024/25'],
            ['tanggal_mulai' => '2024-12-18', 'tanggal_selesai' => '2025-01-03', 'hari_h' => '2024-12-25'],
        );
        $nataru2526 = PeriodePemantauan::firstOrCreate(
            ['nama' => 'Nataru 2025/26'],
            ['tanggal_mulai' => '2025-12-18', 'tanggal_selesai' => '2026-01-03', 'hari_h' => '2025-12-25'],
        );
        $nataru2526->update(['periode_pembanding_id' => $nataru2425->id]);

        $dummy = PeriodePemantauan::firstOrCreate(
            ['nama' => 'Periode Dummy'],
            [
                'tanggal_mulai' => $hariIni->copy()->subDays(7)->toDateString(),
                'tanggal_selesai' => $hariIni->copy()->addDays(7)->toDateString(),
                'hari_h' => $hariIni->toDateString(),
            ],
        );
        $dummy->update(['periode_pembanding_id' => $nataru2526->id]);

        foreach (Simpul::with('tempat')->orderBy('id')->get() as $i => $simpul) {
            $operator = User::firstOrCreate(
                ['username' => 'operator'.($simpul->id)],
                ['name' => 'Operator '.$simpul->nama, 'password' => Hash::make('123456'), 'simpul_id' => $simpul->id],
            );
            $operator->assignRole('operator-simpul');

            for ($h = self::HARI; $h >= 0; $h--) {
                // Simpul ke-4 dan ke-9 sengaja tidak melapor beberapa hari → Belum Lapor.
                if (in_array($i, [3, 8], true) && $h % 4 === 1) {
                    continue;
                }
                $this->isiLaporan($simpul, $operator, $hariIni->copy()->subDays($h)->toDateString(), $h);
            }

            // Riwayat Periode Pembanding supaya perbandingan antartahun ada isinya.
            foreach ([$nataru2425, $nataru2526] as $periode) {
                for ($t = $periode->tanggal_mulai->copy(); $t->lte($periode->tanggal_selesai); $t = $t->addDay()) {
                    $this->isiLaporan($simpul, $operator, $t->format('Y-m-d'), 1);
                }
            }

            if ($i % 5 === 0) {
                $this->buatKejadian($simpul, $operator, $hariIni->copy()->subDays(mt_rand(0, 6))->toDateString(), $i);
            }
        }
    }

    private function isiLaporan(Simpul $simpul, User $operator, string $tanggal, int $mundur): void
    {
        $laporan = LaporanHarian::firstOrCreate(['simpul_id' => $simpul->id, 'tanggal' => $tanggal]);
        $laporan->perjalanans()->delete();

        $moda = $simpul->moda instanceof Moda ? $simpul->moda->value : $simpul->moda;
        $profil = self::PROFIL[$moda.':'.$simpul->tempat?->kode] ?? [];
        $tempat = Tempat::where('moda', $moda)->pluck('id', 'kode');

        foreach ([Arah::Berangkat, Arah::Datang] as $arah) {
            $p = $profil[$arah->value] ?? null;
            if (! $p) {
                continue;
            }
            // Rata-rata Perjalanan per hari dibulatkan acak (0,4 → kadang 1, kadang 0).
            $jumlah = (int) floor($p['perHari']) + (mt_rand(0, 999) / 1000 < $p['perHari'] - floor($p['perHari']) ? 1 : 0);

            for ($n = 0; $n < $jumlah; $n++) {
                [$lawan, $singgah, , $kendaraan] = $this->pilihRute($p['rute']);
                $status = $this->acakStatus();
                $tampilDetail = $moda !== 'darat' || mt_rand(0, 1);
                $laporan->perjalanans()->create([
                    'arah' => $arah,
                    'tempat_lawan_id' => $tempat[$lawan],
                    'kendaraan' => $tampilDetail ? $kendaraan : null,
                    'waktu' => $tampilDetail ? sprintf('%02d:%02d', mt_rand(5, 21), [0, 15, 30, 45][mt_rand(0, 3)]) : null,
                    'status' => $status,
                    'penumpang' => $status === StatusOperasional::Cancel ? 0 : max(1, (int) round($p['perTrip'] * mt_rand(70, 130) / 100)),
                    'kargo_kg' => $moda === 'darat' || $status === StatusOperasional::Cancel || mt_rand(0, 2) === 0 ? null : mt_rand(50, 3000),
                    'menit_delay' => $status === StatusOperasional::Delay ? mt_rand(15, 120) : null,
                    'tujuan_divert_id' => $status === StatusOperasional::Divert ? $this->tujuanDivert($tempat, $simpul) : null,
                ])->simpanPersinggahan(array_map(fn ($k) => $tempat[$k], $singgah));
            }
        }

        $laporan->forceFill([
            'catatan' => $mundur % 5 === 0 ? 'Jarak pandang terbatas akibat asap tipis pada pagi hari.' : null,
        ])->save();
        $laporan->tandaiDiubah($operator);
    }

    /** Pilih satu Rute menurut bobot (porsi penumpang di workbook). */
    private function pilihRute(array $rute): array
    {
        $titik = mt_rand(1, array_sum(array_column($rute, 2)));
        foreach ($rute as $r) {
            $titik -= $r[2];
            if ($titik <= 0) {
                return $r;
            }
        }

        return $rute[array_key_last($rute)];
    }

    /** Tujuan Divert acak dari Tempat semoda; kadang Tempat Simpul sendiri (RTB). */
    private function tujuanDivert(Collection $tempat, Simpul $simpul): int
    {
        if ($simpul->tempat_id && mt_rand(0, 2) === 0) {
            return $simpul->tempat_id;
        }

        return $tempat->values()->random();
    }

    private function acakStatus(): StatusOperasional
    {
        $r = mt_rand(1, 100);

        return match (true) {
            $r <= 80 => StatusOperasional::Normal,
            $r <= 90 => StatusOperasional::Delay,
            $r <= 96 => StatusOperasional::Cancel,
            default => StatusOperasional::Divert,
        };
    }

    private function buatKejadian(Simpul $simpul, User $operator, string $tanggal, int $i): void
    {
        $kejadian = KejadianMenonjol::firstOrCreate(
            ['simpul_id' => $simpul->id, 'tanggal' => $tanggal, 'judul' => 'Penerbangan/pelayaran tertunda karena cuaca'],
            [
                'waktu' => '09:30',
                'uraian' => 'Beberapa Perjalanan tertunda akibat kabut asap dan cuaca buruk. Petugas memantau kondisi dan menginformasikan penumpang.',
                'diubah_oleh' => $operator->id,
            ],
        );

        // Satu kejadian disembunyikan dari publik sebagai contoh.
        if ($i === 5) {
            $kejadian->forceFill(['is_hidden' => true])->save();
        }
    }
}
