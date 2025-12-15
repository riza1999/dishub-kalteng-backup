<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileOrganization extends Model
{
    protected $fillable = [
        'section', 'title', 'description', 'image', 'order', 'is_active',
    ];
}
