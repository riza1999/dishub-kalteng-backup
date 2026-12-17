<?php

namespace Database\Seeders;

use App\Enums\Moda;
use App\Models\Simpul;
use Illuminate\Database\Seeder;

class SimpulSeeder extends Seeder
{
    /** 15 Simpul awal dari workbook Laporan Harian Tanggap Darurat Karhutla 2026. */
    public function run(): void
    {
        $daftar = [
            [Moda::Udara, 'Bandara Tjilik Riwut', 'Palangka Raya'],
            [Moda::Udara, 'Bandara H. Asan', 'Kotawaringin Timur'],
            [Moda::Udara, 'Bandara Iskandar', 'Kotawaringin Barat'],
            [Moda::Udara, 'Bandara Haji Muhammad Sidik', 'Barito Utara'],
            [Moda::Udara, 'Bandara Tumbang Samba', 'Katingan'],
            [Moda::Udara, 'Bandara Kuala Kurun', 'Gunung Mas'],
            [Moda::Udara, 'Bandara Kuala Pembuang', 'Seruyan'],
            [Moda::Udara, 'Bandara Sanggu', 'Barito Selatan'],
            [Moda::Udara, 'Bandara Khusus Puruk Cahu', 'Murung Raya'],
            [Moda::LautSungai, 'Pelabuhan Kumai', 'Kotawaringin Barat'],
            [Moda::LautSungai, 'Pelabuhan Sampit', 'Kotawaringin Timur'],
            [Moda::LautSungai, 'Pelabuhan Bahaur', 'Pulang Pisau'],
            [Moda::Darat, 'Terminal Tipe A WA Gara', 'Palangka Raya'],
            [Moda::Darat, 'Terminal Tipe B Natai Suka', 'Kotawaringin Barat'],
            [Moda::Darat, 'Terminal Tipe C Patih Rumbih', 'Kotawaringin Timur'],
        ];

        foreach ($daftar as [$moda, $nama, $kabupatenKota]) {
            Simpul::firstOrCreate(
                ['nama' => $nama],
                ['moda' => $moda, 'kabupaten_kota' => $kabupatenKota, 'is_active' => true],
            );
        }
    }
}
