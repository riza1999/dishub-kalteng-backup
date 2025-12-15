<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\SocialLink;

use App\Models\SocialLink;
use Livewire\Component;

class Edit extends Component
{
    public $social;

    public $name;

    public $custom_name;

    public $url;

    public $order;

    public $is_active;

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);
        $social = SocialLink::findOrFail($id);
        $this->social = $social;
        $this->name = in_array($social->name, [
            'Facebook', 'Instagram', 'Threads', 'Twitter', 'Telegram',
            'WhatsApp', 'YouTube', 'TikTok', 'LinkedIn',
        ]) ? $social->name : 'Lainnya';
        $this->custom_name = $this->name === 'Lainnya' ? $social->name : null;
        $this->url = $social->url;
        $this->order = $social->order;
        $this->is_active = $social->is_active;
    }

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

    public function update()
    {
        $this->validate();

        $finalName = $this->name === 'Lainnya' ? $this->custom_name : $this->name;

        $this->social->update([
            'name' => $finalName,
            'url' => $this->url,
            'order' => $this->order ?? 0,
            'is_active' => $this->is_active,
        ]);

        return redirect()->route('superadmin.sociallink.index')->with('success', 'Media sosial berhasil diubah.');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.social-link.edit');
    }
}
