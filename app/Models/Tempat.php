<?php

namespace App\Models;

use App\Enums\Moda;
use Database\Factories\TempatFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

/** Entri daftar baku asal dan tujuan perjalanan. Dinonaktifkan, tidak dihapus. */
#[UseFactory(TempatFactory::class)]
class Tempat extends Model
{
    use HasFactory;

    protected $table = 'tempats';

    protected $fillable = ['kode', 'nama', 'moda', 'kabupaten_kota_id', 'is_active'];

    protected function casts(): array
    {
        return [
            'moda' => Moda::class,
            'is_active' => 'boolean',
        ];
    }

    public function kabupatenKota(): BelongsTo
    {
        return $this->belongsTo(KabupatenKota::class);
    }

    /** Provinsi diturunkan dari kabupaten/kota, tidak disimpan terpisah. */
    public function provinsi(): HasOneThrough
    {
        return $this->hasOneThrough(Provinsi::class, KabupatenKota::class, 'id', 'id', 'kabupaten_kota_id', 'provinsi_id');
    }
}
