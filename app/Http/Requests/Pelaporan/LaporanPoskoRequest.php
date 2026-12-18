<?php

namespace App\Http\Requests\Pelaporan;

use App\Enums\KondisiCuaca;
use App\Enums\KondisiLaluLintas;
use App\Http\Controllers\Pelaporan\LaporanHarianController;
use App\Models\Instansi;
use App\Models\LaporanPosko;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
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
            'personil' => ['nullable', 'array'],
            'personil.*' => $jumlah,
        ];
    }

    /** Personil hanya boleh diisi untuk Instansi yang tampil di form laporan ini. */
    public function after(): array
    {
        return [function (Validator $validator) {
            $laporan = LaporanPosko::where('posko_id', $this->route('posko')->id)
                ->where('tanggal', LaporanHarianController::parseTanggal($this->route('tanggal'))->toDateString())
                ->first();
            $boleh = Instansi::untukLaporan($laporan)->pluck('id')->map(fn ($id) => (string) $id)->all();
            foreach (array_keys($this->input('personil', [])) as $id) {
                if (! in_array((string) $id, $boleh, true)) {
                    $validator->errors()->add("personil.{$id}", 'Instansi tidak dikenal atau sudah dinonaktifkan.');
                }
            }
        }];
    }

    /** @return array<int, int> instansi_id => jumlah */
    public function dataPersonil(): array
    {
        return collect($this->validated()['personil'] ?? [])->mapWithKeys(fn ($n, $id) => [(int) $id => (int) ($n ?? 0)])->all();
    }

    /** Isian angka yang kosong dihitung 0. */
    public function dataLaporan(): array
    {
        $data = collect($this->validated())->except('personil')->all();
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
