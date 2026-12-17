<?php

namespace App\Pelaporan;

use Illuminate\Http\UploadedFile;

/**
 * Memperkecil foto Dokumentasi: sisi terpanjang dibatasi, EXIF (termasuk lokasi) dibuang,
 * lalu disandikan ulang sebagai JPEG. Hasil tidak pernah lebih besar dari berkas asli:
 * bila penyandian ulang tidak menghemat apa pun, berkas asli dipakai apa adanya.
 */
class KompresiFoto
{
    public const MAKS_SISI = 1600;

    public const KUALITAS = 80;

    /** @return array{isi: string, ekstensi: string} */
    public function proses(UploadedFile $berkas): array
    {
        $this->pastikanMemori();
        $asli = (string) file_get_contents($berkas->getRealPath());
        $info = getimagesizefromstring($asli);
        $gambar = imagecreatefromstring($asli);
        if ($info === false || $gambar === false) {
            throw new \RuntimeException('Berkas bukan gambar yang dapat dibaca.');
        }

        $diubah = false;

        // Perkecil dulu: gambar penuh (lebar x tinggi x 4 byte) tidak perlu disalin lagi.
        $lebar = imagesx($gambar);
        $tinggi = imagesy($gambar);
        $terpanjang = max($lebar, $tinggi);
        if ($terpanjang > self::MAKS_SISI) {
            $skala = self::MAKS_SISI / $terpanjang;
            $kecil = imagescale($gambar, max(1, (int) round($lebar * $skala)), max(1, (int) round($tinggi * $skala)), IMG_BICUBIC);
            if ($kecil !== false) {
                $gambar = $kecil;
                $diubah = true;
            }
        }

        if ($info[2] === IMAGETYPE_JPEG) {
            $putar = $this->putaranExif($asli);
            if ($putar !== 0) {
                $gambar = imagerotate($gambar, $putar, 0) ?: $gambar;
                $diubah = true;
            }
        }

        // Ratakan di atas putih supaya PNG/WebP transparan tidak menjadi hitam.
        $kanvas = imagecreatetruecolor(imagesx($gambar), imagesy($gambar));
        imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
        imagecopy($kanvas, $gambar, 0, 0, 0, 0, imagesx($gambar), imagesy($gambar));
        unset($gambar);

        ob_start();
        imagejpeg($kanvas, null, self::KUALITAS);
        $baru = (string) ob_get_clean();

        if (! $diubah && strlen($baru) >= strlen($asli)) {
            return ['isi' => $asli, 'ekstensi' => $this->ekstensi($info[2])];
        }

        return ['isi' => $baru, 'ekstensi' => 'jpg'];
    }

    /** Dekode foto 8000x8000 px butuh ratusan MB; naikkan batas hanya selama pemrosesan. */
    private function pastikanMemori(): void
    {
        $batas = ini_get('memory_limit');
        if ($batas !== '-1' && $this->keByte($batas) < 512 * 1024 * 1024) {
            ini_set('memory_limit', '512M');
        }
    }

    private function keByte(string $nilai): int
    {
        $angka = (int) $nilai;

        return match (strtoupper(substr(trim($nilai), -1))) {
            'G' => $angka * 1024 ** 3,
            'M' => $angka * 1024 ** 2,
            'K' => $angka * 1024,
            default => $angka,
        };
    }

    /** Derajat putar (berlawanan arah jarum jam, untuk imagerotate) agar foto tegak. */
    private function putaranExif(string $isi): int
    {
        if (! function_exists('exif_read_data')) {
            return 0;
        }
        $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($isi));

        return match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };
    }

    private function ekstensi(int $tipe): string
    {
        return match ($tipe) {
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            default => 'jpg',
        };
    }
}
