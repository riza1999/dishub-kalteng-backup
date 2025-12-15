<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\SocialLink;

use App\Models\SocialLink;
use Livewire\Component;

class Create extends Component
{
    public $name;

    public $custom_name;

    public $url;

    public $order = 0;

    public $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:50',
        'url' => 'required|url|max:255',
        'order' => 'nullable|integer|min:0',
        'is_active' => 'boolean',
        'custom_name' => 'nullable|string|max:100',
    ];

    protected $messages = [
        'name.required' => 'Nama media sosial harus diisi.',
        'url.required' => 'URL media sosial harus diisi.',
    ];

    public function store()
    {
        $this->validate();
        $finalName = $this->name === 'Lainnya' ? $this->custom_name : $this->name;
        SocialLink::create([
            'name' => $finalName,
            'url' => $this->url,
            'order' => $this->order ?? 0,
            'is_active' => $this->is_active,
        ]);

        $this->reset(['name', 'custom_name', 'url', 'order', 'is_active']);

        return redirect()->route('superadmin.sociallink.index')->with('success', 'Media sosial berhasil ditambahkan.');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.social-link.create');
    }
}
