<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\ContactInfo;
use App\Models\Gallery;
use App\Models\ProfileOrganization;
use App\Models\SocialLink;
use App\Models\StrukturPejabat;
use App\Models\ProfileDinas;
use App\Models\StrukturOrganisasi;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.index', [
            // 🚀 Ambil blog untuk slider
            'sliders' => Blog::where('is_active', true)
                ->where('is_slider', true)
                ->orderByDesc('is_pinned') // Yang di pin
                ->orderBy('order', 'asc') // Sesuai Urutan Manual
                ->latest()
                ->take(5)
                ->get(),

            // 🚀 Blog yang dipinned
            'pinned' => Blog::where('is_active', true)
                ->where('is_pinned', true)
                ->latest()
                ->first(),

            // Berita Utama slider hanya yang aktif dan Terbaru
            'latestNews' => Blog::where('is_active', true)
                ->orderByDesc('created_at')
                ->take(10)
                ->get(),

            // Berita lainnya aktif, pined, dan terbaru
            'otherNews' => Blog::where('is_active', true)
                ->orderByDesc('is_pinned') // Yang di pin
                ->orderByDesc('created_at')
                ->take(5)
                ->get(),

            // 🚀 Profil organisasi (CRUD)
            'sambutan' => ProfileOrganization::where('section', 'sambutan')
                ->where('is_active', true)
                ->first(),

            'visi' => ProfileOrganization::where('section', 'visi')
                ->where('is_active', true)
                ->first(),

            'misi' => ProfileOrganization::where('section', 'misi')
                ->where('is_active', true)
                ->orderBy('order', 'asc')
                ->get(),

            // 🚀 Berita terbaru
            'announcements' => Blog::where('is_active', true)
                ->latest()
                ->take(5)
                ->get(),

            // 🚀 Galeri
            'photos' => Gallery::with('images')
                ->where('type', 'image')
                ->where('is_active', true)
                ->latest()
                ->take(6)
                ->get(),

            'videos' => Gallery::with('images')
                ->where('type', 'video')
                ->where('is_active', true)
                ->latest()
                ->take(6)
                ->get(),

            // 🚀 Kontak
            'contact' => ContactInfo::where('is_active', true)->first(),

            // 🚀 Social Link
            'socials' => SocialLink::where('is_active', true)->orderBy('order')->take(5)->get(),

            // Struktur Organisasi
            'struktur' => StrukturPejabat::orderBy('level')->orderBy('urutan')->get()->groupBy('level'),

            // Profile Dinas
            'profilDinas' => ProfileDinas::where('is_active', true)->orderBy('urutan')->get(),

            'strukturorganisasi' => StrukturOrganisasi::where('is_active', true)->first(),
        ]);
    }
}
