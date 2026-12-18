<?php

namespace Database\Seeders;

use App\Enums\Arah;
use App\Enums\KondisiCuaca;
use App\Enums\KondisiLaluLintas;
use App\Enums\StatusOperasional;
use App\Models\Instansi;
use App\Models\KabupatenKota;
use App\Models\LaporanHarian;
use App\Models\LaporanPosko;
use App\Models\Posko;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun dan data contoh untuk mengambil screenshot halaman Panduan (npm run panduan:screenshot).
 * Hanya untuk database lokal khusus screenshot, tidak pernah dijalankan di produksi.
 *
 * Tanggal mengikuti hari seeder dijalankan. Laporan Harian hari ini sengaja kosong supaya tombol
 * "Isi dari Jadwal Rutin" dan "Salin dari tanggal sebelumnya" muncul; 30 hari sebelumnya terisi.
 * Laporan Posko dua hari terakhir sengaja kosong supaya tanggal Belum Lapor tampil di Beranda Posko.
 */
class PanduanDemoSeeder extends Seeder
{
    public const USERNAME_SIMPUL = 'demo-simpul';

    public const USERNAME_POSKO = 'demo-posko';

    public const PASSWORD = 'panduan-demo';

    /** Laporan Harian terisi sebanyak ini ke belakang, supaya badge "hari belum lapor" tidak muncul di screenshot. */
    public const RIWAYAT_HARI = 30;

    public function run(): void
    {
        $this->call([RoleSeeder::class, SimpulSeeder::class, InstansiSeeder::class]);

        $hariIni = now('Asia/Jakarta')->startOfDay();

        $this->simpul($hariIni);
        $this->posko($hariIni);
    }

    private function simpul($hariIni): void
    {
        $simpul = Simpul::where('nama', 'Bandara Tjilik Riwut')->firstOrFail();

        $operator = User::updateOrCreate(
            ['username' => self::USERNAME_SIMPUL],
            ['name' => 'Operator Demo Simpul', 'password' => self::PASSWORD, 'simpul_id' => $simpul->id, 'is_active' => true],
        );
        $operator->syncRoles(['operator-simpul']);

        $tempat = Tempat::where('moda', 'udara')->pluck('id', 'kode');

        $jadwal = [
            [Arah::Berangkat, 'CGK', 'Batik Air ID 6571', '06:30'],
            [Arah::Berangkat, 'SUB', 'Lion Air JT 691', '09:15'],
            [Arah::Datang, 'CGK', 'Batik Air ID 6572', '14:20'],
        ];

        $simpul->jadwalRutins()->delete();
        foreach ($jadwal as [$arah, $lawan, $kendaraan, $waktu]) {
            $simpul->jadwalRutins()->create(['arah' => $arah, 'tempat_lawan_id' => $tempat[$lawan], 'kendaraan' => $kendaraan, 'waktu' => $waktu, 'hari' => [1, 2, 3, 4, 5, 6, 7]]);
        }

        foreach (range(1, self::RIWAYAT_HARI) as $mundur) {
            $laporan = LaporanHarian::firstOrCreate(['simpul_id' => $simpul->id, 'tanggal' => $hariIni->copy()->subDays($mundur)->toDateString()]);
            $laporan->perjalanans()->delete();

            foreach ($jadwal as $i => [$arah, $lawan, $kendaraan, $waktu]) {
                $delay = $i === 1;
                $laporan->perjalanans()->create([
                    'arah' => $arah,
                    'tempat_lawan_id' => $tempat[$lawan],
                    'kendaraan' => $kendaraan,
                    'waktu' => $waktu,
                    'status' => $delay ? StatusOperasional::Delay : StatusOperasional::Normal,
                    'penumpang' => 150 + $i * 12,
                    'kargo_kg' => $i === 0 ? 840 : null,
                    'menit_delay' => $delay ? 45 : null,
                ])->simpanPersinggahan([]);
            }
            $laporan->tandaiDiubah($operator);
        }
    }

    private function posko($hariIni): void
    {
        $kabupatenKota = KabupatenKota::where('kode', '62.71')->firstOrFail();

        $operator = User::updateOrCreate(
            ['username' => self::USERNAME_POSKO],
            ['name' => 'Operator Demo Posko', 'password' => self::PASSWORD, 'kabupaten_kota_id' => $kabupatenKota->id, 'is_active' => true],
        );
        $operator->syncRoles(['operator-posko']);

        $km20 = Posko::firstOrCreate(
            ['nama' => 'Posko Rest Area Km 20', 'kabupaten_kota_id' => $kabupatenKota->id],
            ['keterangan_lokasi' => 'Rest area Km 20 Jalan Trans Kalimantan', 'latitude' => -2.2830, 'longitude' => 113.8420, 'is_active' => true],
        );
        $terminal = Posko::firstOrCreate(
            ['nama' => 'Posko Terminal Kota', 'kabupaten_kota_id' => $kabupatenKota->id],
            ['keterangan_lokasi' => 'Terminal Tipe A WA Gara', 'latitude' => -2.2720, 'longitude' => 113.9068, 'is_active' => true],
        );

        $km20->masaOperasionals()->delete();
        $km20->masaOperasionals()->create(['tanggal_mulai' => $hariIni->copy()->subDays(5)->toDateString(), 'tanggal_selesai' => $hariIni->copy()->addDays(12)->toDateString()]);
        $terminal->masaOperasionals()->delete();
        $terminal->masaOperasionals()->create(['tanggal_mulai' => $hariIni->copy()->addDays(10)->toDateString(), 'tanggal_selesai' => $hariIni->copy()->addDays(24)->toDateString()]);

        $instansi = Instansi::where('is_active', true)->orderBy('urutan')->get();

        // Lima hari terakhir Masa Operasional, kecuali dua hari terakhir: itu yang dibiarkan Belum Lapor.
        foreach ([5, 4, 3, 2] as $mundur) {
            $laporan = LaporanPosko::updateOrCreate(
                ['posko_id' => $km20->id, 'tanggal' => $hariIni->copy()->subDays($mundur)->toDateString()],
                [
                    'kondisi_lalu_lintas' => KondisiLaluLintas::RamaiLancar,
                    'kondisi_cuaca' => KondisiCuaca::Berawan,
                    'pengunjung_posko' => 34,
                    'pelayanan_kesehatan' => 6,
                    'pelayanan_informasi' => 12,
                    'penggunaan_rest_area' => 58,
                ],
            );
            $laporan->personils()->delete();
            foreach ($instansi as $i) {
                $laporan->personils()->create(['instansi_id' => $i->id, 'jumlah' => 2]);
            }
        }
    }
}
