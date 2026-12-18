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
            [Moda::Udara, 'Bandara Tjilik Riwut', '62.71', 'PKY', -2.224195, 113.945254],
            [Moda::Udara, 'Bandara H. Asan', '62.02', 'SMQ', -2.497856, 112.973740],
            [Moda::Udara, 'Bandara Iskandar', '62.01', 'PKN', -2.705808, 111.673454],
            [Moda::Udara, 'Bandara Haji Muhammad Sidik', '62.05', 'HMS', -1.024098, 114.927228],
            [Moda::Udara, 'Bandara Tumbang Samba', '62.09', 'TBS', -1.467922, 113.081904],
            [Moda::Udara, 'Bandara Kuala Kurun', '62.11', 'KKR', -1.127391, 113.874366],
            [Moda::Udara, 'Bandara Kuala Pembuang', '62.08', 'KLP', -3.376779, 112.539565],
            [Moda::Udara, 'Bandara Sanggu', '62.04', 'SGU', -1.670909, 114.900149],
            // Titik Lokasi dari OpenStreetMap. Puruk Cahu, Bahaur, dan Natai Suka belum ada di OSM,
            // jadi memakai pusat kota/desa; Admin Pelaporan membetulkannya di form Simpul.
            [Moda::Udara, 'Bandara Khusus Puruk Cahu', '62.13', 'PCU', -0.650643, 114.569572],
            [Moda::LautSungai, 'Pelabuhan Kumai', '62.01', 'KUMAI', -2.739121, 111.728440],
            [Moda::LautSungai, 'Pelabuhan Sampit', '62.02', 'SAMPIT', -2.537908, 112.964176],
            [Moda::LautSungai, 'Pelabuhan Bahaur', '62.10', 'BAHAUR', -3.234511, 114.098189],
            [Moda::Darat, 'Terminal Tipe A WA Gara', '62.71', 'PKY', -2.272007, 113.906794],
            [Moda::Darat, 'Terminal Tipe B Natai Suka', '62.01', 'P.BUN', -2.676565, 111.631626],
            [Moda::Darat, 'Terminal Tipe C Patih Rumbih', '62.02', 'SMPT', -2.540770, 112.953452],
        ];

        foreach ($daftar as [$moda, $nama, $kodeWilayah, $kodeTempat, $lintang, $bujur]) {
            $simpul = Simpul::firstOrCreate(
                ['nama' => $nama],
                ['moda' => $moda, 'kabupaten_kota_id' => KabupatenKota::where('kode', $kodeWilayah)->value('id'), 'is_active' => true],
            );

            // Setiap Simpul terikat ke Tempat semoda; Simpul lama tanpa Tempat dilengkapi.
            $simpul->tempat_id ??= Tempat::where('moda', $moda)->where('kode', $kodeTempat)->value('id');
            // Titik Lokasi hanya dilengkapi bila kosong, agar koreksi Admin Pelaporan tidak tertimpa.
            if ($simpul->latitude === null) {
                $simpul->latitude = $lintang;
                $simpul->longitude = $bujur;
            }
            $simpul->save();
        }
    }
}
