<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\Logo;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{

    use WithFileUploads;

    public $logoMainFile, $logoSmallFile, $faviconFile;

    public function updateLogos()
    {
        $this->validate([
            'logoMainFile' => ['nullable', 'image', 'max:2048'],
            'logoSmallFile' => ['nullable', 'image', 'max:2048'],
            'faviconFile' => ['nullable', 'image', 'max:2048'],
        ],[
            'logoMainFile.image' => 'Logo Utama Harus Berupa Gambar!',
            'logoMainFile.max' => 'Logo Utama Maksimal 2MB!',
            'logoSmallFile.image' => 'Logo Kecil Harus Berupa Gambar!',
            'logoSmallFile.max' => 'Logo Kecil Maksimal 2MB!',
            'faviconFile.image' => 'Favicon Harus Berupa Gambar!',
            'faviconFile.max' => 'Favicon Maksimal 2MB!',
        ]);

       if($this->logoMainFile){
           $path = $this->logoMainFile->store('logos' , 'public');
           Setting::updateOrCreate(['key' => 'logo_main'], ['value' => $path]);
       }

       if($this->logoSmallFile){
           $path = $this->logoSmallFile->store('logos' , 'public');
           Setting::updateOrCreate(['key' => 'logo_small'], ['value' => $path]);
       }

       if($this->faviconFile){
           $path = $this->faviconFile->store('logos' , 'public');
           Setting::updateOrCreate(['key' => 'favicon'], ['value' => $path]);
       }

       $this->reset(['logoMainFile', 'logoSmallFile', 'faviconFile']);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Logo Berhasil Diubah!'
        ]);
    }
    public function render()
    {
        return view('livewire.dashboard.super-admin.website.logo.index',[
            'logoMain' => setting('logo_main'),
            'logoSmall' => setting('logo_small'),
            'favicon' => setting('favicon'),
        ]);
    }
}
