<?php

namespace Database\Seeders;

use App\Enums\Moda;
use App\Models\KabupatenKota;
use App\Models\Simpul;
use Illuminate\Database\Seeder;

class SimpulSeeder extends Seeder
{
    /** 15 Simpul awal (kode kabupaten/kota dari daftar baku wilayah) dari workbook Laporan Harian Tanggap Darurat Karhutla 2026. */
    public function run(): void
    {
        $daftar = [
            [Moda::Udara, 'Bandara Tjilik Riwut', '62.71'],
            [Moda::Udara, 'Bandara H. Asan', '62.02'],
            [Moda::Udara, 'Bandara Iskandar', '62.01'],
            [Moda::Udara, 'Bandara Haji Muhammad Sidik', '62.05'],
            [Moda::Udara, 'Bandara Tumbang Samba', '62.09'],
            [Moda::Udara, 'Bandara Kuala Kurun', '62.11'],
            [Moda::Udara, 'Bandara Kuala Pembuang', '62.08'],
            [Moda::Udara, 'Bandara Sanggu', '62.04'],
            [Moda::Udara, 'Bandara Khusus Puruk Cahu', '62.13'],
            [Moda::LautSungai, 'Pelabuhan Kumai', '62.01'],
            [Moda::LautSungai, 'Pelabuhan Sampit', '62.02'],
            [Moda::LautSungai, 'Pelabuhan Bahaur', '62.10'],
            [Moda::Darat, 'Terminal Tipe A WA Gara', '62.71'],
            [Moda::Darat, 'Terminal Tipe B Natai Suka', '62.01'],
            [Moda::Darat, 'Terminal Tipe C Patih Rumbih', '62.02'],
        ];

        foreach ($daftar as [$moda, $nama, $kodeWilayah]) {
            Simpul::firstOrCreate(
                ['nama' => $nama],
                ['moda' => $moda, 'kabupaten_kota_id' => KabupatenKota::where('kode', $kodeWilayah)->value('id'), 'is_active' => true],
            );
        }
    }
}
