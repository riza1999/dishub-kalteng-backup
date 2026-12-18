<?php

namespace App\Models;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use App\Models\Concerns\MemilikiDokumentasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanHarian extends Model
{
    use MemilikiDokumentasi;

    protected $table = 'laporan_harians';

    protected $fillable = ['simpul_id', 'tanggal', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date:Y-m-d', 'diubah_pada' => 'datetime', 'tanpa_perjalanan' => 'boolean'];
    }

    /** Sudah melapor: memuat minimal satu Perjalanan, atau dinyatakan operator tanpa keberangkatan dan kedatangan. */
    public function scopeMelapor(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q->where('tanpa_perjalanan', true)->orWhereHas('perjalanans'));
    }

    public function simpul(): BelongsTo
    {
        return $this->belongsTo(Simpul::class);
    }

    public function perjalanans(): HasMany
    {
        return $this->hasMany(Perjalanan::class);
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }

    /** Catat siapa dan kapan terakhir mengubah laporan (termasuk perubahan Perjalanan). */
    public function tandaiDiubah(User $user): void
    {
        $this->forceFill(['diubah_oleh' => $user->id, 'diubah_pada' => now()])->save();
    }

    /**
     * Ringkasan berjalan. Armada mencakup Cancel dan Divert.
     *
     * @return array{armada: int, penumpang: array<string, int>, kargo: array<string, int>, status: array<string, int>}
     */
    public function ringkasan(): array
    {
        $perjalanans = $this->perjalanans()->get();
        $ringkasan = ['armada' => $perjalanans->count(), 'penumpang' => [], 'kargo' => [], 'status' => []];

        foreach (Arah::cases() as $arah) {
            $sub = $perjalanans->where('arah', $arah);
            $ringkasan['penumpang'][$arah->value] = (int) $sub->sum('penumpang');
            $ringkasan['kargo'][$arah->value] = (int) $sub->sum('kargo_kg');
        }
        foreach (StatusOperasional::cases() as $status) {
            $ringkasan['status'][$status->value] = $perjalanans->where('status', $status)->count();
        }

        return $ringkasan;
    }
}
