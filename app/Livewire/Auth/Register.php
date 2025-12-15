<?php

namespace App\Livewire\Auth;

use Livewire\Component;

class Register extends Component
{
     public $title = 'Dishub Kalteng - Daftar Akun';
    public function render()
    {
        return view('livewire.auth.register')->layout('components.layouts.guest', ['title' => $this->title]);
    }
}
