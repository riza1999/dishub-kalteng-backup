<?php

namespace App\Enums;

/** Tujuh tingkat dari lancar ke macet. Urutan case adalah urutan keparahan. */
enum KondisiLaluLintas: string
{
    case Lengang = 'lengang';
    case Lancar = 'lancar';
    case RamaiLancar = 'ramai_lancar';
    case RamaiPadat = 'ramai_padat';
    case PadatMerayap = 'padat_merayap';
    case Macet = 'macet';
    case MacetTotal = 'macet_total';

    public function label(): string
    {
        return match ($this) {
            self::Lengang => 'Lengang',
            self::Lancar => 'Lancar',
            self::RamaiLancar => 'Ramai Lancar',
            self::RamaiPadat => 'Ramai Padat/Tersendat',
            self::PadatMerayap => 'Padat Merayap',
            self::Macet => 'Macet',
            self::MacetTotal => 'Macet Total',
        };
    }

    public function uraian(): string
    {
        return match ($this) {
            self::Lengang => 'Kendaraan sedikit, bebas hambatan.',
            self::Lancar => 'Arus normal, kendaraan melaju tanpa hambatan.',
            self::RamaiLancar => 'Kendaraan banyak tetapi tetap bergerak lancar.',
            self::RamaiPadat => 'Kendaraan padat, sesekali tersendat atau berhenti.',
            self::PadatMerayap => 'Kendaraan bergerak pelan dan rapat.',
            self::Macet => 'Antrean panjang, kendaraan lebih sering berhenti.',
            self::MacetTotal => 'Kendaraan berhenti total dan tidak bergerak.',
        };
    }

    /** Warna marker peta, dari hijau ke merah tua. */
    public function warna(): string
    {
        return match ($this) {
            self::Lengang => '#16a34a',
            self::Lancar => '#65a30d',
            self::RamaiLancar => '#ca8a04',
            self::RamaiPadat => '#ea580c',
            self::PadatMerayap => '#dc2626',
            self::Macet => '#b91c1c',
            self::MacetTotal => '#7f1d1d',
        };
    }
}
