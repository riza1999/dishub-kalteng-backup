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
 */
class DataDummyPelaporanSeeder extends Seeder
{
    private const HARI = 14;

    /** @var array<string, list<array{0:string,1:list<string>,2:string}>> kode Tempat Lawan, kode Persinggahan, kendaraan */
    private const RUTE = [
        'udara' => [['CGK', [], 'Batik Air ID 6571'], ['SUB', [], 'Lion Air JT 691'], ['BDJ', [], 'Wings Air IW 1881'], ['BPN', [], 'Citilink QG 733'],
        ['SRG', [], 'Super Air Jet IU 761'], ['YIA', [], 'Batik Air ID 6585'], ['DPS', [], 'Lion Air JT 697'], ['UPG', [], 'Wings Air IW 1895'],
        ['LOP', [], 'Citilink QG 745'], ['SMQ', [], 'Wings Air IW 1893'], ['PKN', [], 'Susi Air 5Y 421'], ['CGK', [], 'Garuda GA 592']],
        'laut_sungai' => [['SMG', [], 'KM Bukit Raya'], ['SBY', [], 'KM Kelud'], ['KENDAL', [], 'KM Sinar Kapuas'],
        ['PACIRAN', [], 'KM Dharma Kencana'], ['KUMAI', [], 'KM Kumai Express'], ['SAMPIT', [], 'KM Sampit Raya'], ['BAHAUR', [], 'KM Bahaur Jaya']],
        'darat' => [['BJM', ['GADABUNG', 'PARAHANGAN'], 'PO Kapuas Jaya'], ['SMPT', ['PARAHANGAN'], 'PO Borneo Trans'], ['P.BUN', [], 'PO Tunas Mulya'], ['PKY', [], 'PO Tunas Mulya'],
        ['PONTIANAK', ['SMPT'], 'PO Borneo Trans'], ['BUNTOK', [], 'PO Barito Lestari'], ['MUARA TEWEH', ['BUNTOK'], 'PO Barito Lestari'], ['LAMANDAU', [], 'PO Kapuas Jaya']],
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

        PeriodePemantauan::firstOrCreate(
            ['nama' => 'Periode Dummy'],
            [
                'tanggal_mulai' => $hariIni->copy()->subDays(7)->toDateString(),
                'tanggal_selesai' => $hariIni->copy()->addDays(7)->toDateString(),
                'hari_h' => $hariIni->toDateString(),
            ],
        );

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
        // Tempat Lawan tidak boleh sama dengan Tempat Simpul itu sendiri.
        $rute = array_values(array_filter(self::RUTE[$moda], fn ($r) => $r[0] !== $simpul->tempat?->kode));
        $tempat = Tempat::where('moda', $moda)->pluck('id', 'kode');
        $jumlah = match ($moda) {
            'udara' => mt_rand(2, 6),
            'laut_sungai' => mt_rand(1, 3),
            default => mt_rand(4, 10),
        };

        for ($n = 0; $n < $jumlah; $n++) {
            [$lawan, $singgah, $kendaraan] = $rute[array_rand($rute)];
            $status = $this->acakStatus();
            $data = [
                'arah' => $n % 2 === 0 ? Arah::Berangkat : Arah::Datang,
                'tempat_lawan_id' => $tempat[$lawan],
                'kendaraan' => $moda === 'darat' && mt_rand(0, 1) ? null : $kendaraan,
                'waktu' => $moda === 'darat' && mt_rand(0, 1) ? null : sprintf('%02d:%02d', mt_rand(5, 21), [0, 15, 30, 45][mt_rand(0, 3)]),
                'status' => $status,
                'penumpang' => $status === StatusOperasional::Cancel ? 0 : match ($moda) {
                    'udara' => mt_rand(40, 180),
                    'laut_sungai' => mt_rand(80, 600),
                    default => mt_rand(8, 40),
                },
                'kargo_kg' => $status === StatusOperasional::Cancel || mt_rand(0, 2) === 0 ? null : mt_rand(50, 3000),
                'menit_delay' => $status === StatusOperasional::Delay ? mt_rand(15, 120) : null,
                'tujuan_divert_id' => $status === StatusOperasional::Divert ? $this->tujuanDivert($tempat, $simpul) : null,
            ];
            $laporan->perjalanans()->create($data)->simpanPersinggahan(array_map(fn ($k) => $tempat[$k], $singgah));
        }

        $laporan->forceFill([
            'catatan' => $mundur % 5 === 0 ? 'Jarak pandang terbatas akibat asap tipis pada pagi hari.' : null,
        ])->save();
        $laporan->tandaiDiubah($operator);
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
