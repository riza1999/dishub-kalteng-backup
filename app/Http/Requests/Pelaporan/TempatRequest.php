<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\Moda;
use App\Models\Tempat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TempatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        $tempat = $this->route('tempat');

        return [
            // Kode hanya unik dalam satu Moda.
            'kode' => [
                'required', 'string', 'max:50',
                Rule::unique(Tempat::class, 'kode')
                    ->where('moda', $this->input('moda'))
                    ->ignore($tempat instanceof Tempat ? $tempat->id : null),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'moda' => ['required', Rule::enum(Moda::class)],
            'kabupaten_kota_id' => ['required', 'integer', Rule::exists('kabupaten_kotas', 'id')],
        ];
    }

    public function attributes(): array
    {
        return ['kode' => 'kode', 'nama' => 'nama', 'moda' => 'moda', 'kabupaten_kota_id' => 'kabupaten/kota'];
    }

    public function messages(): array
    {
        return ['kode.unique' => 'Kode sudah dipakai Tempat lain pada Moda yang sama.'];
    }
}
