<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Jumlah Personil satu Instansi pada satu Laporan Posko. */
class LaporanPoskoPersonil extends Model
{
    protected $table = 'laporan_posko_personils';

    protected $fillable = ['laporan_posko_id', 'instansi_id', 'jumlah'];

    public function instansi(): BelongsTo
    {
        return $this->belongsTo(Instansi::class);
    }
}
