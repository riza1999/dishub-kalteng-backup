<?php

namespace App\Services;

use App\Models\Cctv;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/** Satu-satunya kode yang mengenal MediaMTX (ADR 0005). Gagal menghubungi relay tidak melempar: hasilnya true/false. */
class RelayCctv
{
    /** Daftarkan atau perbarui path CCTV di relay. */
    public function daftarkan(Cctv $cctv): bool
    {
        $konfigurasi = $cctv->transcode_h264 ? $this->konfigurasiTranscode($cctv) : [
            'source' => $cctv->url_sub,
            'sourceOnDemand' => true,
            'rtspTransport' => 'tcp',
        ];

        return $this->coba(function () use ($cctv, $konfigurasi) {
            $nama = $cctv->pathSub();
            $add = $this->klien()->post($this->api("add/{$nama}"), $konfigurasi);
            if ($add->successful()) {
                return true;
            }
            // Path sudah ada (relay belum restart sejak pendaftaran sebelumnya): timpa.
            if ($add->status() === 400) {
                return $this->klien()->post($this->api("replace/{$nama}"), $konfigurasi)->successful();
            }

            return false;
        });
    }

    /** Cabut path CCTV dari relay. Path yang memang tidak ada dianggap beres. */
    public function cabut(Cctv $cctv): bool
    {
        return $this->coba(function () use ($cctv) {
            $respons = $this->klien()->delete($this->api('delete/'.$cctv->pathSub()));

            return $respons->successful() || $respons->status() === 404;
        });
    }

    /** ffmpeg menarik dari DVR dan mempublikasikan H.264 ke path ini, hanya selama ada penonton. */
    private function konfigurasiTranscode(Cctv $cctv): array
    {
        $perintah = 'ffmpeg -hide_banner -loglevel error -rtsp_transport tcp -i '.escapeshellarg($cctv->url_sub)
            .' -an -c:v libx264 -preset veryfast -tune zerolatency -profile:v baseline -pix_fmt yuv420p'
            .' -g 50 -b:v 600k -f rtsp rtsp://127.0.0.1:$RTSP_PORT/$MTX_PATH';

        return [
            'runOnDemand' => $perintah,
            'runOnDemandRestart' => true,
            'runOnDemandCloseAfter' => '10s',
        ];
    }

    private function coba(callable $kirim): bool
    {
        try {
            return $kirim();
        } catch (ConnectionException|\InvalidArgumentException) {
            return false;
        }
    }

    private function klien(): PendingRequest
    {
        return Http::acceptJson()->asJson()->timeout(5);
    }

    private function api(string $jalan): string
    {
        return rtrim((string) config('services.relay_cctv.api_url'), '/').'/v3/config/paths/'.$jalan;
    }
}
