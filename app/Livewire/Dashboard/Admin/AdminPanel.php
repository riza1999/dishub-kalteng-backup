<?php

namespace App\Livewire\Dashboard\Admin;

use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AdminPanel extends Component
{
    public $totalBlogs;

    public $activeBlogs;

    public $thisMonthBlogs;

    public $mostUsedTag;

    public $monthlyBlogs = [];

    public $recentBlogs = [];

    public $topAuthors = [];

    public $weeklyBlogs;

    public function mount()
    {
        if (! auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $userId = Auth::id();

        // 📰 Statistik dasar
        $this->totalBlogs = Blog::where('user_id', $userId)->count();
        $this->activeBlogs = Blog::where('user_id', $userId)->where('is_active', true)->count();
        $this->thisMonthBlogs = Blog::where('user_id', $userId)
            ->whereMonth('created_at', now()->month)
            ->count();

        // Blog Upload Per Minggu
        $this->weeklyBlogs = Blog::where('user_id', auth()->id())->whereBetween('created_at', [now()->subDays(7), now()])->count();

        // 📊 Grafik bulanan
        $this->monthlyBlogs = Blog::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('user_id', $userId)
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // 🗂️ Berita terbaru
        $this->recentBlogs = Blog::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get(['title', 'is_active', 'created_at']);

        // 🏆 Top 3 Penulis (opsional)
        $this->topAuthors = Blog::selectRaw('user_id, COUNT(*) as total')
            ->whereMonth('created_at', now()->month)
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->take(3)
            ->with('user:id,name')
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.admin.admin-panel');
    }
}
