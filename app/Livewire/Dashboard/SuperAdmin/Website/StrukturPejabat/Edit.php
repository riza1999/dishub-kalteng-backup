<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\StrukturPejabat;

use App\Models\StrukturPejabat;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $strukturId;
    public $nama;
    public $jabatan;
    public $level;
    public $urutan;
    public $foto;
    public $fotoLama;

    protected $rules = [
        'nama' => 'required|string',
        'jabatan' => 'required|string|max:255',
        'level' => 'required|string|max:100',
        'urutan' => 'required|integer|min:0',
        'foto' => 'nullable|image|max:700',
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

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);

        $item = StrukturPejabat::findOrFail($id);

        $this->strukturId = $item->id;
        $this->nama = $item->nama;
        $this->jabatan = $item->jabatan;
        $this->level = $item->level;
        $this->urutan = $item->urutan;
        $this->fotoLama = $item->foto;
    }

    public function update()
    {
        $this->validate();

        $item = StrukturPejabat::findOrFail($this->strukturId);

        if ($this->foto) {
            if ($this->fotoLama) {
                Storage::disk('public')->delete($this->fotoLama);
            }

            $this->fotoLama = $this->foto->store('struktur-pejabat', 'public');
        }

        $item->update([
            'nama' => $this->nama,
            'jabatan' => $this->jabatan,
            'level' => $this->level,
            'urutan' => $this->urutan,
            'foto' => $this->fotoLama,
        ]);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Struktur Pejabat berhasil diperbarui.',
        ]);

        return redirect()->route('superadmin.strukturorganisasi.index');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.struktur-pejabat.edit');
    }
}
