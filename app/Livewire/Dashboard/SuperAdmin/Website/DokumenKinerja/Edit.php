<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\DokumenKinerja;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\DokumenKinerja;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    use WithFileUploads;

    public DokumenKinerja $dokumen;

    // FORM
    public $judul;
    public $tahun;
    public $jenis;
    public $file_pdf; // optional (file baru)

    public int $fileKey = 0;

    /**
     * Mount (pakai encrypted_id)
     */
    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);

        $this->dokumen = DokumenKinerja::findOrFail($id);

        // isi form dari data lama
        $this->judul = $this->dokumen->judul;
        $this->tahun = $this->dokumen->tahun;
        $this->jenis = $this->dokumen->jenis;
    }

    /**
     * Validasi
     */
    protected function rules()
    {
        return [
            'judul' => [
                'required',
                'string',
                'max:255',
                Rule::unique('dokumen_kinerja', 'judul')
                    ->ignore($this->dokumen->id),
            ],
            'tahun' => 'required|digits:4',
            'jenis' => 'nullable|string|max:100',
            'file_pdf' => 'nullable|file|mimes:pdf|max:3072',
        ];
    }

    protected function messages()
    {
        return [
            'judul.required' => 'Judul wajib diisi',
            'judul.unique'   => 'Judul sudah digunakan',
            'tahun.required' => 'Tahun wajib diisi',
            'tahun.digits'   => 'Tahun harus 4 digit (contoh: 2024)',
            'file_pdf.mimes' => 'File harus PDF',
            'file_pdf.max'   => 'Ukuran maksimal 3MB',
        ];
    }

    /**
     * Update data
     */
    public function save()
    {
        $this->validate();

        $data = [
            'judul' => $this->judul,
            'tahun' => $this->tahun,
            'jenis' => $this->jenis,
        ];

        // kalau upload file baru
        if ($this->file_pdf) {

            // hapus file lama
            if ($this->dokumen->file_pdf) {
                Storage::disk('public')->delete($this->dokumen->file_pdf);
            }

            // simpan file baru
            $data['file_pdf'] = $this->file_pdf
                ->store('dokumen-kinerja', 'public');
        }

        $this->dokumen->update($data);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Dokumen kinerja berhasil diperbarui',
        ]);

        return redirect()->route('superadmin.dokumenkinerja.index');
    }

    public function render()
    {
        return view(
            'livewire.dashboard.super-admin.website.dokumen-kinerja.edit'
        );
    }
}
