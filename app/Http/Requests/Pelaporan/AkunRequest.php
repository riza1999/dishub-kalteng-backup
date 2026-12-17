<?php

namespace App\Http\Requests\Pelaporan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Pembuatan akun Operator Simpul atau Admin Pelaporan (tanpa email). */
class AkunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'regex:/^[A-Za-z0-9._-]+$/','max:50', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama'];
    }
}
