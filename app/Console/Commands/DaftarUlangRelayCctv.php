<?php

namespace App\Console\Commands;

use App\Models\Cctv;
use App\Services\RelayCctv;
use Illuminate\Console\Command;

/** Path di relay hilang saat MediaMTX restart (ADR 0005). Dipanggil systemd lewat ExecStartPost; aman diulang. */
class DaftarUlangRelayCctv extends Command
{
    protected $signature = 'cctv:daftar-ulang-relay';

    protected $description = 'Daftarkan ulang semua CCTV aktif ke relay MediaMTX';

    public function handle(RelayCctv $relay): int
    {
        $gagal = 0;
        $jumlah = 0;

        Cctv::where('is_active', true)->orderBy('id')->each(function (Cctv $cctv) use ($relay, &$gagal, &$jumlah) {
            $jumlah++;
            if (! $relay->daftarkan($cctv)) {
                $gagal++;
                $this->error("Gagal mendaftarkan {$cctv->pathSub()}");
            }
        });

        if ($gagal > 0) {
            $this->error("{$gagal} dari {$jumlah} CCTV gagal didaftarkan. Cek relay berjalan dan RELAY_CCTV_API_URL.");

            return self::FAILURE;
        }

        $this->info("{$jumlah} CCTV aktif didaftarkan ke relay.");

        return self::SUCCESS;
    }
}
