<?php

namespace App\Models;

use App\Models\Concerns\MemilikiDokumentasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KejadianMenonjol extends Model
{
    use MemilikiDokumentasi;

    protected $table = 'kejadian_menonjols';

    /** is_hidden sengaja tidak mass-assignable: hanya Admin Pelaporan/superadmin yang mengubahnya. */
    protected $fillable = ['simpul_id', 'posko_id', 'tanggal', 'waktu', 'judul', 'uraian', 'diubah_oleh'];

    /** Pemilik tepat satu: Simpul atau Posko. Di MySQL/PostgreSQL juga dijaga CHECK di basis data. */
    protected static function booted(): void
    {
        static::saving(function (KejadianMenonjol $k) {
            if (($k->simpul_id === null) === ($k->posko_id === null)) {
                throw new \LogicException('Kejadian Menonjol harus dimiliki tepat satu Simpul atau Posko.');
            }
        });
    }

    protected function casts(): array
    {
        return ['tanggal' => 'date:Y-m-d', 'is_hidden' => 'boolean'];
    }

    public function simpul(): BelongsTo
    {
        return $this->belongsTo(Simpul::class);
    }

    public function posko(): BelongsTo
    {
        return $this->belongsTo(Posko::class);
    }
}
