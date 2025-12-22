<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ProfileDinas extends Model
{

    use HasFactory;
    protected $table = 'profiles_dinas';

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'lhkpn_type',
        'lhkpn_embed_url',
        'lhkpn_pdf_path',
        'detail_type',
        'detail_embed_url',
        'detail_pdf_path',
        'is_active',
        'urutan'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer'
    ];
}
