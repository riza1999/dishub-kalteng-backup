<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\InstansiRequest;
use App\Models\Instansi;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class InstansiController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Instansi/Index', [
            'instansis' => Instansi::orderBy('urutan')->orderBy('nama')->get(['id', 'nama', 'urutan', 'is_active']),
            'urutanBerikutnya' => (int) Instansi::max('urutan') + 1,
        ]);
    }

    public function store(InstansiRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] ??= (int) Instansi::max('urutan') + 1;

        Instansi::create($data);

        return redirect()->route('pelaporan.instansi.index')->with('success', 'Instansi ditambahkan.');
    }

    public function update(InstansiRequest $request, Instansi $instansi): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] ??= $instansi->urutan;

        $instansi->update($data);

        return redirect()->route('pelaporan.instansi.index')->with('success', 'Instansi diperbarui.');
    }

    public function nonaktifkan(Instansi $instansi): RedirectResponse
    {
        $instansi->update(['is_active' => false]);

        return redirect()->route('pelaporan.instansi.index')->with('success', 'Instansi dinonaktifkan.');
    }

    public function aktifkan(Instansi $instansi): RedirectResponse
    {
        $instansi->update(['is_active' => true]);

        return redirect()->route('pelaporan.instansi.index')->with('success', 'Instansi diaktifkan kembali.');
    }
}
