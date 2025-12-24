<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class DokumenKinerja extends Model
{
    protected $table = 'dokumen_kinerja';

    protected $fillable = [
        'judul',
        'slug',
        'tahun',
        'jenis',
        'file_pdf',
        'is_published',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->slug = Str::slug($model->judul);
        });

        static::updating(function ($model) {
            $model->slug = Str::slug($model->judul);
        });
    }
}
