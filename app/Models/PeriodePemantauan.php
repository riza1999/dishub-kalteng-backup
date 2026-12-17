<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodePemantauan extends Model
{
    protected $table = 'periode_pemantauans';

    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'hari_h', 'periode_pembanding_id'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date:Y-m-d',
            'tanggal_selesai' => 'date:Y-m-d',
            'hari_h' => 'date:Y-m-d',
        ];
    }

    public function periodePembanding(): BelongsTo
    {
        return $this->belongsTo(self::class, 'periode_pembanding_id');
    }

    /** Periode yang mencakup tanggal itu; bila tumpang tindih, yang mulainya terbaru (lalu id terbesar). */
    public static function yangMencakup(CarbonImmutable $tanggal): ?self
    {
        $t = $tanggal->format('Y-m-d');

        return static::query()
            ->whereDate('tanggal_mulai', '<=', $t)
            ->whereDate('tanggal_selesai', '>=', $t)
            ->orderByDesc('tanggal_mulai')->orderByDesc('id')
            ->first();
    }

    /** Label relatif terhadap Hari-H: H-7, H, H+3. */
    public function labelH(CarbonImmutable $tanggal): string
    {
        $selisih = (int) CarbonImmutable::parse($this->hari_h->format('Y-m-d'))
            ->diffInDays($tanggal->startOfDay(), false);

        return match (true) {
            $selisih === 0 => 'H',
            $selisih > 0 => "H+{$selisih}",
            default => "H{$selisih}",
        };
    }

    /** @return array{id: int, nama: string, dari: string, sampai: string, hari_h: string} */
    public function toOpsi(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'dari' => $this->tanggal_mulai->format('Y-m-d'),
            'sampai' => $this->tanggal_selesai->format('Y-m-d'),
            'hari_h' => $this->hari_h->format('Y-m-d'),
        ];
    }
}
