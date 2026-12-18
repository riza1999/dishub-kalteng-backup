<?php

namespace App\Http\Requests\Pelaporan;

use Illuminate\Validation\Rule;

/** Pembuatan akun Operator Posko: akun biasa ditambah satu kabupaten/kota dari daftar baku. */
class AkunPoskoRequest extends AkunRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'kabupaten_kota_id' => ['required', 'integer', Rule::exists('kabupaten_kotas', 'id')],
        ];
    }

    public function attributes(): array
    {
        return [...parent::attributes(), 'kabupaten_kota_id' => 'kabupaten/kota'];
    }
}
