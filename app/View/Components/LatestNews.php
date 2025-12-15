<?php

namespace App\View\Components;

use App\Models\Blog;
use Illuminate\View\Component;

class LatestNews extends Component
{
    public $blogs;

    public function __construct($blogs = null)
    {
        // kalau gak dikasih dari luar, ambil 5 berita terbaru default
        $this->blogs = $blogs ?? Blog::latest()->take(5)->get();
    }

    public function render()
    {
        return view('components.latest-news');
    }
}
