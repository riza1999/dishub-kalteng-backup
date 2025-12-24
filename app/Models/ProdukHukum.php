<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukHukum extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'nomor_peraturan',
        'tahun_terbit',
        'tanggal_penetapan',
        'bentuk_peraturan',
        'file_pdf',
        'file_abstrak',
        'is_active',
    ];

     public function getRouteKeyName()
    {
        return 'slug';
    }

    public function relasiKeluar()
    {
        return $this->hasMany(
            ProdukHukumRelation::class,
            'produk_hukum_id'
        );
    }

     public function relasiMasuk()
    {
        return $this->hasMany(
            ProdukHukumRelation::class,
            'produk_hukum_ref_id'
        );
    }

    public function statusBadge(): array
{
    if ($this->relasiMasuk->isEmpty()) {
        return [
            'label' => 'Aktif',
            'color' => 'green',
        ];
    }

    if ($this->relasiMasuk->where('jenis_relasi', 'dicabut_oleh')->count()) {
        return [
            'label' => 'Dicabut',
            'color' => 'red',
        ];
    }

    if ($this->relasiMasuk->where('jenis_relasi', 'diubah_oleh')->count()) {
        return [
            'label' => 'Diubah',
            'color' => 'yellow',
        ];
    }

    return [
        'label' => 'Tidak Aktif',
        'color' => 'gray',
    ];
}
}
