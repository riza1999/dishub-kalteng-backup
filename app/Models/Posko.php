<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\PoskoFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Titik posko terpadu milik satu kabupaten/kota. Entitas sendiri, bukan Simpul (ADR 0003). Dinonaktifkan, tidak dihapus. */
#[UseFactory(PoskoFactory::class)]
class Posko extends Model
{
    use HasFactory;

    protected $table = 'poskos';

    protected $fillable = ['nama', 'kabupaten_kota_id', 'keterangan_lokasi', 'latitude', 'longitude', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function kabupatenKota(): BelongsTo
    {
        return $this->belongsTo(KabupatenKota::class);
    }

    public function masaOperasionals(): HasMany
    {
        return $this->hasMany(MasaOperasional::class)->orderBy('tanggal_mulai');
    }

    /** Masa yang sedang berjalan pada $hari, atau bila tidak ada, yang berikutnya. Null bila semuanya sudah lewat. */
    public function masaBerjalanAtauBerikutnya(CarbonImmutable $hari): ?MasaOperasional
    {
        $tanggal = $hari->format('Y-m-d');

        return $this->masaOperasionals->first(fn (MasaOperasional $m) => $m->tanggal_selesai->format('Y-m-d') >= $tanggal);
    }
}
