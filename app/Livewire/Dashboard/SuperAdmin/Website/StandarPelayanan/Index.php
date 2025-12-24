<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\StandarPelayanan;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\StandarPelayanan;
use Illuminate\Support\Facades\Storage;
class Index extends Component
{
    use WithFileUploads;

    public $judul;
    public $konten;
    public $file_pdf;

    public ?StandarPelayanan $standar = null;
    public int $fileKey = 0;

    public function mount()
    {
        $this->standar = StandarPelayanan::first();

        if ($this->standar) {
            $this->judul  = $this->standar->judul;
            $this->konten = $this->standar->konten;
        }
    }

    protected function rules()
    {
        return [
            'judul' => 'nullable|string|max:255',
            'konten' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:5120',
        ];
    }

    protected function messages()
    {
        return [
            'file_pdf.mimes' => 'File harus PDF',
            'file_pdf.max'   => 'Ukuran maksimal 5MB',
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'judul'  => $this->judul,
            'konten' => $this->konten,
        ];

        // ⬇️ jika upload file baru
        if ($this->file_pdf) {

            if ($this->standar?->file_pdf) {
                Storage::disk('public')->delete($this->standar->file_pdf);
            }

            $data['file_pdf'] = $this->file_pdf
                ->store('standar-pelayanan', 'public');
        }

        $this->standar = StandarPelayanan::updateOrCreate(
            ['id' => $this->standar?->id],
            $data
        );

        // reset input file
        $this->file_pdf = null;
        $this->fileKey++;
        $this->resetErrorBag();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Standar Pelayanan berhasil disimpan',
        ]);
    }
    public function render()
    {
        return view('livewire.dashboard.super-admin.website.standar-pelayanan.index');
    }
}
