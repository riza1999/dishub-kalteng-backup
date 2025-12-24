<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\DokumenPrestasi;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\DokumenPrestasi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    use WithFileUploads;

    public DokumenPrestasi $dokumen;

    // FORM
    public $judul;
    public $tahun;
    public $tingkat;
    public $file_pdf; // file baru (opsional)

    /**
     * Mount data awal
     */
    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);

        $this->dokumen = DokumenPrestasi::findOrFail($id);

        // isi form dari data lama
        $this->judul = $this->dokumen->judul;
        $this->tahun = $this->dokumen->tahun;
        $this->tingkat = $this->dokumen->tingkat;
    }

    /**
     * Validasi EDIT
     */
    protected function rules()
    {
        return [
            'judul' => [
                'required',
                'string',
                'max:255',
                Rule::unique('dokumen_prestasi', 'judul')
                    ->ignore($this->dokumen->id),
            ],
            'tahun' => 'required|digits:4',
            'tingkat' => 'nullable|string|max:100',

            // FILE OPSIONAL (PDF / GAMBAR)
            'file_pdf' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'mimetypes:application/pdf,image/jpeg,image/png,image/webp',
                'max:3072', // 3MB
            ],
        ];
    }

    protected function messages()
    {
        return [
            'judul.required' => 'Judul wajib diisi',
            'judul.unique'   => 'Judul sudah digunakan',
            'judul.max'      => 'Judul maksimal 255 karakter',

            'tingkat.max'      => 'Judul maksimal 100 karakter',

            'tahun.required' => 'Tahun wajib diisi',
            'tahun.digits'   => 'Tahun harus 4 digit (contoh: 2024)',

            'file_pdf.mimes'      => 'File harus PDF atau gambar',
            'file_pdf.mimetypes' => 'Tipe file tidak didukung',
            'file_pdf.max'       => 'Ukuran file maksimal 3MB',
        ];
    }

    /**
     * Simpan perubahan
     */
    public function save()
    {
        $this->validate();

        $data = [
            'judul' => $this->judul,
            'tahun' => $this->tahun,
            'tingkat' => $this->tingkat,
        ];

        // 🔁 kalau upload file baru
        if ($this->file_pdf) {

            // hapus file lama
            if ($this->dokumen->file_pdf) {
                Storage::disk('public')->delete($this->dokumen->file_pdf);
            }

            // simpan file baru
            $data['file_pdf'] = $this->file_pdf
                ->store('dokumen-prestasi', 'public');
        }
        // ❗ kalau file_pdf NULL → otomatis pakai file lama

        $this->dokumen->update($data);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Dokumen prestasi berhasil diperbarui',
        ]);

        return redirect()->route('superadmin.dokumenprestasi.index');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.dokumen-prestasi.edit');
    }
}
