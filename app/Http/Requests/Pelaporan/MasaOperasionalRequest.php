<?php

namespace App\Http\Requests\Pelaporan;

use App\Models\MasaOperasional;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class MasaOperasionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('kelola', $this->route('posko'));
    }

    public function rules(): array
    {
        return [
            'tanggal_mulai' => ['required', 'date_format:Y-m-d', $this->tidakTumpangTindih(...)],
            'tanggal_selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
        ];
    }

    /** Tolak rentang yang beririsan (termasuk bersentuhan di satu hari) dengan Masa Operasional lain di Posko yang sama. */
    private function tidakTumpangTindih(string $attribute, mixed $value, \Closure $fail): void
    {
        $mulai = $this->input('tanggal_mulai');
        $selesai = $this->input('tanggal_selesai');
        if (! is_string($mulai) || ! is_string($selesai) || $selesai < $mulai) {
            return; // aturan lain yang melapor
        }

        $bentrok = MasaOperasional::where('posko_id', $this->route('posko')->id)
            ->when($this->route('masaOperasional'), fn ($q, $masa) => $q->whereKeyNot($masa->id))
            ->where('tanggal_mulai', '<=', $selesai)
            ->where('tanggal_selesai', '>=', $mulai)
            ->orderBy('tanggal_mulai')->first();

        if ($bentrok) {
            $fail("Tumpang-tindih dengan Masa Operasional {$bentrok->rentangTeks()}. Pilih tanggal di luar rentang itu.");
        }
    }

    public function attributes(): array
    {
        return ['tanggal_mulai' => 'tanggal mulai', 'tanggal_selesai' => 'tanggal selesai'];
    }
}
