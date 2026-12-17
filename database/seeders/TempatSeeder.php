<?php

namespace Database\Seeders;

use App\Enums\Moda;
use App\Models\KabupatenKota;
use App\Models\Tempat;
use Illuminate\Database\Seeder;

class TempatSeeder extends Seeder
{
    /**
     * Tempat awal: tempat 15 Simpul serta semua tempat di workbook NATARU 2025/26 dan Karhutla 2026.
     * Format: [Moda, kode, nama, kode kabupaten/kota dari daftar baku wilayah].
     * Kabupaten/kota GADABUNG dan PARAHANGAN (desa tempat bus berhenti) perlu diperiksa Admin Pelaporan.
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
            // Udara: bandara Simpul
            [Moda::Udara, 'PKY', 'Bandara Tjilik Riwut', '62.71'],
            [Moda::Udara, 'SMQ', 'Bandara H. Asan', '62.02'],
            [Moda::Udara, 'PKN', 'Bandara Iskandar', '62.01'],
            [Moda::Udara, 'HMS', 'Bandara Haji Muhammad Sidik', '62.05'],
            [Moda::Udara, 'TBS', 'Bandara Tumbang Samba', '62.09'],
            [Moda::Udara, 'KKR', 'Bandara Kuala Kurun', '62.11'],
            [Moda::Udara, 'KLP', 'Bandara Kuala Pembuang', '62.08'],
            [Moda::Udara, 'SGU', 'Bandara Sanggu', '62.04'],
            [Moda::Udara, 'PCU', 'Bandara Khusus Puruk Cahu', '62.13'],
            // Udara: tempat lain di workbook
            [Moda::Udara, 'CGK', 'Bandara Soekarno-Hatta', '36.03'],
            [Moda::Udara, 'SUB', 'Bandara Juanda', '35.15'],
            [Moda::Udara, 'BPN', 'Bandara Sultan Aji Muhammad Sulaiman Sepinggan', '64.71'],
            [Moda::Udara, 'SRG', 'Bandara Jenderal Ahmad Yani', '33.74'],
            [Moda::Udara, 'YIA', 'Bandara Internasional Yogyakarta', '34.01'],
            [Moda::Udara, 'DPS', 'Bandara I Gusti Ngurah Rai', '51.03'],
            [Moda::Udara, 'UPG', 'Bandara Sultan Hasanuddin', '73.08'],
            [Moda::Udara, 'LOP', 'Bandara Internasional Lombok', '52.02'],
            [Moda::Udara, 'BDJ', 'Bandara Syamsudin Noor', '63.72'],

            // Laut & Sungai
            [Moda::LautSungai, 'KUMAI', 'Pelabuhan Kumai', '62.01'],
            [Moda::LautSungai, 'SAMPIT', 'Pelabuhan Sampit', '62.02'],
            [Moda::LautSungai, 'BAHAUR', 'Pelabuhan Bahaur', '62.10'],
            [Moda::LautSungai, 'SBY', 'Pelabuhan Tanjung Perak', '35.78'],
            [Moda::LautSungai, 'SMG', 'Pelabuhan Tanjung Emas', '33.74'],
            [Moda::LautSungai, 'KENDAL', 'Pelabuhan Kendal', '33.24'],

            // Darat
            [Moda::Darat, 'PKY', 'Terminal Tipe A WA Gara', '62.71'],
            [Moda::Darat, 'P.BUN', 'Terminal Tipe B Natai Suka', '62.01'],
            [Moda::Darat, 'SMPT', 'Terminal Tipe C Patih Rumbih', '62.02'],
            [Moda::Darat, 'BJM', 'Terminal Banjarmasin', '63.71'],
            [Moda::Darat, 'PONTIANAK', 'Terminal Pontianak', '61.71'],
            [Moda::Darat, 'LAMANDAU', 'Lamandau', '62.07'],
            [Moda::Darat, 'BUNTOK', 'Buntok', '62.04'],
            [Moda::Darat, 'MUARA TEWEH', 'Muara Teweh', '62.05'],
            [Moda::Darat, 'GADABUNG', 'Desa Gadabung', '62.03'],
            [Moda::Darat, 'PARAHANGAN', 'Desa Parahangan', '62.04'],
        ];
    }
}
