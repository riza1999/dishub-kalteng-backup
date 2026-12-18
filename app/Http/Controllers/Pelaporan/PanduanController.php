<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Panduan pemakaian untuk Operator Simpul dan Operator Posko. Isi langkahnya ada di resources/js/pelaporan/panduan. */
class PanduanController extends Controller
{
    /** Operator langsung ke panduan perannya; admin memilih salah satu dari dua panduan. */
    public function index(Request $request): RedirectResponse|Response
    {
        $user = $request->user();

        if ($user->hasRole('operator-simpul')) {
            return redirect()->route('pelaporan.panduan.simpul');
        }

        if ($user->hasRole('operator-posko')) {
            return redirect()->route('pelaporan.panduan.posko');
        }

        return Inertia::render('Panduan/Index');
    }

    public function simpul(): Response
    {
        return Inertia::render('Panduan/Simpul');
    }

    public function posko(): Response
    {
        return Inertia::render('Panduan/Posko');
    }
}
