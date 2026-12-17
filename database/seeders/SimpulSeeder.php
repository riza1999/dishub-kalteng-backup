<?php

namespace Database\Seeders;

use App\Enums\Moda;
use App\Models\KabupatenKota;
use App\Models\Simpul;
use App\Models\Tempat;
use Illuminate\Database\Seeder;

class SimpulSeeder extends Seeder
{
    /** 15 Simpul awal beserta kode Tempat-nya (kode kabupaten/kota dari daftar baku wilayah) dari workbook Laporan Harian Tanggap Darurat Karhutla 2026. */
    public function run(): void
    {
        $this->call(TempatSeeder::class);

        $daftar = [
            [Moda::Udara, 'Bandara Tjilik Riwut', '62.71', 'PKY'],
            [Moda::Udara, 'Bandara H. Asan', '62.02', 'SMQ'],
            [Moda::Udara, 'Bandara Iskandar', '62.01', 'PKN'],
            [Moda::Udara, 'Bandara Haji Muhammad Sidik', '62.05', 'HMS'],
            [Moda::Udara, 'Bandara Tumbang Samba', '62.09', 'TBS'],
            [Moda::Udara, 'Bandara Kuala Kurun', '62.11', 'KKR'],
            [Moda::Udara, 'Bandara Kuala Pembuang', '62.08', 'KLP'],
            [Moda::Udara, 'Bandara Sanggu', '62.04', 'SGU'],
            [Moda::Udara, 'Bandara Khusus Puruk Cahu', '62.13', 'PCU'],
            [Moda::LautSungai, 'Pelabuhan Kumai', '62.01', 'KUMAI'],
            [Moda::LautSungai, 'Pelabuhan Sampit', '62.02', 'SAMPIT'],
            [Moda::LautSungai, 'Pelabuhan Bahaur', '62.10', 'BAHAUR'],
            [Moda::Darat, 'Terminal Tipe A WA Gara', '62.71', 'PKY'],
            [Moda::Darat, 'Terminal Tipe B Natai Suka', '62.01', 'P.BUN'],
            [Moda::Darat, 'Terminal Tipe C Patih Rumbih', '62.02', 'SMPT'],
        ];

        foreach ($daftar as [$moda, $nama, $kodeWilayah, $kodeTempat]) {
            $simpul = Simpul::firstOrCreate(
                ['nama' => $nama],
                ['moda' => $moda, 'kabupaten_kota_id' => KabupatenKota::where('kode', $kodeWilayah)->value('id'), 'is_active' => true],
            );

            // Setiap Simpul terikat ke Tempat semoda; Simpul lama tanpa Tempat dilengkapi.
            $simpul->tempat_id ??= Tempat::where('moda', $moda)->where('kode', $kodeTempat)->value('id');
            $simpul->save();
        }
    }
}
