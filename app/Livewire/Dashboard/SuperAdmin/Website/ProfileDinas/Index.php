<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProfileDinas;

use Livewire\Component;
use App\Models\ProfileDinas;
use App\Models\StrukturOrganisasi;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'tailwind';

    /* ================= PROFILE DINAS ================= */
    public $search = '';

    protected $listeners = [
        'deleteProfile' => 'delete',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $profile = ProfileDinas::find($id);

        if (! $profile) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Profil tidak ditemukan.',
            ]);
            return;
        }

        if ($profile->foto) {
            Storage::disk('public')->delete($profile->foto);
        }

        if ($profile->lhkpn_type === 'pdf') {
            Storage::disk('public')->delete($profile->lhkpn_pdf_path);
        }

        if ($profile->detail_type === 'pdf') {
            Storage::disk('public')->delete($profile->detail_pdf_path);
        }

        $profile->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Profil pejabat berhasil dihapus.',
        ]);
    }

    /* ================= STRUKTUR ORGANISASI ================= */

    public $struktur = [
        'image' => null,
        'is_active' => false,
    ];

    public $newStrukturImage;
    public $fileInputKey;

    public function mount()
    {
        $this->fileInputKey = uniqid();

        $data = StrukturOrganisasi::first();
        if ($data) {
            $this->struktur['image'] = $data->foto;
            $this->struktur['is_active'] = (bool) $data->is_active;
        }
    }

    protected function rules()
    {
        return [
            'newStrukturImage' => 'nullable|image|max:2048',
            'struktur.is_active' => 'boolean',
        ];
    }

    public function saveStruktur()
    {
        $this->validate();

        $data = StrukturOrganisasi::firstOrNew([]);

        if ($this->newStrukturImage) {
            if ($data->foto) {
                Storage::disk('public')->delete($data->foto);
            }

            $data->foto = $this->newStrukturImage
                ->store('struktur-organisasi', 'public');
        }

        $data->is_active = $this->struktur['is_active'];
        $data->save();

        $this->struktur['image'] = $data->foto;

        // RESET FILE INPUT (PENTING)
        $this->newStrukturImage = null;
        $this->fileInputKey = uniqid();
        $this->resetErrorBag();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Berhasil disimpan.',
        ]);
    }

    public function removeStrukturImage()
    {
        $data = StrukturOrganisasi::first();

        if ($data && $data->foto) {
            Storage::disk('public')->delete($data->foto);
            $data->delete();
        }

        $this->struktur = [
            'image' => null,
            'is_active' => false,
        ];

        $this->newStrukturImage = null;
        $this->fileInputKey = uniqid();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Foto struktur organisasi dihapus.',
        ]);
    }

    public function render()
    {
        $profiles = ProfileDinas::latest()->paginate(5);

        return view(
            'livewire.dashboard.super-admin.website.profile-dinas.index',
            compact('profiles')
        );
    }
}
