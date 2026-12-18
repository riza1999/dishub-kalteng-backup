<?php

namespace App\Models;

use Database\Factories\InstansiFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Entri daftar baku lembaga yang menempatkan Personil di Posko. Dinonaktifkan, tidak dihapus. */
#[UseFactory(InstansiFactory::class)]
class Instansi extends Model
{
    use HasFactory;

    protected $table = 'instansis';

    protected $fillable = ['nama', 'urutan', 'is_active'];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Instansi aktif, ditambah yang sudah dinonaktifkan tetapi mencatat Personil lebih dari 0 di laporan ini. */
    public function scopeUntukLaporan(Builder $query, ?LaporanPosko $laporan): Builder
    {
        $tercatat = $laporan?->exists
            ? $laporan->personils()->where('jumlah', '>', 0)->pluck('instansi_id')->all()
            : [];

        return $query->where(fn (Builder $q) => $q->where('is_active', true)->orWhereIn('id', $tercatat))
            ->orderBy('urutan')->orderBy('id');
    }
}
