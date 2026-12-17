<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\Arah;
use App\Models\JadwalRutin;
use App\Models\Simpul;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class JadwalRutinRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Dicek sebelum validasi agar Operator Simpul lain mendapat 403, bukan pesan validasi.
        return Gate::forUser($this->user())->allows('kelola', [JadwalRutin::class, $this->route('simpul')]);
    }

    public function rules(): array
    {
        /** @var Simpul $simpul */
        $simpul = $this->route('simpul');
        // Tempat yang sudah tercatat pada baris ini tetap boleh dipertahankan walau kini nonaktif.
        $jadwal = $this->route('jadwal');
        $lama = $jadwal instanceof JadwalRutin
            ? $jadwal->persinggahans()->pluck('tempats.id')->push($jadwal->tempat_lawan_id)->all()
            : [];
        $tempat = fn () => Rule::exists('tempats', 'id')->where(fn ($q) => $q
            ->where('moda', $simpul->moda->value)
            ->where(fn ($q) => $q->where('is_active', true)->orWhereIn('id', $lama)));

        return [
            'arah' => ['required', Rule::enum(Arah::class)],
            'tempat_lawan_id' => ['required', 'integer', Rule::notIn(array_filter([$simpul->tempat_id])), $tempat()],
            'persinggahan' => ['nullable', 'array', 'max:20'],
            'persinggahan.*' => ['integer', $tempat()],
            'kendaraan' => ['nullable', 'string', 'max:255'],
            'waktu' => ['nullable', 'date_format:H:i'],
            'hari' => ['required', 'array', 'min:1', 'max:7'],
            'hari.*' => ['integer', 'between:1,7', 'distinct'],
        ];
    }

    /** Daftar id Tempat Persinggahan sesuai urutan input. */
    public function persinggahanIds(): array
    {
        return array_map('intval', array_values($this->validated()['persinggahan'] ?? []));
    }

    /** Hari disimpan terurut dari Senin. */
    public function dataJadwal(): array
    {
        $data = $this->safe()->except('persinggahan');
        $hari = array_map('intval', $data['hari']);
        sort($hari);
        $data['hari'] = $hari;

        return $data;
    }

    public function attributes(): array
    {
        return ['tempat_lawan_id' => 'tempat lawan', 'persinggahan.*' => 'persinggahan', 'hari' => 'hari berlaku', 'hari.*' => 'hari berlaku'];
    }
}
