<?php

namespace App\Http\Requests\Pelaporan;

use App\Models\Provinsi;
use Illuminate\Validation\Rule;

/** Pembuatan akun Operator Posko: akun biasa ditambah satu kabupaten/kota di Kalimantan Tengah. */
class AkunPoskoRequest extends AkunRequest
{
    public function rules(): array
    {
        return [...parent::rules(), 'kabupaten_kota_id' => self::aturanKabupatenKota()];
    }

    public function attributes(): array
    {
        return [...parent::attributes(), 'kabupaten_kota_id' => 'kabupaten/kota'];
    }

    /** Kabupaten/kota harus dari daftar baku dan berada di Kalimantan Tengah. */
    public static function aturanKabupatenKota(): array
    {
        return ['required', 'integer', Rule::exists('kabupaten_kotas', 'id')
            ->whereIn('provinsi_id', Provinsi::where('nama', 'Kalimantan Tengah')->select('id'))];
    }
}
