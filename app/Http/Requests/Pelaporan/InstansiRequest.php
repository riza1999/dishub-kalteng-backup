<?php

namespace App\Http\Requests\Pelaporan;

use App\Models\Instansi;
use Illuminate\Foundation\Http\FormRequest;

class InstansiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        $instansi = $this->route('instansi');

        return [
            'nama' => [
                'required', 'string', 'max:255',
                function (string $attribute, mixed $value, \Closure $fail) use ($instansi) {
                    $ada = Instansi::whereRaw('LOWER(nama) = ?', [mb_strtolower(trim((string) $value))])
                        ->when($instansi instanceof Instansi, fn ($q) => $q->where('id', '!=', $instansi->id))
                        ->exists();
                    if ($ada) {
                        $fail('Nama sudah dipakai Instansi lain.');
                    }
                },
            ],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    public function attributes(): array
    {
        return ['nama' => 'nama', 'urutan' => 'urutan tampil'];
    }
}
