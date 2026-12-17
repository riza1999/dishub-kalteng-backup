<?php

namespace App\Models\Concerns;

use App\Models\Dokumentasi;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait MemilikiDokumentasi
{
    public function dokumentasis(): MorphMany
    {
        return $this->morphMany(Dokumentasi::class, 'dokumentable')->orderBy('id');
    }
}
