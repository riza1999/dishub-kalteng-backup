<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\Moda;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpulRequest extends FormRequest
{
    /** Kotak batas Kalimantan Tengah, dibulatkan sedikit ke luar. */
    public const LINTANG = [-3.6, 0.8];

    public const BUJUR = [110.7, 115.9];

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
            // Titik Lokasi boleh kosong; bila diisi harus berpasangan dan di dalam kotak batas Kalimantan Tengah.
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:'.self::LINTANG[0].','.self::LINTANG[1]],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:'.self::BUJUR[0].','.self::BUJUR[1]],
        ];
    }

    public function attributes(): array
    {
        return ['nama' => 'nama', 'moda' => 'moda', 'kabupaten_kota_id' => 'kabupaten/kota', 'tempat_id' => 'tempat', 'latitude' => 'lintang', 'longitude' => 'bujur'];
    }

    public function messages(): array
    {
        return [
            'latitude.between' => 'Lintang di luar Kalimantan Tengah. Periksa tanda minus pada lintang.',
            'longitude.between' => 'Bujur di luar Kalimantan Tengah. Periksa apakah lintang dan bujur tertukar.',
            'latitude.required_with' => 'Isi lintang juga, atau kosongkan keduanya.',
            'longitude.required_with' => 'Isi bujur juga, atau kosongkan keduanya.',
        ];
    }
}
