<?php

namespace App\Http\Requests\Pelaporan;

use App\Http\Requests\Pelaporan\Concerns\ValidasiTitikLokasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PoskoRequest extends FormRequest
{
    use ValidasiTitikLokasi;

    public function authorize(): bool
    {
        // Posko daerah lain: 403 sebelum validasi. Tambah baru cukup lolos middleware role.
        $posko = $this->route('posko');

        return $posko === null || Gate::allows('kelola', $posko);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'keterangan_lokasi' => ['required', 'string', 'max:255'],
            // Operator Posko tidak mengisi daerah: diambil dari akunnya di validated().
            'kabupaten_kota_id' => [$this->bolehPilihDaerah() ? 'required' : 'nullable', 'integer', Rule::exists('kabupaten_kotas', 'id')
                ->whereIn('provinsi_id', fn ($q) => $q->select('id')->from('provinsis')->where('nama', 'Kalimantan Tengah'))],
            ...$this->aturanTitikLokasi(),
        ];
    }

    /** Data siap simpan; daerah Operator Posko selalu dari akunnya. */
    public function validated($key = null, $default = null): mixed
    {
        $data = parent::validated();
        if (! $this->bolehPilihDaerah()) {
            $data['kabupaten_kota_id'] = $this->user()->kabupaten_kota_id;
        }

        return $key === null ? $data : data_get($data, $key, $default);
    }

    public function bolehPilihDaerah(): bool
    {
        return $this->user()->hasAnyRole(['admin-pelaporan', 'superadmin']);
    }

    public function attributes(): array
    {
        return ['nama' => 'nama', 'keterangan_lokasi' => 'keterangan lokasi', 'kabupaten_kota_id' => 'kabupaten/kota', 'latitude' => 'lintang', 'longitude' => 'bujur'];
    }

    public function messages(): array
    {
        return $this->pesanTitikLokasi();
    }
}
