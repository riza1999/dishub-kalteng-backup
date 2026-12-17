<?php

namespace App\Models;

use App\Enums\Arah;
use Database\Factories\JadwalRutinFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Satu baris daftar Perjalanan baku sebuah Simpul beserta hari berlakunya. Tanpa tanggal berlaku. */
#[UseFactory(JadwalRutinFactory::class)]
class JadwalRutin extends Model
{
    use HasFactory;

    protected $table = 'jadwal_rutins';

    protected $fillable = ['arah', 'tempat_lawan_id', 'kendaraan', 'waktu', 'hari'];

    protected function casts(): array
    {
        return [
            'arah' => Arah::class,
            'hari' => 'array',
        ];
    }

    public function simpul(): BelongsTo
    {
        return $this->belongsTo(Simpul::class);
    }

    public function tempatLawan(): BelongsTo
    {
        return $this->belongsTo(Tempat::class, 'tempat_lawan_id');
    }

    /** Persinggahan menurut urutan input; hanya untuk keterangan. */
    public function persinggahans(): BelongsToMany
    {
        return $this->belongsToMany(Tempat::class, 'jadwal_rutin_persinggahans', 'jadwal_rutin_id', 'tempat_id')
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

    /** Rute sebagai kode, sama dengan Perjalanan. Butuh tempatLawan dan persinggahans sudah dimuat. */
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
