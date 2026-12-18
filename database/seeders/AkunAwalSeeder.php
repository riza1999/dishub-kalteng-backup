<?php

namespace Database\Seeders;

use App\Models\KabupatenKota;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun awal produksi Pelaporan Transportasi:
 *  - superadmin (login website /akses-internal dan /login-pelaporan), dibuat bila SEED_SUPERADMIN_EMAIL diisi
 *  - adminpelaporan (Admin Pelaporan)
 *  - satu Operator Simpul per Simpul: operator-{moda}-{kode}, mis. operator-udara-pky, operator-darat-pbun
 *  - satu Operator Posko per kabupaten/kota yang punya Posko aktif: operator-posko-{kode wilayah}, mis. operator-posko-6271
 *  - satu Operator Posko per Posko BPJN: posko-bpjn-{kode}, mis. posko-bpjn-11; hanya mengelola Posko itu
 *
 * Password diacak dan DITAMPILKAN SEKALI di layar saat akun dibuat; catat lalu minta tiap pemilik menggantinya.
 * Aman dijalankan ulang: akun yang sudah ada tidak diubah dan tidak ditampilkan lagi. Operator untuk Simpul
 * baru otomatis ditambahkan.
 */
class AkunAwalSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $baru = [];

        $email = env('SEED_SUPERADMIN_EMAIL');
        if ($email) {
            $this->buat($baru, 'superadmin', 'Superadmin', 'superadmin', ['email' => $email]);
        } else {
            $this->command?->warn('SEED_SUPERADMIN_EMAIL kosong: akun superadmin dilewati.');
        }

        $this->buat($baru, 'adminpelaporan', 'Admin Pelaporan', 'admin-pelaporan');

        foreach (Simpul::with('tempat')->where('is_active', true)->orderBy('moda')->orderBy('id')->get() as $simpul) {
            $moda = ['udara' => 'udara', 'laut_sungai' => 'laut', 'darat' => 'darat'][$simpul->moda->value];
            $kode = preg_replace('/[^a-z0-9]/', '', strtolower($simpul->tempat?->kode ?? (string) $simpul->id));
            $this->buat($baru, "operator-$moda-$kode", 'Operator '.$simpul->nama, 'operator-simpul', ['simpul_id' => $simpul->id]);
        }

        $wilayah = KabupatenKota::whereIn('id', Posko::where('is_active', true)->select('kabupaten_kota_id'))->orderBy('kode')->get();
        foreach ($wilayah as $kabupatenKota) {
            $kode = str_replace('.', '', $kabupatenKota->kode);
            $this->buat($baru, "operator-posko-$kode", 'Operator Posko '.$kabupatenKota->nama, 'operator-posko', ['kabupaten_kota_id' => $kabupatenKota->id]);
        }

        foreach (PoskoBpjnSeeder::DAFTAR as $kode => [$nama]) {
            $posko = Posko::where('nama', $nama)->where('is_active', true)->first();
            if ($posko) {
                $this->buat($baru, "posko-bpjn-$kode", 'Operator '.$nama, 'operator-posko', ['kabupaten_kota_id' => $posko->kabupaten_kota_id, 'posko_id' => $posko->id]);
            }
        }

        if ($baru === []) {
            $this->command?->info('Semua akun awal sudah ada; tidak ada yang dibuat.');

            return;
        }

        $this->command?->warn('Catat password berikut sekarang; tidak akan ditampilkan lagi.');
        $this->command?->table(['Username', 'Password', 'Peran'], $baru);
    }

    /** @param list<array{string,string,string}> $baru */
    private function buat(array &$baru, string $username, string $nama, string $peran, array $tambahan = []): void
    {
        if (User::where('username', $username)->exists()) {
            return;
        }

        $password = $this->passwordAcak();
        $user = User::create([
            'name' => $nama,
            'username' => $username,
            'password' => Hash::make($password),
            ...$tambahan,
        ]);
        $user->assignRole($peran);

        $baru[] = [$username, $password, $peran];
    }

    /** 12 karakter tanpa yang mudah tertukar (0/O, 1/l/I), cukup mudah diketik operator. */
    private function passwordAcak(): string
    {
        $alfabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $hasil = '';
        for ($i = 0; $i < 12; $i++) {
            $hasil .= $alfabet[random_int(0, strlen($alfabet) - 1)];
        }

        return $hasil;
    }
}
