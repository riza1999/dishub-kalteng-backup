<?php

namespace App\Http\Controllers;
use App\Models\ProdukHukum;
use Illuminate\Http\Request;

class ProdukHukumController extends Controller
{

    public function index(Request $request)
{
    $items = ProdukHukum::query()
        ->when($request->q, fn ($q) =>
            $q->where('judul', 'like', "%{$request->q}%")
              ->orWhere('nomor_peraturan', 'like', "%{$request->q}%")
        )
        ->when($request->tahun, fn ($q) =>
            $q->where('tahun_terbit', $request->tahun)
        )
        ->when($request->bentuk, fn ($q) =>
            $q->where('bentuk_peraturan', $request->bentuk)
        )
        ->latest('tahun_terbit')
        ->paginate(4);

    $tahunList = ProdukHukum::select('tahun_terbit')
        ->distinct()
        ->orderByDesc('tahun_terbit')
        ->pluck('tahun_terbit');

    return view('landing.produkhukum.index', compact('items', 'tahunList'));
}

public function ajax(Request $request)
{
    $items = ProdukHukum::query()
        ->when($request->q, fn ($q) =>
            $q->where(function ($qq) use ($request) {
                $qq->where('judul', 'like', "%{$request->q}%")
                   ->orWhere('nomor_peraturan', 'like', "%{$request->q}%");
            })
        )
        ->when($request->tahun, fn ($q) =>
            $q->where('tahun_terbit', $request->tahun)
        )
        ->when($request->bentuk, fn ($q) =>
            $q->where('bentuk_peraturan', $request->bentuk)
        )
        ->latest('tahun_terbit')
        ->paginate(5);

    return view('landing.produkhukum._grid', compact('items'))->render();
}

       public function show(string $slug)
    {
        $produk = ProdukHukum::with([
            'relasiMasuk.dokumenAsal'
        ])->where('slug', $slug)->firstOrFail();

        return view('landing.produkhukum.show', compact('produk'));

    }
}
