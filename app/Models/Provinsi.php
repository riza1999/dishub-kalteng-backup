<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Daftar baku provinsi (tidak diubah dari aplikasi). */
class Provinsi extends Model
{
    public $timestamps = false;

    protected $table = 'provinsis';

    public function kabupatenKotas(): HasMany
    {
        return $this->hasMany(KabupatenKota::class);
    }
}
