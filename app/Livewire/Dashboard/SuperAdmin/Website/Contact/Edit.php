<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\Contact;

use App\Models\ContactInfo;
use Livewire\Component;

class Edit extends Component
{

    public $contact;
    public $address, $map, $web, $phone, $email, $open_days, $open_hours;
    public $is_active;

    public function mount()
    {
        $this->contact = ContactInfo::firstOrCreate(
            ['is_active' => true],
            [
                'address' => 'Jl. S. Parman No.1 Kota Palangka Raya',
                'phone'  => '(0536) 322123',
                'web' => 'dishub.kalteng.go.id',
                'email'  => 'dishub@kalteng.com',
                'open_days' => 'Senin - Jumat',
                'open_hours' => '08:00 - 17:00',
            ]
        );

        $this->address = $this->contact->address;
        $this->map = $this->contact->map;
        $this->web = $this->contact->web;
        $this->phone = $this->contact->phone;
        $this->email = $this->contact->email;
        $this->open_days = $this->contact->open_days;
        $this->open_hours = $this->contact->open_hours;
        $this->is_active = $this->contact->is_active;
    }

    public function update(){
        $this->validate([
            'address' => ['required', 'string', 'max:255'],
            'map' => ['nullable'],
            'web' => ['nullable'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:50'],
            'open_days' => ['required', 'string', 'max:50'],
            'open_hours' => ['required', 'string', 'max:50'],
        ],[
            'address.required' => 'Alamat harus diisi',
            'address.max' => 'Alamat maksimal 255 karakter',
            'phone.required' => 'Nomor Telepon Instansi harus diisi',
            'phone.max' => 'Nomor Telepon maksimal 20 karakter',
            'email.required' => 'Email Instansi harus diisi',
            'email.max' => 'Email maksimal 50 karakter',
            'open_days.required' => 'Hari Operasional harus diisi',
            'open_days.max' => 'Hari Operasional maksimal 50 karakter',
            'open_hours.required' => 'Jam Operasional harus diisi',
            'open_hours.max' => 'Jam Operasional maksimal 50 karakter',]);

        $this->contact->update([
            'address' => $this->address,
            'map' => $this->map,
            'web' => $this->web,
            'phone' => $this->phone,
            'email' => $this->email,
            'open_days' => $this->open_days,
            'open_hours' => $this->open_hours,
            'is_active' => $this->is_active,
        ]);

        $this->dispatch('toast',[
            'type' => 'success',
            'message' => 'Berhasil Mengubah Data Kontak'
        ]);
    }
    public function render()
    {
        return view('livewire.dashboard.super-admin.website.contact.edit');
    }
}
