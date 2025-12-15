<?php

namespace App\Livewire\Dashboard\SuperAdmin\Users;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination;

    public $search = '';

     public function updatingSearch()
    {
        $this->resetPage();
    }
    public function delete($id)
    {
        $user = User::find($id);
        $user->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'User berhasil dihapus!'
        ]);

        return redirect()->route('superadmin.users.index');
    }


    public function render()
    {
        $users = User::with('roles')->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->paginate(5);
        return view('livewire.dashboard.super-admin.users.index', compact('users'));
    }
}
