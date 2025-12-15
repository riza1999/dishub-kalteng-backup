<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class ContactInfo extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'address',
        'map',
        'web',
        'phone',
        'email',
        'open_days',
        'open_hours',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
