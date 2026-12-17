<?php

namespace App\Http\Requests\Pelaporan;

use App\Models\Dokumentasi;
use Illuminate\Foundation\Http\FormRequest;

class DokumentasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // kepemilikan Simpul dicek di controller
    }

    public function rules(): array
    {
        return [
            'foto' => ['required', 'array', 'min:1', 'max:'.Dokumentasi::MAKS_PER_INDUK],
            // Batas sisi 8000 px menjaga memori saat gambar dikompresi.
            'foto.*' => ['file', 'mimes:jpeg,png,webp', 'max:2048', 'dimensions:max_width=8000,max_height=8000'],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Pilih minimal satu foto.',
            'foto.max' => 'Maksimal '.Dokumentasi::MAKS_PER_INDUK.' foto per unggahan.',
            'foto.*.mimes' => 'Berkas harus berupa foto JPG, PNG, atau WebP.',
            'foto.*.max' => 'Ukuran satu foto maksimal 2 MB.',
            'foto.*.dimensions' => 'Dimensi foto terlalu besar (maksimal 8000 px).',
            'foto.*.file' => 'Berkas gagal diunggah.',
        ];
    }
}
