<?php

namespace App\Models;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use Database\Factories\PerjalananFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UseFactory(PerjalananFactory::class)]
class Perjalanan extends Model
{
    use HasFactory;

    protected $table = 'perjalanans';

    protected $fillable = [
        'arah', 'rute', 'kendaraan', 'waktu', 'penumpang', 'kargo_kg',
        'status', 'menit_delay', 'tujuan_divert',
    ];

    protected function casts(): array
    {
        return [
            'arah' => Arah::class,
            'status' => StatusOperasional::class,
            'penumpang' => 'integer',
            'kargo_kg' => 'integer',
            'menit_delay' => 'integer',
        ];
    }

    public function laporanHarian(): BelongsTo
    {
        return $this->belongsTo(LaporanHarian::class);
    }
}
