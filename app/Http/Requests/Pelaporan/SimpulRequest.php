<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\Moda;
use App\Http\Requests\Pelaporan\Concerns\ValidasiTitikLokasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpulRequest extends FormRequest
{
    use ValidasiTitikLokasi;

    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'moda' => ['required', Rule::enum(Moda::class)],
            'kabupaten_kota_id' => ['required', 'integer', Rule::exists('kabupaten_kotas', 'id')],
            // Setiap Simpul terikat ke tepat satu Tempat dengan Moda yang sama.
            'tempat_id' => ['required', 'integer', Rule::exists('tempats', 'id')->where('moda', $this->input('moda'))],
            ...$this->aturanTitikLokasi(),
        ];
    }

    public function attributes(): array
    {
        return ['nama' => 'nama', 'moda' => 'moda', 'kabupaten_kota_id' => 'kabupaten/kota', 'tempat_id' => 'tempat', 'latitude' => 'lintang', 'longitude' => 'bujur'];
    }

    public function messages(): array
    {
        return $this->pesanTitikLokasi();
    }
}
