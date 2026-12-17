<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use App\Models\Perjalanan;
use App\Models\Simpul;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerjalananRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Dicek sebelum validasi agar Operator Simpul lain mendapat 403, bukan pesan validasi.
        $user = $this->user();

        return $user->hasAnyRole(['admin-pelaporan', 'superadmin'])
            || ($user->hasRole('operator-simpul') && (int) $user->simpul_id === $this->simpul()->id);
    }

    public function rules(): array
    {
        $simpul = $this->simpul();
        // Tempat yang sudah tercatat pada Perjalanan ini tetap boleh dipertahankan walau kini nonaktif.
        $lama = $this->route('perjalanan') instanceof Perjalanan
            ? $this->route('perjalanan')->persinggahans()->pluck('tempats.id')
                ->push($this->route('perjalanan')->tempat_lawan_id, $this->route('perjalanan')->tujuan_divert_id)->filter()->all()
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
            'penumpang' => ['required', 'integer', 'min:0', 'max:4000000000'],
            'kargo_kg' => ['nullable', 'integer', 'min:0', 'max:4000000000'],
            'status' => ['required', Rule::enum(StatusOperasional::class)],
            'menit_delay' => [Rule::requiredIf($this->input('status') === 'delay'), 'nullable', 'integer', 'min:1', 'max:100000'],
            'tujuan_divert_id' => ['nullable', 'integer', $tempat()],
        ];
    }

    /** Simpul pemilik Perjalanan: dari rute pembuatan, atau dari Laporan Harian saat mengubah. */
    private function simpul(): Simpul
    {
        $simpul = $this->route('simpul');

        return $simpul instanceof Simpul ? $simpul : $this->route('perjalanan')->laporanHarian->simpul;
    }

    /** Daftar id Tempat Persinggahan sesuai urutan input. */
    public function persinggahanIds(): array
    {
        return array_map('intval', array_values($this->validated()['persinggahan'] ?? []));
    }

    /** Menit delay hanya berlaku untuk Delay, tujuan hanya untuk Divert. */
    public function dataPerjalanan(): array
    {
        $data = $this->safe()->except('persinggahan');
        $status = $data['status'];
        if ($status !== 'delay') {
            $data['menit_delay'] = null;
        }
        if ($status !== 'divert') {
            $data['tujuan_divert_id'] = null;
        }

        return $data;
    }

    public function attributes(): array
    {
        return [
            'tempat_lawan_id' => 'tempat lawan', 'persinggahan.*' => 'persinggahan', 'kargo_kg' => 'kargo', 'menit_delay' => 'menit delay',
            'tujuan_divert_id' => 'tujuan divert', 'penumpang' => 'jumlah penumpang',
        ];
    }
}
