<?php

namespace App\Http\Requests\Pelaporan;

use Illuminate\Foundation\Http\FormRequest;

class KejadianMenonjolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // kepemilikan Simpul dicek di controller
    }

    /** Penanda is_hidden sengaja tidak ada di sini: hanya lewat rute sembunyikan/tampilkan. */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'uraian' => ['required', 'string', 'max:5000'],
            'waktu' => ['nullable', 'date_format:H:i'],
        ];
    }
}
