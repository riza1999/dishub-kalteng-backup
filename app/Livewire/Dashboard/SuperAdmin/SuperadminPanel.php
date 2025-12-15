<?php

namespace App\Livewire\Dashboard\SuperAdmin;

use App\Models\Blog;
use App\Models\Gallery;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class SuperadminPanel extends Component
{
    public $totalUsers;

    public $totalAdmins;

    public $totalBlogs;

    public $activeBlogs;

    public $totalGalleries;

    public $latestUsers;

    public $blogActivityData = [];

    public $userGrowthLabels = [];

    public $topAuthors = [];

    public function mount()
    {
        if (! auth()->user()->hasRole('superadmin')) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // === Statistik utama ===
        $this->totalUsers = User::count();
        $this->totalAdmins = User::role('admin')->count();
        $this->totalBlogs = Blog::count();
        $this->activeBlogs = Blog::where('is_active', true)->count();
        $this->totalGalleries = Gallery::count();
        $this->latestUsers = User::latest()->take(5)->get();

        // === Label bulan (Jan–Des) untuk chart lain ===
        $this->userGrowthLabels = array_map(function ($i) {
            return date('M', mktime(0, 0, 0, $i, 1));
        }, range(1, 12));

        // === Aktivitas Blog per Bulan ===
        $active = Blog::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->where('is_active', true)
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $inactive = Blog::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->where('is_active', false)
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $blogActive = [];
        $blogInactive = [];
        for ($i = 1; $i <= 12; $i++) {
            $blogActive[$i] = $active[$i] ?? 0;
            $blogInactive[$i] = $inactive[$i] ?? 0;
        }

        $this->blogActivityData = [
            'active' => $blogActive,
            'inactive' => $blogInactive,
        ];

        // === Top Penulis ===
        $this->topAuthors = Blog::selectRaw('user_id, COUNT(*) as total')
            ->where('is_active', true)
            ->with('user:id,name')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.superadmin-panel', [
            'blogActivityData' => $this->blogActivityData,
            'userGrowthLabels' => $this->userGrowthLabels,
            'topAuthors' => $this->topAuthors,
        ]);
    }
}
