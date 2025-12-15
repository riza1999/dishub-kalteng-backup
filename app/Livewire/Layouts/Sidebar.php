<?php

namespace App\Livewire\Layouts;


use Illuminate\Support\Facades\Auth as FacadesAuth;
use Livewire\Component;

class Sidebar extends Component
{
   
    public function render()
    {
        return view('livewire.layouts.sidebar');
    }
}
