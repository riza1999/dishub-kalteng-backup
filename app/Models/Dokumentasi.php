<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

/** Foto yang dilampirkan ke Laporan Harian, Laporan Posko, atau Kejadian Menonjol. Berkas ada di disk public. */
class Dokumentasi extends Model
{
    public const MAKS_PER_INDUK = 5;

    protected $table = 'dokumentasis';

    protected $fillable = ['path', 'diunggah_oleh'];

    public function dokumentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    /** Bentuk untuk halaman input; bisa_hapus: pengunggah atau Admin Pelaporan/superadmin. */
    public function untuk(User $user): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url(),
            'bisa_hapus' => $user->hasAnyRole(['admin-pelaporan', 'superadmin']) || $this->diunggah_oleh === $user->id,
        ];
    }

    /** Hapus baris sekaligus berkasnya. */
    public function hapusBerkas(): void
    {
        Storage::disk('public')->delete($this->path);
        $this->delete();
    }
}
