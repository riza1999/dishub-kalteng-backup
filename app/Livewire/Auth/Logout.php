<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Logout extends Component
{

    protected $listeners = ['logoutUser' => 'logout'];
    public function logout()
    {
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login', ['key' => 'dishubkalteng2025']);

    }

    public function render()
    {
        return view('livewire.auth.logout');
    }
}
