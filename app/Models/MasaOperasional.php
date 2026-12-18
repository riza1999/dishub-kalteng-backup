<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Rentang tanggal sebuah Posko buka. Satu Posko boleh punya beberapa, tidak saling tumpang-tindih. */
class MasaOperasional extends Model
{
    protected $table = 'masa_operasionals';

    protected $fillable = ['posko_id', 'tanggal_mulai', 'tanggal_selesai'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date:Y-m-d',
            'tanggal_selesai' => 'date:Y-m-d',
        ];
    }

    public function posko(): BelongsTo
    {
        return $this->belongsTo(Posko::class);
    }

    public function berjalanPada(CarbonImmutable $hari): bool
    {
        $t = $hari->format('Y-m-d');

        return $this->tanggal_mulai->format('Y-m-d') <= $t && $this->tanggal_selesai->format('Y-m-d') >= $t;
    }

    /** "20 Des 2026 – 5 Jan 2027" */
    public function rentangTeks(): string
    {
        return $this->tanggal_mulai->locale('id')->translatedFormat('j M Y').' – '.$this->tanggal_selesai->locale('id')->translatedFormat('j M Y');
    }

    /** @return array{id: int, dari: string, sampai: string} */
    public function toOpsi(): array
    {
        return ['id' => $this->id, 'dari' => $this->tanggal_mulai->format('Y-m-d'), 'sampai' => $this->tanggal_selesai->format('Y-m-d')];
    }
}
