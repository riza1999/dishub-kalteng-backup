<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi Gambar
    public function images()
    {
        return $this->hasMany(GalleryImage::class)->orderBy('order');
    }

    // Otomatis hapus gambar saat galeri dihapus
    protected static function booted()
    {
        // 🔴 Hapus gambar saat galeri dihapus
        static::deleting(function ($gallery) {
            foreach ($gallery->images as $image) {
                if (Storage::disk('public')->exists($image->file)) {
                    Storage::disk('public')->delete($image->file);
                }
                $image->delete();
            }
        });

        // 🟢 Auto generate slug kalau belum ada
        static::creating(function ($gallery) {
            if (empty($gallery->slug)) {
                $slug = Str::slug($gallery->title);
                $originalSlug = $slug;
                $counter = 1;
                while (self::where('slug', $slug)->exists()) {
                    $slug = "{$originalSlug}-{$counter}";
                    $counter++;
                }
                $gallery->slug = $slug;
            }
        });
    }

    // Untuk Tampil Thumbnail dari Relasi Gambar
    public function getThumbnailAttribute()
    {
        return $this->images()->first()?->file;
    }
}
