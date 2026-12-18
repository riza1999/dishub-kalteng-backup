<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\KondisiCuaca;
use App\Enums\KondisiLaluLintas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class LaporanPoskoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('kelola', $this->route('posko'));
    }

    public function rules(): array
    {
        $jumlah = ['nullable', 'integer', 'min:0', 'max:1000000'];

        return [
            'kondisi_lalu_lintas' => ['required', Rule::enum(KondisiLaluLintas::class)],
            'kondisi_cuaca' => ['required', Rule::enum(KondisiCuaca::class)],
            'pengunjung_posko' => $jumlah,
            'pelayanan_kesehatan' => $jumlah,
            'pelayanan_informasi' => $jumlah,
            'penggunaan_rest_area' => $jumlah,
            'catatan_petugas' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /** Isian angka yang kosong dihitung 0. */
    public function dataLaporan(): array
    {
        $data = $this->validated();
        foreach (['pengunjung_posko', 'pelayanan_kesehatan', 'pelayanan_informasi', 'penggunaan_rest_area'] as $k) {
            $data[$k] = (int) ($data[$k] ?? 0);
        }

        return $data;
    }

    public function attributes(): array
    {
        return [
            'kondisi_lalu_lintas' => 'kondisi lalu lintas',
            'kondisi_cuaca' => 'kondisi cuaca',
            'pengunjung_posko' => 'pengunjung posko',
            'pelayanan_kesehatan' => 'pelayanan kesehatan',
            'pelayanan_informasi' => 'pelayanan informasi',
            'penggunaan_rest_area' => 'penggunaan rest area',
            'catatan_petugas' => 'catatan petugas',
        ];
    }
}
