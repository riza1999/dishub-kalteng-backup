<?php

namespace App\Services;

use App\Models\Cctv;
use Illuminate\Support\Facades\Cache;

/**
 * Mengecek apakah Sub Stream tiap CCTV benar-benar bisa dibuka dari server ini: port DVR menjawab, lalu DVR
 * membalas DESCRIBE RTSP dengan 200. DVR yang hidup tetapi channel-nya tidak ada (404) atau kredensialnya
 * ditolak (401) dianggap tidak terhubung. Hanya header yang dibaca, tidak ada video yang ditarik.
 */
class CekKoneksiCctv
{
    private const PORT_RTSP = 554;

    /** Hasil dipakai ulang sebentar: dashboard publik dibuka banyak orang dan DVR tidak perlu ditanya tiap kali. */
    private const DETIK_SIMPAN = 30;

    /**
     * Status semua CCTV aktif. Kunci cache ikut berubah bila CCTV ditambah, diubah, atau dinonaktifkan,
     * jadi perubahan dari halaman kelola langsung terlihat.
     *
     * @return array<int, bool>
     */
    public function statusAktif(): array
    {
        $aktif = Cctv::where('is_active', true)->get();
        $kunci = 'cctv.terhubung.'.md5($aktif->map(fn (Cctv $c) => $c->id.'@'.$c->updated_at?->timestamp)->implode(','));

        return Cache::remember($kunci, self::DETIK_SIMPAN, fn () => $this->periksa($aktif));
    }

    /**
     * Port dicoba bersamaan dulu supaya DVR yang mati tidak menahan yang lain; DESCRIBE hanya untuk yang port-nya menjawab.
     *
     * @param  iterable<Cctv>  $daftar
     * @return array<int, bool> id CCTV => true bila Sub Stream bisa dibuka
     */
    public function periksa(iterable $daftar, float $batasDetik = 3.0): array
    {
        $cctvs = [];
        foreach ($daftar as $cctv) {
            $cctvs[$cctv->id] = $cctv;
        }

        $hasil = array_fill_keys(array_keys($cctvs), false);
        foreach ($this->portMenjawab($cctvs, $batasDetik) as $id) {
            $hasil[$id] = $this->describe($cctvs[$id]->url_sub, $batasDetik);
        }

        return $hasil;
    }

    /** @return list<int> id CCTV yang port-nya menerima koneksi */
    private function portMenjawab(array $cctvs, float $batasDetik): array
    {
        $menunggu = [];
        foreach ($cctvs as $id => $cctv) {
            $bagian = parse_url($cctv->url_sub);
            if (empty($bagian['host'])) {
                continue;
            }
            $alamat = 'tcp://'.$bagian['host'].':'.($bagian['port'] ?? self::PORT_RTSP);
            $soket = @stream_socket_client($alamat, $kode, $pesan, 0, STREAM_CLIENT_CONNECT | STREAM_CLIENT_ASYNC_CONNECT);
            if ($soket) {
                $menunggu[$id] = $soket;
            }
        }

        $menjawab = [];
        $mulai = microtime(true);
        while ($menunggu && ($sisa = $batasDetik - (microtime(true) - $mulai)) > 0) {
            $tulis = array_values($menunggu);
            $baca = $galat = null;
            if (! @stream_select($baca, $tulis, $galat, (int) $sisa, (int) (($sisa - (int) $sisa) * 1_000_000))) {
                break;
            }
            foreach ($menunggu as $id => $soket) {
                if (! in_array($soket, $tulis, true)) {
                    continue;
                }
                // Soket yang ditolak juga ikut siap menulis; hanya yang benar tersambung punya alamat lawan.
                if (@stream_socket_get_name($soket, true) !== false) {
                    $menjawab[] = $id;
                }
                fclose($soket);
                unset($menunggu[$id]);
            }
        }
        foreach ($menunggu as $soket) {
            fclose($soket);
        }

        return $menjawab;
    }

    private function describe(string $url, float $batasDetik): bool
    {
        $bagian = parse_url($url);
        $uri = ($bagian['scheme'] ?? 'rtsp').'://'.$bagian['host'].':'.($bagian['port'] ?? self::PORT_RTSP).($bagian['path'] ?? '/').(isset($bagian['query']) ? '?'.$bagian['query'] : '');
        $soket = @stream_socket_client('tcp://'.$bagian['host'].':'.($bagian['port'] ?? self::PORT_RTSP), $kode, $pesan, $batasDetik);
        if (! $soket) {
            return false;
        }
        stream_set_timeout($soket, (int) ceil($batasDetik));

        try {
            $balasan = $this->kirim($soket, $uri, 1);
            if ($this->status($balasan) === 401 && isset($bagian['user'])) {
                $auth = $this->otorisasi($balasan, rawurldecode($bagian['user']), rawurldecode($bagian['pass'] ?? ''), $uri);
                $balasan = $auth ? $this->kirim($soket, $uri, 2, $auth) : '';
            }

            return $this->status($balasan) === 200;
        } finally {
            fclose($soket);
        }
    }

    /** @param resource $soket */
    private function kirim($soket, string $uri, int $urutan, ?string $otorisasi = null): string
    {
        $permintaan = "DESCRIBE {$uri} RTSP/1.0\r\nCSeq: {$urutan}\r\nAccept: application/sdp\r\n"
            .($otorisasi ? "Authorization: {$otorisasi}\r\n" : '')."\r\n";
        if (@fwrite($soket, $permintaan) === false) {
            return '';
        }

        $isi = '';
        while (! str_contains($isi, "\r\n\r\n") && ($potong = @fread($soket, 4096)) !== false && $potong !== '') {
            $isi .= $potong;
        }

        return $isi;
    }

    private function status(string $balasan): ?int
    {
        return preg_match('#^RTSP/1\.\d (\d{3})#', $balasan, $m) ? (int) $m[1] : null;
    }

    /** Header Authorization dari tantangan Digest atau Basic; null bila DVR meminta skema lain. */
    private function otorisasi(string $balasan, string $user, string $sandi, string $uri): ?string
    {
        if (! preg_match('/^WWW-Authenticate:\s*(Digest|Basic)\s*(.*)$/im', $balasan, $m)) {
            return null;
        }
        if (strcasecmp($m[1], 'Basic') === 0) {
            return 'Basic '.base64_encode("{$user}:{$sandi}");
        }

        preg_match_all('/(\w+)="?([^",]*)"?/', $m[2], $pasangan);
        $tantangan = array_change_key_case(array_combine($pasangan[1], $pasangan[2]) ?: []);
        if (! isset($tantangan['realm'], $tantangan['nonce'])) {
            return null;
        }

        $respons = md5(md5("{$user}:{$tantangan['realm']}:{$sandi}").":{$tantangan['nonce']}:".md5("DESCRIBE:{$uri}"));

        return sprintf('Digest username="%s", realm="%s", nonce="%s", uri="%s", response="%s"', $user, $tantangan['realm'], $tantangan['nonce'], $uri, $respons);
    }
}
