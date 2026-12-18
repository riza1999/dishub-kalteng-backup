<?php

namespace Database\Seeders;

use App\Models\KabupatenKota;
use App\Models\Posko;
use Illuminate\Database\Seeder;

/**
 * Posko BPJN Kalteng (Tim PPK) pada ruas Jalan Nasional. Tiap Posko dimiliki satu kabupaten/kota "induk"
 * (perkiraan; Admin Pelaporan bisa memindahkannya lewat Kelola Posko) dan punya akun Operator sendiri
 * yang dibuat AkunAwalSeeder: posko-bpjn-{kode}. Titik lokasi sementara di pusat kota induk.
 * Aman dijalankan ulang. Tim PPK 2.2 belum ada di daftar sumber, jadi belum dibuat.
 */
class PoskoBpjnSeeder extends Seeder
{
    /** kode Posko => [nama, ruas lengkap, kode wilayah induk] */
    public const DAFTAR = [
        '11' => ['Posko BPJN 1.1 Kujan–Runtu', 'Posko BPJN Kalteng Tim PPK 1.1: Kujan – Runtu – Simpang Runtu', '62.01'],
        '12' => ['Posko BPJN 1.2 Pangkalan Lada–Asam Baru', 'Posko BPJN Kalteng Tim PPK 1.2: Pangkalan Lada – Asam Baru', '62.01'],
        '13' => ['Posko BPJN 1.3 Asam Baru–Batas Kota Sampit', 'Posko BPJN Kalteng Tim PPK 1.3: Asam Baru – Simpang Bangkal – Batas Kota Sampit', '62.02'],
        '14' => ['Posko BPJN 1.4 Sampit–Kasongan–Tangkiling', 'Posko BPJN Kalteng Tim PPK 1.4: Batas Kota Sampit – Pelantaran, Pelantaran – Kasongan, dan Kasongan – Tangkiling', '62.02'],
        '21' => ['Posko BPJN 2.1 Rabambang–Takaras', 'Posko BPJN Kalteng Tim PPK 2.1: Simpang Rabambang – Tumbang Talaken – Takaras – Simpang Sei Asem', '62.03'],
        '23' => ['Posko BPJN 2.3 Kereng Bangkirai–Pulang Pisau', 'Posko BPJN Kalteng Tim PPK 2.3: Simpang Kereng Bangkirai – Bereng Bengkel – Jabiren – Pulang Pisau', '62.10'],
        '31' => ['Posko BPJN 3.1 Muara Laung–Muara Teweh', 'Posko BPJN Kalteng Tim PPK 3.1: Simpang Muara Laung, Pasar Punjung, Muara Teweh, hingga jalan dalam kota', '62.05'],
    ];

    public function run(): void
    {
        foreach (self::DAFTAR as [$nama, $keterangan, $kodeWilayah]) {
            $kabupatenKota = KabupatenKota::where('kode', $kodeWilayah)->first();
            if (! $kabupatenKota) {
                $this->command?->warn("Kabupaten/kota $kodeWilayah tidak ada; $nama dilewati.");

                continue;
            }

            [, $lintang, $bujur] = PoskoAwalSeeder::IBU_KOTA[$kodeWilayah];
            $posko = Posko::firstOrCreate(
                ['nama' => $nama, 'kabupaten_kota_id' => $kabupatenKota->id],
                ['keterangan_lokasi' => $keterangan, 'latitude' => $lintang, 'longitude' => $bujur, 'is_active' => true],
            );

            if (! $posko->masaOperasionals()->exists()) {
                $posko->masaOperasionals()->create(['tanggal_mulai' => PoskoAwalSeeder::MASA_MULAI, 'tanggal_selesai' => PoskoAwalSeeder::MASA_SELESAI]);
            }
        }
    }
}
