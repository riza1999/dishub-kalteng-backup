<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'images',
        'tags',
        'order',
        'is_active',
        'is_slider',
        'is_pinned',
    ];

    protected $casts = [
        'images' => 'array',
        'tags'   => 'array',
        'order' => 'integer',
        'is_active' => 'boolean',
        'is_slider' => 'boolean',
        'is_pinned' => 'boolean',
    ];

    // Untuk Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope untuk query
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSlider($query)
    {
        return $query->where('is_slider', true);
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function getImageUrlAttribute()
    {
        if ($this->images && count($this->images) > 0) {
            return asset('storage/' . $this->images[0]);
        }
        return asset('images/default.jpg');
    }

    public function getIsBreakingAttribute(): bool
    {
        return $this->created_at && $this->created_at->diffInDays(now()) <= 7;
    }

    // Generate auto slug dari title

    public static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $baseSlug = Str::slug($blog->title);
            $slug = $baseSlug;
            $count = 1;

            // cek duplikat slug
            while (Blog::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }

            $blog->slug = $slug;
        });

        static::updating(function ($blog) {
            if ($blog->isDirty('title')) {
                $baseSlug = Str::slug($blog->title);
                $slug = $baseSlug;
                $count = 1;

                while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                    $slug = $baseSlug . '-' . $count;
                    $count++;
                }
                $blog->slug = $slug;
            }
        });
    }
}
