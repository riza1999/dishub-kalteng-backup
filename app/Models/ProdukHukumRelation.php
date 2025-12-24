<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukHukumRelation extends Model
{
    protected $fillable = [
        'produk_hukum_id',
        'produk_hukum_ref_id',
        'jenis_relasi',
        'catatan'
    ];

     public function dokumenAsal()
    {
        return $this->belongsTo(
            ProdukHukum::class,
            'produk_hukum_id'
        );
    }

     public function dokumenRujukan()
    {
        return $this->belongsTo(
            ProdukHukum::class,
            'produk_hukum_ref_id'
        );
    }

     /**
     * Label status jika dilihat dari dokumen LAMA
     */
    public function labelMasuk(): string
    {
        return match ($this->jenis_relasi) {
            'diubah_oleh' => 'Dirubah',
            'dicabut_oleh' => 'Dicabut',
            default => '-',
        };
    }

    /**
     * Label status jika dilihat dari dokumen BARU
     */
    public function labelKeluar(): string
    {
        return match ($this->jenis_relasi) {
            'diubah_oleh' => 'Merubah',
            'dicabut_oleh' => 'Mencabut',
            default => '-',
        };
    }

    public function isDiubah(): bool
    {
        return $this->jenis_relasi === 'diubah_oleh';
    }

    public function isDicabut(): bool
    {
        return $this->jenis_relasi === 'dicabut_oleh';
    }
}
