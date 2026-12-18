<?php

namespace App\Models;

use App\Enums\Moda;
use Database\Factories\SimpulFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

#[UseFactory(SimpulFactory::class)]
class Simpul extends Model
{
    use HasFactory;

    protected $table = 'simpuls';

    protected $fillable = ['nama', 'moda', 'kabupaten_kota_id', 'tempat_id', 'latitude', 'longitude', 'is_active'];

    protected function casts(): array
    {
        return [
            'moda' => Moda::class,
            'is_active' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function kabupatenKota(): BelongsTo
    {
        return $this->belongsTo(KabupatenKota::class);
    }

    public function tempat(): BelongsTo
    {
        return $this->belongsTo(Tempat::class);
    }

    /** Provinsi diturunkan dari kabupaten/kota, tidak disimpan terpisah. */
    public function provinsi(): HasOneThrough
    {
        return $this->hasOneThrough(Provinsi::class, KabupatenKota::class, 'id', 'id', 'kabupaten_kota_id', 'provinsi_id');
    }

    public function jadwalRutins(): HasMany
    {
        return $this->hasMany(JadwalRutin::class);
    }

    public function operators(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
