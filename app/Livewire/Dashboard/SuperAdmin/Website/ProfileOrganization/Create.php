<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProfileOrganization;

use App\Models\ProfileOrganization;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $section = '';

    public $title;

    public $description;

    public $image;

    public $order = 0;

    public $is_active = true;

    /**
     * Reset error dan input ketika section berubah
     */
    public function updatedSection()
    {
        $this->resetErrorBag();
        $this->resetValidation();
        $this->title = null;
        $this->description = null;
        $this->image = null;
    }

    public function store()
    {
        // ===== Validasi Dinamis =====
        $rules = [
            'section' => ['required', 'string', 'in:sambutan,visi,misi,sejarah,struktur,pimpinan'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];

        $messages = [
            'section.required' => 'Bagian profil harus dipilih.',
            'order.integer' => 'Urutan harus berupa angka.',
            'order.min' => 'Urutan tidak boleh kurang dari 0.',
            'is_active.boolean' => 'Status aktif tidak valid.',
        ];

        switch ($this->section) {
            case 'sambutan':
                // semua wajib diisi
                $rules['title'] = ['required', 'string', 'max:100'];
                $rules['description'] = ['required', 'string'];
                $rules['image'] = ['required', 'image', 'max:2048'];
                $messages += [
                    'title.required' => 'Nama Kepala Dinas wajib diisi.',
                    'title.max' => 'Nama Kepala Dinas maksimal 100 karakter.',
                    'description.required' => 'Sambutan wajib diisi.',
                    'image.required' => 'Foto Kepala Dinas wajib diunggah.',
                    'image.image' => 'Format gambar harus jpg, jpeg, png, atau gif.',
                    'image.max' => 'Ukuran gambar maksimal 2MB.',
                ];
                break;

            case 'struktur':
                $rules['image'] = ['required', 'image', 'max:2048'];
                $messages += [
                    'image.required' => 'Gambar struktur wajib diunggah.',
                    'image.image' => 'Format gambar harus jpg, jpeg, png, atau gif.',
                    'image.max' => 'Ukuran gambar maksimal 2MB.',
                ];
                break;

            case 'visi':
            case 'misi':
                $rules['description'] = ['required', 'string'];
                $messages += [
                    'description.required' => ucfirst($this->section).' wajib diisi.',
                ];
                break;

            case 'sejarah':
            case 'pimpinan':
                $rules['title'] = ['required', 'string', 'max:100'];
                $rules['description'] = ['nullable', 'string'];
                $messages += [
                    'title.required' => 'Judul '.ucfirst($this->section).' wajib diisi.',
                    'title.max' => 'Judul maksimal 100 karakter.',
                ];
                break;
        }

        $this->validate($rules, $messages);

        // ===== Simpan ke Database =====
        $path = $this->image ? $this->image->store('profiles', 'public') : null;

        $data = [
            'section' => $this->section,
            'description' => $this->description,
            'order' => $this->order ?? 0,
            'is_active' => $this->is_active,
            'image' => $path,
            'title' => $this->title ?? '', // penting → isi kosong kalau null
        ];

        ProfileOrganization::create($data);

        return redirect()
            ->route('superadmin.profileorganization.index')
            ->with('success', 'Profil Organisasi berhasil ditambahkan.');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.profile-organization.create');
    }
}
