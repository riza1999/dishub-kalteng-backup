<?php

namespace App\Http\Requests\Pelaporan\Concerns;

/** Aturan Titik Lokasi yang sama untuk Simpul, Posko, dan CCTV (ADR 0002, ADR 0003). */
trait ValidasiTitikLokasi
{
    /** Kotak batas Kalimantan Tengah, dibulatkan sedikit ke luar. */
    public const LINTANG = [-3.6, 0.8];

    public const BUJUR = [110.7, 115.9];

    /** Boleh kosong (kecuali $wajib, untuk CCTV); bila diisi harus berpasangan dan di dalam kotak batas. */
    protected function aturanTitikLokasi(bool $wajib = false): array
    {
        $kosong = $wajib ? 'required' : 'nullable';

        return [
            'latitude' => [$kosong, 'required_with:longitude', 'numeric', 'between:'.self::LINTANG[0].','.self::LINTANG[1]],
            'longitude' => [$kosong, 'required_with:latitude', 'numeric', 'between:'.self::BUJUR[0].','.self::BUJUR[1]],
        ];
    }

    protected function pesanTitikLokasi(): array
    {
        return [
            'latitude.between' => 'Lintang di luar Kalimantan Tengah. Periksa tanda minus pada lintang.',
            'longitude.between' => 'Bujur di luar Kalimantan Tengah. Periksa apakah lintang dan bujur tertukar.',
            'latitude.required' => 'Lintang wajib diisi.',
            'longitude.required' => 'Bujur wajib diisi.',
            'latitude.required_with' => 'Isi lintang juga, atau kosongkan keduanya.',
            'longitude.required_with' => 'Isi bujur juga, atau kosongkan keduanya.',
        ];
    }
}
