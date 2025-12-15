<?php

namespace App\Livewire\Dashboard\SuperAdmin\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class Edit extends Component
{
    public $userId;

    public $name;

    public $email;

    public $password;

    public $role;

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', Rule::unique('users', 'email')->ignore($this->userId)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required'],
        ];
    }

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

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);
        
        $user = User::findOrFail($id);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        // $this->password = $user->password;
        $this->role = $user->roles->pluck('name')->first();
    }

    public function update()
    {
        $this->validate();

        $user = User::findOrFail($this->userId);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if (! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $user->update($data);

        $user->syncRoles([$this->role]);

        $this->dispatch('user-updated');

        return redirect()->route('superadmin.users.index')->with('update', 'Data Berhasil Diubah!');
    }

    public function render()
    {
        $roles = Role::all();

        return view('livewire.dashboard.super-admin.users.edit', compact('roles'));
    }
}
