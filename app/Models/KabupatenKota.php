<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Daftar baku kabupaten/kota (tidak diubah dari aplikasi). */
class KabupatenKota extends Model
{
    public $timestamps = false;

    protected $table = 'kabupaten_kotas';

    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class);
    }
}
