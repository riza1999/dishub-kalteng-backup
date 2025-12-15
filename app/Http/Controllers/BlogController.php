<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Gallery;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->where('is_active', true)->paginate(6); // daftar berita

        return view('landing.blog.index', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('is_active', true)
            ->with('user')
            ->first();

        // Jika tidak ditemukan (dihapus / nonaktif)
        if (! $blog) {
            return response()
                ->view('landing.blog.notfound', [], 404);
        }
        $latestBlogs = Blog::latest()->where('is_active', true)->take(5)->get(); // untuk sidebar

        // mengambil 5 gambar terbaru
        $galleryPhotos = Gallery::where('type', 'image')->where('is_active', true)->latest()->take(5)->get();

        $galleryVideos = Gallery::where('type', 'video')->where('is_active', true)->latest()->take(5)->get();

        return view('landing.blog.show', compact('blog', 'latestBlogs', 'galleryPhotos', 'galleryVideos'));
    }
}
