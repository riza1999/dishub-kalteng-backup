<?php

namespace App\Support;

use App\Models\Cctv;

/**
 * Token berumur pendek untuk menonton Main Stream satu CCTV. Bentuknya `{id}.{kedaluwarsa}.{tanda tangan}`,
 * ditandatangani dengan kunci aplikasi, jadi aman dipakai di query URL tanpa perlu di-encode.
 */
class TokenMainStream
{
    private const UMUR_DETIK = 7200;

    public static function buat(Cctv $cctv): string
    {
        $isi = $cctv->id.'.'.(now()->getTimestamp() + self::UMUR_DETIK);

        return $isi.'.'.self::tandatangani($isi);
    }

    /** Sah bila tanda tangan cocok, belum kedaluwarsa, dan memang untuk CCTV ini. */
    public static function sah(?string $token, Cctv $cctv): bool
    {
        if (! is_string($token) || ! preg_match('/^(\d+)\.(\d+)\.([0-9a-f]{64})$/', $token, $m)) {
            return false;
        }

        return hash_equals(self::tandatangani("{$m[1]}.{$m[2]}"), $m[3])
            && (int) $m[1] === $cctv->id
            && (int) $m[2] >= now()->getTimestamp();
    }

    private static function tandatangani(string $isi): string
    {
        return hash_hmac('sha256', 'cctv-main|'.$isi, (string) config('app.key'));
    }
}
