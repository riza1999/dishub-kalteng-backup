<?php

namespace App\Livewire\Dashboard\Admin\Blog;

use App\Models\Blog;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination;
    public $search = '';

     public function delete($id)
    {
        $blog = Blog::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $blog->delete();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Blog Berhasil Dihapus'
        ]);
    }
    public function render()
    {
        $blogs = Blog::where('user_id' , auth()->id())
        ->where('title', 'like', '%' . $this->search . '%')
        ->orderByDesc('created_at')
        ->paginate(5);

        return view('livewire.dashboard.admin.blog.index', compact('blogs'));
    }
}
