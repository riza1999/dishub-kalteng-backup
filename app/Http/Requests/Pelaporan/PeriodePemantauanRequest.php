<?php

namespace App\Http\Requests\Pelaporan;

use App\Models\PeriodePemantauan;
use Illuminate\Foundation\Http\FormRequest;

class PeriodePemantauanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
            'hari_h' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai', 'before_or_equal:tanggal_selesai'],
            'periode_pembanding_id' => ['nullable', 'integer', 'exists:periode_pemantauans,id', function (string $attribute, mixed $value, \Closure $fail) {
                $pembanding = $value ? PeriodePemantauan::find($value) : null;
                $mulai = $this->input('tanggal_mulai');
                $diri = $this->route('periode');
                if (! $pembanding || ! is_string($mulai)) {
                    return;
                }
                if ($diri && $pembanding->id === $diri->id) {
                    $fail('Periode Pembanding tidak boleh Periode itu sendiri.');
                } elseif ($pembanding->tanggal_selesai->format('Y-m-d') >= $mulai) {
                    $fail('Periode Pembanding harus berakhir sebelum Periode ini dimulai.');
                }
            }],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama',
            'tanggal_mulai' => 'tanggal mulai',
            'tanggal_selesai' => 'tanggal selesai',
            'hari_h' => 'Hari-H',
            'periode_pembanding_id' => 'Periode Pembanding',
        ];
    }
}
