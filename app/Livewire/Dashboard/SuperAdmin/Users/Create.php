<?php

namespace App\Livewire\Dashboard\SuperAdmin\Users;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Create extends Component
{

    public $name, $email, $password, $role;

    protected $rules = [
        'name' => ['required', 'string', 'max:50'],
        'email' => ['required', 'string', 'email', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
        'role' => ['required']
    ];

    protected $messages = [
        'name.required' => 'Masukkan Nama Anda',
        'name.max' => 'Nama Maksimal Memiliki 50 Karakter',
        'email.required' => 'Masukkan Email Anda',
        'email.unique' => 'Email Sudah Terdaftar, Silahkan Gunakan Email Lain',
        'email.email' => 'Format Email Tidak Valid',
        'password.required' => 'Password Harus Diisi',
        'password.min' => 'Password Minimal Memiliki 6 Karakter',
        'role.required' => 'Role Harus Dipilih',
    ];

    public function store()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'email_verified_at' => now(),
        ]);

        $user->assignRole($this->role);
        $this->reset();

        return redirect()->route('superadmin.users.index') ->with('success', 'User berhasil ditambahkan!');
    }
    public function render()
    {
        $roles = Role::all();
        return view('livewire.dashboard.super-admin.users.create', compact('roles'));
    }
}
