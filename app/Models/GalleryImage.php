<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = [
        'gallery_id',
        'file',
        'embed_url',
        'caption',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    // relasi ke Gallery
    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    // Helper kelas untuk mengambil URL gambar
    public function getFileAttribute($value)
    {
        return $value;
    }
}
