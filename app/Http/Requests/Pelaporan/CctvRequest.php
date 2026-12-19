<?php

namespace App\Http\Requests\Pelaporan;

use App\Http\Requests\Pelaporan\Concerns\ValidasiTitikLokasi;
use App\Support\UrlRtsp;
use Illuminate\Foundation\Http\FormRequest;

class CctvRequest extends FormRequest
{
    use ValidasiTitikLokasi;

    public function authorize(): bool
    {
        return true; // dijaga middleware role pada route
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'url_sub' => [$this->route('cctv') ? 'nullable' : 'required', 'string', 'max:2000', 'starts_with:rtsp://'],
            'transcode_h264' => ['boolean'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:65535'],
            ...$this->aturanTitikLokasi(wajib: true),
        ];
    }

    /** URL dirapikan sebelum disimpan; kosong (saat Ubah) berarti URL lama dipertahankan. */
    public function validated($key = null, $default = null): mixed
    {
        $data = parent::validated();
        if (filled($data['url_sub'] ?? null)) {
            $data['url_sub'] = UrlRtsp::rapikan($data['url_sub']);
        } else {
            unset($data['url_sub']);
        }

        return $key === null ? $data : data_get($data, $key, $default);
    }

    public function attributes(): array
    {
        return ['nama' => 'nama', 'url_sub' => 'URL Sub Stream', 'urutan' => 'urutan tampil', 'transcode_h264' => 'Transcode ke H.264', 'latitude' => 'lintang', 'longitude' => 'bujur'];
    }

    public function messages(): array
    {
        return [
            ...$this->pesanTitikLokasi(),
            'url_sub.starts_with' => 'URL Sub Stream harus diawali rtsp://.',
        ];
    }
}
