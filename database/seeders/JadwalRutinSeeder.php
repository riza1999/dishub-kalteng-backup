<?php

namespace Database\Seeders;

use App\Enums\Arah;
use App\Enums\Moda;
use App\Models\JadwalRutin;
use App\Models\Simpul;
use App\Models\Tempat;
use Illuminate\Database\Seeder;

/**
 * Jadwal Rutin awal untuk Simpul yang punya data di workbook DATA NATARU 2025/26 (tab OD PESAWAT,
 * OD BUS Update, OD KAPAL LAUT; 19 Des 2025 – 6 Jan 2026):
 *   php artisan db:seed --class=JadwalRutinSeeder
 *
 * Satu baris per Rute per arah yang pernah tercatat berjalan (penumpang > 0). Hari berlaku adalah
 * hari-hari dalam seminggu (1 = Senin … 7 = Minggu) yang pernah ada angkutannya pada rentang itu.
 * Workbook tidak mencatat kendaraan maupun jam, jadi keduanya dibiarkan kosong untuk diisi operator.
 *
 * Tidak dibuat: Bandara Tjilik Riwut (workbook hanya mencatat total harian, tanpa angka per Rute),
 * Simpul yang tidak ada di workbook (bandara perintis, Terminal Sampit), dan Rute tanpa angkutan sama
 * sekali (HMS-PKY, PKY-PARAHANGAN, KUMAI-KENDAL, dan sejenisnya). Terminal Sanggu Buntok belum jadi Simpul.
 *
 * Aman dijalankan ulang: baris dengan arah, Tempat Lawan, dan Persinggahan yang sama diperbarui hari
 * berlakunya, bukan digandakan. Baris yang dibuat operator tidak dihapus.
 */
class JadwalRutinSeeder extends Seeder
{
    private const SEMUA = [1, 2, 3, 4, 5, 6, 7];

    /**
     * "moda:kode Tempat Simpul" => daftar [arah, kode Tempat Lawan, kode Persinggahan berurutan, hari].
     *
     * @var array<string, list<array{0:string,1:string,2:list<string>,3:list<int>}>>
     */
    private const DAFTAR = [
        'udara:SMQ' => [
            ['berangkat', 'CGK', [], self::SEMUA], ['datang', 'CGK', [], self::SEMUA],
            ['berangkat', 'SUB', [], [1, 3, 4, 5, 7]], ['datang', 'SUB', [], [1, 3, 4, 5, 7]],
            ['berangkat', 'SRG', [], [2, 4, 6]], ['datang', 'SRG', [], [2, 4, 6]],
        ],
        'udara:PKN' => [
            ['berangkat', 'CGK', [], self::SEMUA], ['datang', 'CGK', [], self::SEMUA],
            ['berangkat', 'SUB', [], self::SEMUA], ['datang', 'SUB', [], self::SEMUA],
            ['berangkat', 'SRG', [], self::SEMUA], ['datang', 'SRG', [], self::SEMUA],
        ],
        'udara:HMS' => [
            ['berangkat', 'BDJ', [], self::SEMUA], ['datang', 'BDJ', [], self::SEMUA],
            ['berangkat', 'BPN', [], [1, 3, 5, 7]], ['datang', 'BPN', [], [1, 3, 5, 7]],
        ],
        'laut_sungai:KUMAI' => [
            ['berangkat', 'SBY', [], self::SEMUA], ['datang', 'SBY', [], self::SEMUA],
            ['berangkat', 'SMG', [], self::SEMUA], ['datang', 'SMG', [], self::SEMUA],
        ],
        'laut_sungai:SAMPIT' => [
            ['berangkat', 'SBY', [], [1, 2, 4, 7]], ['datang', 'SBY', [], [2, 3, 6, 7]],
            ['berangkat', 'SMG', [], [1, 3, 6, 7]], ['datang', 'SMG', [], [2, 3, 5, 7]],
        ],
        'laut_sungai:BAHAUR' => [
            ['berangkat', 'PACIRAN', [], [3, 6]], ['datang', 'PACIRAN', [], [2, 4]],
        ],
        'darat:PKY' => [
            ['berangkat', 'P.BUN', ['SMPT'], self::SEMUA], ['datang', 'P.BUN', ['SMPT'], self::SEMUA],
            ['berangkat', 'PONTIANAK', [], self::SEMUA], ['datang', 'PONTIANAK', [], [1, 3, 4, 5, 7]],
            ['berangkat', 'BJM', [], self::SEMUA], ['datang', 'BJM', [], self::SEMUA],
            ['berangkat', 'LAMANDAU', [], self::SEMUA], ['datang', 'LAMANDAU', [], self::SEMUA],
            ['berangkat', 'GADABUNG', [], self::SEMUA], ['datang', 'GADABUNG', [], self::SEMUA],
            ['berangkat', 'BUNTOK', [], [2, 5, 7]],
            ['berangkat', 'MUARA TEWEH', [], [5, 7]],
            ['datang', 'PARAHANGAN', [], [3]],
        ],
        'darat:P.BUN' => [
            ['berangkat', 'PKY', ['SMPT'], self::SEMUA], ['datang', 'PKY', ['SMPT'], self::SEMUA],
            ['berangkat', 'PONTIANAK', [], self::SEMUA], ['datang', 'PONTIANAK', [], self::SEMUA],
        ],
    ];

    public function run(): void
    {
        $this->call(SimpulSeeder::class);

        foreach (self::DAFTAR as $kunci => $baris) {
            [$moda, $kode] = explode(':', $kunci);
            $simpul = Simpul::whereHas('tempat', fn ($q) => $q->where('moda', $moda)->where('kode', $kode))->first();
            if ($simpul === null) {
                continue;
            }
            $tempat = Tempat::where('moda', Moda::from($moda)->value)->pluck('id', 'kode');

            foreach ($baris as [$arah, $lawan, $singgah, $hari]) {
                $this->simpan($simpul, Arah::from($arah), $tempat[$lawan], array_map(fn ($k) => $tempat[$k], $singgah), $hari);
            }
        }
    }

    private function simpan(Simpul $simpul, Arah $arah, int $lawanId, array $singgahIds, array $hari): void
    {
        $ada = $simpul->jadwalRutins()->where('arah', $arah->value)->where('tempat_lawan_id', $lawanId)->with('persinggahans')->get()
            ->first(fn (JadwalRutin $j) => $j->persinggahans->pluck('id')->all() === $singgahIds);

        if ($ada !== null) {
            $ada->update(['hari' => $hari]);

            return;
        }

        $jadwal = $simpul->jadwalRutins()->create(['arah' => $arah, 'tempat_lawan_id' => $lawanId, 'hari' => $hari]);
        $jadwal->simpanPersinggahan($singgahIds);
    }
}
