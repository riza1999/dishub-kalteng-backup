<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function photos(){
        $photos = Gallery::where('type', 'image')->where('is_active', true)->latest()->paginate(8);
        return view('landing.gallery.gallery-photos', compact('photos'));
    }

    public function videos(){
        $videos = Gallery::where('type', 'video')->where('is_active', true)->latest()->paginate(6);

        return view('landing.gallery.gallery-videos', compact('videos'));
    }

    public function show($slug){
        $gallery = Gallery::where('slug', $slug)->where('is_active', true)->with('images')->firstOrFail();
        return view('landing.gallery.gallery-show', compact('gallery'));
    }
}
