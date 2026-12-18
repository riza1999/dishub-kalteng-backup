<?php

namespace App\Http\Requests\Pelaporan;

use Illuminate\Foundation\Http\FormRequest;

/** Perubahan nama dan kabupaten/kota akun Operator Posko. Username dan password tidak diubah di sini. */
class UbahOperatorPoskoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'kabupaten_kota_id' => AkunPoskoRequest::aturanKabupatenKota(),
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'kabupaten_kota_id' => 'kabupaten/kota'];
    }
}
