<?php

namespace App\Support;

class UrlRtsp
{
    /**
     * Rapikan URL tempelan admin: host dipisah di `@` terakhir, lalu user dan
     * password di-encode. Bagian yang sudah ter-encode tidak di-encode dua kali.
     */
    public static function rapikan(string $url): string
    {
        $url = trim($url);
        if (! preg_match('#^(rtsp://)(.*)@([^@]+)$#', $url, $m)) {
            return $url;
        }
        [$user, $sandi] = array_pad(explode(':', $m[2], 2), 2, '');

        return $m[1].rawurlencode(rawurldecode($user)).':'.rawurlencode(rawurldecode($sandi)).'@'.$m[3];
    }

    /** Host, port, dan path saja: tanpa skema, user, dan password. */
    public static function ringkas(string $url): string
    {
        $tanpaSkema = preg_replace('#^rtsp://#i', '', $url);

        return substr(strrchr('@'.$tanpaSkema, '@'), 1);
    }
}
