<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerjalananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // kepemilikan Simpul dicek di controller
    }

    public function rules(): array
    {
        return [
            'arah' => ['required', Rule::enum(Arah::class)],
            'rute' => ['required', 'string', 'max:255'],
            'kendaraan' => ['nullable', 'string', 'max:255'],
            'waktu' => ['nullable', 'date_format:H:i'],
            'penumpang' => ['required', 'integer', 'min:0', 'max:4000000000'],
            'kargo_kg' => ['nullable', 'integer', 'min:0', 'max:4000000000'],
            'status' => ['required', Rule::enum(StatusOperasional::class)],
            'menit_delay' => [Rule::requiredIf($this->input('status') === 'delay'), 'nullable', 'integer', 'min:1', 'max:100000'],
            'tujuan_divert' => ['nullable', 'string', 'max:255'],
        ];
    }

    /** Menit delay hanya berlaku untuk Delay, tujuan hanya untuk Divert. */
    public function dataPerjalanan(): array
    {
        $data = $this->validated();
        $status = $data['status'];
        if ($status !== 'delay') {
            $data['menit_delay'] = null;
        }
        if ($status !== 'divert') {
            $data['tujuan_divert'] = null;
        }

        return $data;
    }

    public function attributes(): array
    {
        return [
            'rute' => 'rute', 'kargo_kg' => 'kargo', 'menit_delay' => 'menit delay',
            'tujuan_divert' => 'tujuan divert', 'penumpang' => 'jumlah penumpang',
        ];
    }
}
