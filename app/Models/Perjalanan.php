<?php

namespace App\Models;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use Database\Factories\PerjalananFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[UseFactory(PerjalananFactory::class)]
class Perjalanan extends Model
{
    use HasFactory;

    protected $table = 'perjalanans';

    protected $fillable = [
        'arah', 'tempat_lawan_id', 'kendaraan', 'waktu', 'penumpang', 'kargo_kg',
        'status', 'menit_delay', 'tujuan_divert_id',
    ];

    protected static function booted(): void
    {
        // Laporan yang sudah berisi Perjalanan tidak lagi "tanpa perjalanan".
        static::created(fn (Perjalanan $p) => LaporanHarian::whereKey($p->laporan_harian_id)
            ->where('tanpa_perjalanan', true)->update(['tanpa_perjalanan' => false]));
    }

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

    public function tempatLawan(): BelongsTo
    {
        return $this->belongsTo(Tempat::class, 'tempat_lawan_id');
    }

    /** Tujuan Divert; boleh Tempat milik Simpul sendiri (RTB). */
    public function tujuanDivert(): BelongsTo
    {
        return $this->belongsTo(Tempat::class, 'tujuan_divert_id');
    }

    /** Persinggahan menurut urutan input; hanya untuk keterangan. */
    public function persinggahans(): BelongsToMany
    {
        return $this->belongsToMany(Tempat::class, 'persinggahans', 'perjalanan_id', 'tempat_id')
            ->withPivot('urutan')->orderByPivot('urutan');
    }

    /** Ganti seluruh Persinggahan dengan daftar Tempat (urutan = urutan array). */
    public function simpanPersinggahan(array $tempatIds): void
    {
        $this->persinggahans()->detach();
        foreach (array_values($tempatIds) as $urutan => $id) {
            $this->persinggahans()->attach($id, ['urutan' => $urutan]);
        }
    }

    /**
     * Rute sebagai kode: Berangkat SIMPUL-[PERSINGGAHAN…]-LAWAN, Datang LAWAN-[PERSINGGAHAN…]-SIMPUL.
     * Butuh tempatLawan dan persinggahans sudah dimuat.
     */
    public function rute(string $kodeSimpul): string
    {
        $tengah = $this->persinggahans->pluck('kode')->all();
        $lawan = $this->tempatLawan?->kode ?? '–';
        $urut = $this->arah === Arah::Datang
            ? [$lawan, ...$tengah, $kodeSimpul]
            : [$kodeSimpul, ...$tengah, $lawan];

        return implode('-', $urut);
    }
}
