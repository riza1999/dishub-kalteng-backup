<?php

namespace App\Models;

use Database\Factories\InstansiFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Entri daftar baku lembaga yang menempatkan Personil di Posko. Dinonaktifkan, tidak dihapus. */
#[UseFactory(InstansiFactory::class)]
class Instansi extends Model
{
    use HasFactory;

    protected $table = 'instansis';

    protected $fillable = ['nama', 'urutan', 'is_active'];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
