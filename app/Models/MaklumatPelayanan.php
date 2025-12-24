<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaklumatPelayanan extends Model
{
    protected $table = 'maklumat_pelayanan';

    protected $fillable = [
        'judul',
        'isi',
        'is_active',
    ];
}
