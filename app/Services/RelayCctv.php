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
        $konfigurasi = $cctv->transcode_h264 ? $this->konfigurasiTranscode($cctv) : $this->konfigurasiTeruskan($cctv->url_sub);

        $sub = $this->coba(fn () => $this->tulis($cctv->pathSub(), $konfigurasi));
        if (! $cctv->url_main) {
            return $sub;
        }
        // Main Stream selalu diteruskan, tidak pernah di-transcode. Keduanya dicoba walau salah satu gagal.
        $main = $this->coba(fn () => $this->tulis($cctv->pathMain(), $this->konfigurasiTeruskan($cctv->url_main)));

        return $sub && $main;
    }

    /** Cabut hanya path Main Stream (URL-nya dikosongkan admin). */
    public function cabutMain(Cctv $cctv): bool
    {
        return $this->coba(fn () => $this->hapus($cctv->pathMain()));
    }

    /** Cabut path CCTV dari relay. Path yang memang tidak ada dianggap beres. */
    public function cabut(Cctv $cctv): bool
    {
        $sub = $this->coba(fn () => $this->hapus($cctv->pathSub()));
        if (! $cctv->url_main) {
            return $sub;
        }
        $main = $this->coba(fn () => $this->hapus($cctv->pathMain()));

        return $sub && $main;
    }

    private function hapus(string $nama): bool
    {
        $respons = $this->klien()->delete($this->api("delete/{$nama}"));

        return $respons->successful() || $respons->status() === 404;
    }

    private function tulis(string $nama, array $konfigurasi): bool
    {
        $add = $this->klien()->post($this->api("add/{$nama}"), $konfigurasi);
        if ($add->successful()) {
            return true;
        }
        // Path sudah ada (relay belum restart sejak pendaftaran sebelumnya): timpa.
        if ($add->status() === 400) {
            return $this->klien()->post($this->api("replace/{$nama}"), $konfigurasi)->successful();
        }

        return false;
    }

    private function konfigurasiTeruskan(string $url): array
    {
        return ['source' => $url, 'sourceOnDemand' => true, 'rtspTransport' => 'tcp'];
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
