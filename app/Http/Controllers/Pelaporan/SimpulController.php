<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Moda;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\SimpulRequest;
use App\Models\Simpul;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SimpulController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Simpul/Index', [
            'simpuls' => Simpul::orderBy('moda')->orderBy('nama')->get()->map(fn (Simpul $s) => [
                'id' => $s->id,
                'nama' => $s->nama,
                'moda' => $s->moda->value,
                'moda_label' => $s->moda->label(),
                'kabupaten_kota' => $s->kabupaten_kota,
                'is_active' => $s->is_active,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Simpul/Form', ['simpul' => null, 'modaOptions' => Moda::options()]);
    }

    public function store(SimpulRequest $request): RedirectResponse
    {
        Simpul::create($request->validated());

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul ditambahkan.');
    }

    public function edit(Simpul $simpul): Response
    {
        return Inertia::render('Simpul/Form', [
            'simpul' => $simpul->only(['id', 'nama', 'moda', 'kabupaten_kota']),
            'modaOptions' => Moda::options(),
        ]);
    }

    public function update(SimpulRequest $request, Simpul $simpul): RedirectResponse
    {
        $simpul->update($request->validated());

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul diperbarui.');
    }

    public function nonaktifkan(Simpul $simpul): RedirectResponse
    {
        $simpul->update(['is_active' => false]);

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul dinonaktifkan.');
    }

    public function aktifkan(Simpul $simpul): RedirectResponse
    {
        $simpul->update(['is_active' => true]);

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul diaktifkan kembali.');
    }
}
