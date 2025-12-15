<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $title = 'Dishub Kalteng - Login';

    public string $email = '';

    public string $password = '';

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    // 🧩 Cek secret key langsung saat halaman dibuka
    public function mount()
    {

        $key = request()->query('key');

        if ($key !== 'dishubkalteng2025') {
            abort(404);
        }
    }

    public function login()
{
    $this->validate();

    // 1. Cek apakah email terdaftar
    $user = \App\Models\User::where('email', $this->email)->first();

    if (!$user) {
        $this->addError('email', 'Email tidak terdaftar.');
        return;
    }

    // 2. Email ada → cek password
    if (!\Hash::check($this->password, $user->password)) {
        $this->addError('password', 'Password yang Anda masukkan salah.');
        return;
    }

    // 3. Email & password benar → cek role
    if (!$user->hasRole(['superadmin', 'admin'])) {
        $this->addError('email', 'Akun Anda tidak memiliki akses.');
        return;
    }

    // 4. Lolos semua → login
    Auth::login($user, true);
    session()->regenerate();

    // Redirect sesuai role
    if ($user->hasRole('superadmin')) {
        return redirect()->route('superadmin.dashboard');
    } elseif ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
}


    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.guest', ['title' => $this->title]);
    }
}
