<?php

namespace App\Models;

use App\Enums\KondisiCuaca;
use App\Models\Concerns\MemilikiDokumentasi;
use App\Enums\KondisiLaluLintas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Laporan satu Posko untuk satu tanggal. Dianggap masuk begitu Kondisi Lalu Lintas dan Kondisi Cuaca terisi. */
class LaporanPosko extends Model
{
    use MemilikiDokumentasi;

    protected $table = 'laporan_poskos';

    protected $fillable = [
        'posko_id', 'tanggal', 'kondisi_lalu_lintas', 'kondisi_cuaca', 'pengunjung_posko',
        'pelayanan_kesehatan', 'pelayanan_informasi', 'penggunaan_rest_area', 'catatan_petugas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'kondisi_lalu_lintas' => KondisiLaluLintas::class,
            'kondisi_cuaca' => KondisiCuaca::class,
            'diubah_pada' => 'datetime',
        ];
    }

    public function scopeMelapor(Builder $query): Builder
    {
        return $query->whereNotNull('kondisi_lalu_lintas')->whereNotNull('kondisi_cuaca');
    }

    public function posko(): BelongsTo
    {
        return $this->belongsTo(Posko::class);
    }

    public function personils(): HasMany
    {
        return $this->hasMany(LaporanPoskoPersonil::class);
    }

    /** Catat siapa dan kapan laporan ini terakhir disentuh. */
    public function tandaiDiubah(User $user): void
    {
        $this->forceFill(['diubah_oleh' => $user->id, 'diubah_pada' => now()])->save();
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}
