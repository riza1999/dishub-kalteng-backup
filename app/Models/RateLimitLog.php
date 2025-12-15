<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateLimitLog extends Model
{
    protected $fillable = [
        'ip', 'type', 'user_agent', 'blocked_until', 'is_manual', 'note',
    ];

    protected $casts = [
        'blocked_until' => 'datetime',
        'is_manual' => 'boolean',
    ];

    public function scopeBlocked($query)
    {
        return $query->whereNotNull('blocked_until')
                     ->where('blocked_until', '>', now());
    }

    public function getStatusAttribute()
    {
        if ($this->blocked_until && $this->blocked_until->isFuture()) {
            return '⛔ Diblokir hingga ' . $this->blocked_until->format('H:i:s');
        }
        return '✅ Aktif';
    }

    public function getRemainingTimeAttribute()
    {
        return $this->blocked_until
            ? $this->blocked_until->diffInMinutes(now(), false)
            : null;
    }
}
