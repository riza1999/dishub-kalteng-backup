<?php

namespace Database\Seeders;

use App\Models\Instansi;
use Illuminate\Database\Seeder;

class InstansiSeeder extends Seeder
{
    /** Tujuh Instansi awal. Hanya menambah yang belum ada, jadi urutan dan status hasil ubahan admin tidak tertimpa. */
    public function run(): void
    {
        $daftar = ['Dinas Perhubungan', 'TNI', 'Polri', 'Dinas Kesehatan', 'Satpol PP', 'Jasa Raharja', 'BPBD'];

        foreach ($daftar as $i => $nama) {
            Instansi::firstOrCreate(['nama' => $nama], ['urutan' => $i + 1, 'is_active' => true]);
        }
    }
}
