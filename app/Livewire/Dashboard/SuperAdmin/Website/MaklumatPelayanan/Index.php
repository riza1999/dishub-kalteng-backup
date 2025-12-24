<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\MaklumatPelayanan;

use Livewire\Component;
use App\Models\MaklumatPelayanan;
class Index extends Component
{


    public $maklumatId;
    public $judul;
    public $isi;
    public $is_active = true;

    public function mount()
    {
        // ambil maklumat aktif pertama
        $maklumat = MaklumatPelayanan::first();

        if ($maklumat) {
            $this->maklumatId = $maklumat->id;
            $this->judul     = $maklumat->judul;
            $this->isi       = $maklumat->isi;
            $this->is_active = $maklumat->is_active;
        }
    }

    protected function rules()
    {
        return [
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
        ];
    }

    protected function messages()
    {
        return [
            'judul.required' => 'Judul wajib diisi',
            'isi.required'   => 'Isi maklumat wajib diisi',
        ];
    }

    public function save()
    {
        $this->validate();

        MaklumatPelayanan::updateOrCreate(
            ['id' => $this->maklumatId],
            [
                'judul'     => $this->judul,
                'isi'       => $this->isi,
                'is_active' => $this->is_active,
            ]
        );

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Maklumat Pelayanan berhasil disimpan',
        ]);
    }
    public function render()
    {
        return view('livewire.dashboard.super-admin.website.maklumat-pelayanan.index');
    }
}
