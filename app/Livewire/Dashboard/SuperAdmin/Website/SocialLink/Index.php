<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\SocialLink;

use App\Models\SocialLink;
use Livewire\Component;

class Index extends Component
{
    public $links = [];
    public $customLinks = [];

    public $defaultNames = [
        'Facebook','Instagram','Threads','Twitter','Telegram',
        'WhatsApp','YouTube','TikTok','LinkedIn'
    ];

    public function mount()
    {
        $existing = SocialLink::orderBy('order')->get();

        if ($existing->count() === 0) {
            foreach ($this->defaultNames as $i => $name) {
                SocialLink::create([
                    'name' => $name,
                    'url' => '',
                    'order' => $i,
                    'is_active' => false,
                ]);
            }
            $existing = SocialLink::orderBy('order')->get();
        }

        foreach ($existing as $item) {
            $this->links[$item->id] = [
                'name' => $item->name,
                'url' => $item->url,
                'order' => $item->order,
                'is_active' => (bool)$item->is_active,
            ];
        }
    }

    // auto-update per-field when wire:model.live changes
    public function updatedLinks($value, $key)
    {
        // key format: "{id}.{field}"
        [$id, $field] = explode('.', $key);

        // protect: only allow known fields
        if (! in_array($field, ['url', 'order', 'is_active'])) return;

        SocialLink::where('id', $id)->update([
            $field => $value ?: ($field === 'is_active' ? false : ''),
        ]);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Perubahan tersimpan.',
        ]);
    }

    // Called from JS with ordered array of ids (strings)
    public function updateOrder($orderedIds)
    {
        // sanitize: only keep numeric ids (DB records)
        $persistIds = array_values(array_filter($orderedIds, function($id) {
            return is_numeric($id);
        }));

        foreach ($persistIds as $index => $id) {
            SocialLink::where('id', $id)->update(['order' => $index]);
            // keep local state in sync
            if (isset($this->links[$id])) $this->links[$id]['order'] = $index;
        }
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Urutan media sosial tersimpan.',
        ]);

    }

    public function addCustom()
    {
        $this->customLinks['c_'.uniqid()] = [
            'name' => '',
            'url' => '',
            'is_active' => false,
        ];
    }

    public function saveCustom()
    {
        foreach ($this->customLinks as $key => $row) {
            $name = trim($row['name'] ?? '');
            if ($name === '') continue;

            SocialLink::create([
                'name' => $name,
                'url' => $row['url'] ?? '',
                'order' => SocialLink::count(),
                'is_active' => !empty($row['is_active']) && !empty($row['url']),
            ]);

            unset($this->customLinks[$key]);
        }

        // reload local state
        $this->mount();
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Custom media sosial disimpan.',
        ]);
    }

    public function deleteCustom($id)
{
    $link = SocialLink::find($id);

    if (!$link) return;

    // Jangan hapus default
    if (in_array($link->name, $this->defaultNames)) {
        return;
    }

    $link->delete();

    // Hapus dari form
    unset($this->links[$id]);

    $this->dispatch('toast', [
        'type' => 'success',
        'message' => 'Media sosial berhasil dihapus.'
    ]);
}


    public function render()
    {
        $this->links = collect($this->links)
        ->sortBy('order')
        ->toArray();
        return view('livewire.dashboard.super-admin.website.social-link.index');
    }
}
