<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\Moda;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpulRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'moda' => ['required', Rule::enum(Moda::class)],
            'kabupaten_kota' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['nama' => 'nama', 'moda' => 'moda', 'kabupaten_kota' => 'kabupaten/kota'];
    }
}
