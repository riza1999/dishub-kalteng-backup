<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProfileOrganization;

use App\Models\ProfileOrganization;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    protected $listeners = ['updateMissionOrder'];

    // Sambutan
    public $sambutan = [
        'id' => null,
        'title' => '',
        'description' => '',
        'image' => null,
        'is_active' => false,
    ];

    public $newSambutanImage;

    // Visi
    public $vision = [
        'id' => null,
        'description' => '',
        'is_active' => false,
    ];

    // Misi
    public $missions = [];
    public $minMissionsToShow = 1;

    public function mount()
    {
        // Sambutan
        $s = ProfileOrganization::firstOrCreate(
            ['section' => 'sambutan'],
            [
                'title' => '',
                'description' => '',
                'image' => null,
                'order' => 0,
                'is_active' => false,
            ]
        );

        $this->sambutan = [
            'id' => $s->id,
            'title' => $s->title,
            'description' => $s->description,
            'image' => $s->image,
            'is_active' => (bool) $s->is_active,
        ];

        // Visi
        $v = ProfileOrganization::firstOrCreate(
            ['section' => 'visi'],
            [
                'description' => '',
                'order' => 0,
                'is_active' => false,
            ]
        );

        $this->vision = [
            'id' => $v->id,
            'description' => $v->description,
            'is_active' => (bool) $v->is_active,
        ];

        // Misi
        $missions = ProfileOrganization::where('section', 'misi')
            ->orderBy('order')
            ->get();

        if ($missions->count() === 0) {
            $m = ProfileOrganization::create([
                'section' => 'misi',
                'title' => '',
                'description' => '',
                'order' => 0,
                'is_active' => false,
            ]);
            $missions = collect([$m]);
        }

        foreach ($missions as $m) {
            $this->missions[$m->id] = [
                'id' => $m->id,
                'description' => $m->description,
                'order' => $m->order,
                'is_active' => (bool) $m->is_active,
            ];
        }

        if (count($this->missions) < $this->minMissionsToShow) {
            $this->addMission();
        }
    }

    // ===========================
    // Sambutan
    // ===========================

    public function saveSambutan()
    {
        $this->validate([
            'sambutan.title' => 'required|string|max:200',
            'sambutan.description' => 'required|string',
            'newSambutanImage' => 'nullable|image|max:2048',
        ],[
            'sambutan.title.required' => 'Nama Kepala Dinas wajib diisi.',
            'sambutan.title.max' => 'Nama Kepala Dinas maksimal 200 karakter.',
            'sambutan.description.required' => 'Sambutan wajib diisi.',
            'newSambutanImage.image' => 'Format gambar harus jpg, jpeg, png, atau gif.',
            'newSambutanImage.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = [
            'title' => $this->sambutan['title'],
            'description' => $this->sambutan['description'],
            'is_active' => $this->sambutan['is_active'] ? 1 : 0,
        ];

        if ($this->newSambutanImage) {
            $path = $this->newSambutanImage->store('profiles', 'public');
            $data['image'] = $path;
            $this->sambutan['image'] = $path;
            $this->newSambutanImage = null;
        }

        $row = ProfileOrganization::find($this->sambutan['id']);
        $row->update($data);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Sambutan Kepala Dinas berhasil disimpan.',
        ]);
    }

    public function removeSambutanImage()
    {
        $this->newSambutanImage = null;
        $this->sambutan['image'] = null;

        if ($this->sambutan['id']) {
            ProfileOrganization::find($this->sambutan['id'])
                ->update(['image' => null]);
        }
    }

    // ===========================
    // Visi
    // ===========================

    public function saveVision()
    {
        $this->validate([
            'vision.description' => 'required|string',
        ]);

        ProfileOrganization::find($this->vision['id'])
            ->update([
                'description' => $this->vision['description'],
                'is_active' => $this->vision['is_active'] ? 1 : 0,
            ]);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Visi berhasil disimpan.',
        ]);
    }

    // ===========================
    // Misi
    // ===========================

    public function addMission()
    {
        $cid = 'c_' . uniqid();

        $this->missions[$cid] = [
            'id' => $cid,
            'description' => '',
            'order' => count($this->missions),
            'is_active' => false,
        ];
    }

    public function deleteMission($id)
    {
        if (is_numeric($id)) {
            $row = ProfileOrganization::find($id);
            if ($row) {
                $row->delete();
            }
        }
        unset($this->missions[$id]);
        $this->reindexMissionOrders();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Misi dihapus.',
        ]);
    }

    public function saveMissions()
    {
        foreach ($this->missions as $key => $m) {
            if (str_starts_with($key, 'c_')) {
                if (trim($m['description']) === '') {
                    unset($this->missions[$key]);
                    continue;
                }

                $row = ProfileOrganization::create([
                    'section' => 'misi',
                    'title' => '',
                    'description' => $m['description'],
                    'order' => $m['order'],
                    'is_active' => $m['is_active'] ? 1 : 0,
                ]);

                unset($this->missions[$key]);
                $this->missions[$row->id] = [
                    'id' => $row->id,
                    'description' => $row->description,
                    'order' => $row->order,
                    'is_active' => (bool) $row->is_active,
                ];
            } else {
                $row = ProfileOrganization::find($key);
                if ($row) {
                    $row->update([
                        'description' => $m['description'],
                        'is_active' => $m['is_active'] ? 1 : 0,
                    ]);
                }
            }
        }

        $this->reindexMissionOrders();
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Misi disimpan.',
        ]);
    }

    // ===========================
    // DRAG DROP ORDER
    // ===========================

    public function updateMissionOrder($ordered)
{
    foreach ($ordered as $index => $id) {

        if (is_numeric($id)) {
            ProfileOrganization::where('id', $id)->update(['order' => $index]);
        }

        if (isset($this->missions[$id])) {
            $this->missions[$id]['order'] = $index;
        }
    }

    session()->flash('success', 'Urutan misi tersimpan.');
}


    protected function reindexMissionOrders()
    {
        $persisted = ProfileOrganization::where('section', 'misi')
            ->orderBy('order')
            ->get();

        foreach ($persisted as $index => $row) {
            $row->update(['order' => $index]);
            if (isset($this->missions[$row->id])) {
                $this->missions[$row->id]['order'] = $index;
            }
        }
    }

    public function getSortedMissionsProperty()
    {
        return collect($this->missions)
            ->sortBy('order')
            ->values()
            ->all();
    }

    public function render()
    {
        $this->missions = collect($this->missions)
            ->sortBy('order')
            ->keyBy('id')
            ->toArray();

        return view('livewire.dashboard.super-admin.website.profile-organization.index');
    }
}
