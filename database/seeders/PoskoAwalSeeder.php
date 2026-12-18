<?php

namespace Database\Seeders;

use App\Models\KabupatenKota;
use App\Models\Posko;
use Illuminate\Database\Seeder;

/**
 * Satu Posko awal per kabupaten/kota di Kalimantan Tengah, dengan titik lokasi di pusat ibu kota
 * (perkiraan; Admin Pelaporan menggeser titiknya lewat Kelola Posko), dan satu Masa Operasional awal.
 * Aman dijalankan ulang: Posko yang sudah ada (menurut nama dan kabupaten/kota) tidak diubah.
 */
class PoskoAwalSeeder extends Seeder
{
    /** kode wilayah => [nama ibu kota, lintang, bujur] */
    public const IBU_KOTA = [
        '62.01' => ['Pangkalan Bun', -2.6833, 111.6167],
        '62.02' => ['Sampit', -2.5333, 112.9500],
        '62.03' => ['Kuala Kapuas', -3.0000, 114.3833],
        '62.04' => ['Buntok', -1.7167, 114.8333],
        '62.05' => ['Muara Teweh', -0.9500, 114.8833],
        '62.06' => ['Sukamara', -2.6300, 111.2200],
        '62.07' => ['Nanga Bulik', -2.1667, 111.2167],
        '62.08' => ['Kuala Pembuang', -3.3833, 112.5333],
        '62.09' => ['Kasongan', -1.8833, 113.4167],
        '62.10' => ['Pulang Pisau', -2.7167, 114.2500],
        '62.11' => ['Kuala Kurun', -1.1000, 113.8667],
        '62.12' => ['Tamiang Layang', -1.8167, 115.1500],
        '62.13' => ['Puruk Cahu', -0.6167, 114.5667],
        '62.71' => ['Palangka Raya', -2.2161, 113.9135],
    ];

    /** Masa Operasional awal: Nataru 2026/27. */
    public const MASA_MULAI = '2026-12-18';

    public const MASA_SELESAI = '2027-01-05';

    public function run(): void
    {
        foreach (self::IBU_KOTA as $kode => [$ibuKota, $lintang, $bujur]) {
            $kabupatenKota = KabupatenKota::where('kode', $kode)->first();
            if (! $kabupatenKota) {
                $this->command?->warn("Kabupaten/kota $kode tidak ada; Posko $ibuKota dilewati.");

                continue;
            }

            $posko = Posko::firstOrCreate(
                ['nama' => "Posko Terpadu $ibuKota", 'kabupaten_kota_id' => $kabupatenKota->id],
                ['keterangan_lokasi' => "Pusat kota $ibuKota", 'latitude' => $lintang, 'longitude' => $bujur, 'is_active' => true],
            );

            // Hanya bila Posko belum punya Masa Operasional, supaya perubahan Admin tidak tertimpa saat seeder diulang.
            if (! $posko->masaOperasionals()->exists()) {
                $posko->masaOperasionals()->create(['tanggal_mulai' => self::MASA_MULAI, 'tanggal_selesai' => self::MASA_SELESAI]);
            }
        }
    }
}
