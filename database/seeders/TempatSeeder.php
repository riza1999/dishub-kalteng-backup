<?php

namespace Database\Seeders;

use App\Enums\Moda;
use App\Models\KabupatenKota;
use App\Models\Tempat;
use Illuminate\Database\Seeder;

class TempatSeeder extends Seeder
{
    /**
     * Tempat awal hanya milik 15 Simpul; tempat lain (asal/tujuan di workbook) ditambah Admin Pelaporan lewat aplikasi.
     * Format: [Moda, kode, nama, kode kabupaten/kota dari daftar baku wilayah].
     */
    public function run(): void
    {
        foreach ($this->daftar() as [$moda, $kode, $nama, $kodeWilayah]) {
            Tempat::firstOrCreate(
                ['moda' => $moda, 'kode' => $kode],
                ['nama' => $nama, 'kabupaten_kota_id' => KabupatenKota::where('kode', $kodeWilayah)->value('id'), 'is_active' => true],
            );
        }
    }

    /** @return list<array{0: Moda, 1: string, 2: string, 3: string}> */
    private function daftar(): array
    {
        return [
            // Udara
            [Moda::Udara, 'PKY', 'Bandara Tjilik Riwut', '62.71'],
            [Moda::Udara, 'SMQ', 'Bandara H. Asan', '62.02'],
            [Moda::Udara, 'PKN', 'Bandara Iskandar', '62.01'],
            [Moda::Udara, 'HMS', 'Bandara Haji Muhammad Sidik', '62.05'],
            [Moda::Udara, 'TBS', 'Bandara Tumbang Samba', '62.09'],
            [Moda::Udara, 'KKR', 'Bandara Kuala Kurun', '62.11'],
            [Moda::Udara, 'KLP', 'Bandara Kuala Pembuang', '62.08'],
            [Moda::Udara, 'SGU', 'Bandara Sanggu', '62.04'],
            [Moda::Udara, 'PCU', 'Bandara Khusus Puruk Cahu', '62.13'],

            // Laut & Sungai
            [Moda::LautSungai, 'KUMAI', 'Pelabuhan Kumai', '62.01'],
            [Moda::LautSungai, 'SAMPIT', 'Pelabuhan Sampit', '62.02'],
            [Moda::LautSungai, 'BAHAUR', 'Pelabuhan Bahaur', '62.10'],

            // Darat
            [Moda::Darat, 'PKY', 'Terminal Tipe A WA Gara', '62.71'],
            [Moda::Darat, 'P.BUN', 'Terminal Tipe B Natai Suka', '62.01'],
            [Moda::Darat, 'SMPT', 'Terminal Tipe C Patih Rumbih', '62.02'],
        ];
    }
}
