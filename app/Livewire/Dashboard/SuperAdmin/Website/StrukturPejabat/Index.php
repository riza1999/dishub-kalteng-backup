<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\StrukturPejabat;

use App\Models\StrukturPejabat;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    public $strukturId;

    public $nama = '';

    public $jabatan = '';

    public $foto = null;

    public $level = '';

    public $urutan = 0;

    public $formKey = 0;

    public $isEdit = false;

    protected $rules = [
        'nama' => 'required|string',
        'jabatan' => 'required|string|max:255',
        'foto' => 'nullable|image|max:700',
        'level' => 'required|string|max:100',
        'urutan' => 'required|integer|min:0',
    ];

    protected $messages = [
        'nama.required' => 'Nama wajib diisi.',
        'jabatan.required' => 'Jabatan wajib diisi.',
        'jabatan.max' => 'Jabatan maksimal 255 karakter.',
        'level.required' => 'Kategori wajib diisi.',
        'urutan.required' => 'Urutan wajib diisi.',
        'foto.image' => 'Foto harus berupa file gambar.',
        'foto.max' => 'Ukuran foto maksimal 700 KB.',
    ];

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.struktur-pejabat.index', [
            'items' => StrukturPejabat::orderBy('level')->orderBy('urutan')->get(),
        ]);
    }

    public function resetForm()
    {
        $this->reset([
            'strukturId',
            'nama',
            'jabatan',
            'level',
            'urutan',
            'foto',
            'isEdit',
        ]);

        $this->resetErrorBag();
        $this->resetValidation();
        $this->formKey++;
    }

    public function store()
    {
        $this->validate();

        $fotoPath = null;

        if ($this->foto) {
            $fotoPath = $this->foto->store('struktur-pejabat', 'public');
        }

        StrukturPejabat::create([
            'nama' => $this->nama,
            'jabatan' => $this->jabatan,
            'foto' => $fotoPath,
            'level' => $this->level,
            'urutan' => $this->urutan,
        ]);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Struktur Pejabat berhasil ditambahkan.',
        ]);
        $this->resetForm();
    }

    public function edit($id)
    {

        $item = StrukturPejabat::findOrFail($id);
        $this->strukturId = $item->id;
        $this->nama = $item->nama;
        $this->jabatan = $item->jabatan;
        $this->level = $item->level;
        $this->urutan = $item->urutan;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $item = StrukturPejabat::findOrFail($this->strukturId);

        if ($this->foto) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }
            $item->foto = $this->foto->store('struktur-pejabat', 'public');
        }

        $item->update([
            'nama' => $this->nama,
            'jabatan' => $this->jabatan,
            'foto' => $item->foto,
            'level' => $this->level,
            'urutan' => $this->urutan,
        ]);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Struktur Pejabat berhasil diupdate.',
        ]);
        $this->resetForm();
    }

    public function delete($id)
    {
        $item = StrukturPejabat::findOrFail($id);

        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Struktur Pejabat berhasil dihapus.',
        ]);
    }
}
