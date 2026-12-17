<?php

namespace App\Models;

use App\Models\Concerns\MemilikiDokumentasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KejadianMenonjol extends Model
{
    use MemilikiDokumentasi;

    protected $table = 'kejadian_menonjols';

    /** is_hidden sengaja tidak mass-assignable: hanya Admin Pelaporan/superadmin yang mengubahnya. */
    protected $fillable = ['simpul_id', 'tanggal', 'waktu', 'judul', 'uraian', 'diubah_oleh'];

    protected function casts(): array
    {
        return ['tanggal' => 'date:Y-m-d', 'is_hidden' => 'boolean'];
    }

    public function simpul(): BelongsTo
    {
        return $this->belongsTo(Simpul::class);
    }
}
