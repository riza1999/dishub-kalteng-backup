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

    protected $fillable = ['nama', 'latitude', 'longitude', 'url_sub', 'url_main', 'transcode_h264', 'urutan', 'is_active'];

    protected $hidden = ['url_sub', 'url_main'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'url_sub' => 'encrypted',
            'url_main' => 'encrypted',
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

    /** Nama path di relay untuk Main Stream. */
    public function pathMain(): string
    {
        return $this->pathSub().'-main';
    }

    /** Host dan path Main Stream tanpa user dan password; null bila tidak ada Main Stream. */
    protected function ringkasanMain(): Attribute
    {
        return Attribute::get(fn () => $this->url_main ? UrlRtsp::ringkas($this->url_main) : null);
    }

    /** Host dan path Sub Stream tanpa user dan password, aman dikirim ke browser. */
    protected function ringkasan(): Attribute
    {
        return Attribute::get(fn () => UrlRtsp::ringkas($this->url_sub));
    }
}
