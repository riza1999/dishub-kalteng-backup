<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProfileOrganization;

use App\Models\ProfileOrganization;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $profile;

    public $section;

    public $title;

    public $description;

    public $image;

    public $order;

    public $is_active;

    public $newImage;

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);
        $profile = ProfileOrganization::findOrFail($id);
        $this->profile = $profile;
        $this->section = $profile->section;
        $this->title = $profile->title;
        $this->description = $profile->description;
        $this->image = $profile->image;
        $this->order = $profile->order ?? 0;
        $this->is_active = (bool) $profile->is_active;
    }

    /**
     * Bersihkan error dan input saat user ganti section.
     */
    public function updatedSection()
    {
        $this->resetErrorBag();
        $this->resetValidation();
        $this->title = null;
        $this->description = null;
        $this->newImage = null;
    }

    public function update()
    {
        // ===== Validasi Dinamis Berdasarkan Section =====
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
                $rules['title'] = ['required', 'string', 'max:100'];
                $rules['description'] = ['nullable', 'string'];
                $rules['newImage'] = ['nullable', 'image', 'max:2048'];
                $messages += [
                    'title.required' => 'Nama Kepala Dinas wajib diisi.',
                    'title.max' => 'Nama Kepala Dinas maksimal 100 karakter.',
                    'newImage.image' => 'Format gambar harus jpg, jpeg, png, atau gif.',
                    'newImage.max' => 'Ukuran gambar maksimal 2MB.',
                ];
                break;

            case 'struktur':
                $rules['newImage'] = ['nullable', 'image', 'max:2048'];
                $messages += [
                    'newImage.image' => 'Format gambar harus jpg, jpeg, png, atau gif.',
                    'newImage.max' => 'Ukuran gambar maksimal 2MB.',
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

        // ===== Proses Update =====
        $data = [
            'section' => $this->section,
            'description' => $this->description,
            'order' => $this->order ?? 0,
            'is_active' => $this->is_active,
        ];

        // hanya tambahkan title jika section butuh title
        if (! in_array($this->section, ['visi', 'misi'])) {
            $data['title'] = $this->title;
        }

        // handle upload baru
        if ($this->newImage) {
            $data['image'] = $this->newImage->store('profiles', 'public');
        }

        $this->profile->update($data);

        return redirect()
            ->route('superadmin.profileorganization.index')
            ->with('success', 'Profil Organisasi berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.profile-organization.edit');
    }
}
