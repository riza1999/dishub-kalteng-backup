<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPrestasi extends Model
{
    protected $table = 'dokumen_prestasi';

    protected $fillable = [
        'judul',
        'tahun',
        'tingkat',
        'file_pdf',
        'is_active',
    ];
}
