<?php

namespace App\Models;

use App\Support\UrlRtsp;
use Database\Factories\CctvFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Kamera pemantau lalu lintas. Dinonaktifkan, tidak dihapus. URL berkredensial tidak boleh keluar dari server. */
#[UseFactory(CctvFactory::class)]
class Cctv extends Model
{
    use HasFactory;

    protected $table = 'cctvs';

    protected $fillable = ['nama', 'latitude', 'longitude', 'url_sub', 'transcode_h264', 'urutan', 'is_active'];

    protected $hidden = ['url_sub'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'url_sub' => 'encrypted',
            'transcode_h264' => 'boolean',
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Nama path di relay untuk Sub Stream. */
    public function pathSub(): string
    {
        return 'cctv-'.$this->id;
    }

    /** Host dan path Sub Stream tanpa user dan password, aman dikirim ke browser. */
    protected function ringkasan(): Attribute
    {
        return Attribute::get(fn () => UrlRtsp::ringkas($this->url_sub));
    }
}
