<?php

namespace App\Models;

use App\Enums\Moda;
use Database\Factories\SimpulFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UseFactory(SimpulFactory::class)]
class Simpul extends Model
{
    use HasFactory;

    protected $table = 'simpuls';

    protected $fillable = ['nama', 'moda', 'kabupaten_kota', 'is_active'];

    protected function casts(): array
    {
        return [
            'moda' => Moda::class,
            'is_active' => 'boolean',
        ];
    }

    public function operators(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
