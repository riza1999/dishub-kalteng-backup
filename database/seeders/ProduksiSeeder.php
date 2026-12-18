<?php

namespace Database\Seeders;

use App\Enums\Moda;
use App\Models\KabupatenKota;
use App\Models\ProfileOrganization;
use App\Models\Simpul;
use App\Models\Tempat;
use Illuminate\Database\Seeder;

/**
 * Data awal untuk server produksi (menggantikan `db:seed` biasa, yang membuat akun ber-password 123456):
 *
 *   php artisan db:seed --class=ProduksiSeeder --force
 *
 * Isi: peran, Simpul, Tempat, dan Instansi awal, Posko per kabupaten/kota, Posko BPJN, akun admin, Operator Simpul, dan Operator Posko (password acak, tampil sekali),
 * dan riwayat Nataru 2025/26 dari workbook. Aman dijalankan ulang.
 */
class ProduksiSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SimpulSeeder::class, // 15 Simpul + daftar Tempat baku
            InstansiSeeder::class,
        ]);

        // Terminal Sanggu Buntok punya data di workbook Nataru tetapi belum ada di 15 Simpul awal.
        $simpul = Simpul::firstOrCreate(
            ['nama' => 'Terminal Sanggu Buntok'],
            ['moda' => Moda::Darat, 'kabupaten_kota_id' => KabupatenKota::where('kode', '62.04')->value('id'), 'is_active' => true],
        );
        $simpul->tempat_id ??= Tempat::where('moda', Moda::Darat->value)->where('kode', 'BUNTOK')->value('id');
        $simpul->save();

        $this->call([
            PoskoAwalSeeder::class,
            PoskoBpjnSeeder::class, // sebelum AkunAwalSeeder: operator dibuat per kabupaten/kota yang punya Posko
            AkunAwalSeeder::class,
            RiwayatNataru202526Seeder::class,
        ]);

        // Visi dan misi website: hanya saat tabel masih kosong (seedernya tidak idempoten).
        if (ProfileOrganization::count() === 0) {
            $this->call(ProfileOrganizationSeeder::class);
        }
    }
}
