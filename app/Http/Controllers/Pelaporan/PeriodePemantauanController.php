<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\PeriodePemantauanRequest;
use App\Models\PeriodePemantauan;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PeriodePemantauanController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Periode/Index', [
            'periodes' => PeriodePemantauan::with('periodePembanding')
                ->orderByDesc('tanggal_mulai')->orderByDesc('id')->get()
                ->map(fn (PeriodePemantauan $p) => $p->toOpsi() + [
                    'periode_pembanding_id' => $p->periode_pembanding_id,
                    'pembanding' => $p->periodePembanding?->nama,
                ])->all(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Periode/Form', ['periode' => null, 'kandidatPembanding' => $this->kandidat()]);
    }

    /** Pilihan Periode Pembanding: periode lain, terbaru dulu. */
    private function kandidat(?PeriodePemantauan $kecuali = null): array
    {
        return PeriodePemantauan::when($kecuali, fn ($q) => $q->whereKeyNot($kecuali->id))
            ->orderByDesc('tanggal_mulai')->orderByDesc('id')->get()
            ->map(fn (PeriodePemantauan $p) => $p->toOpsi())->all();
    }

    public function store(PeriodePemantauanRequest $request): RedirectResponse
    {
        PeriodePemantauan::create($request->validated());

        return redirect()->route('pelaporan.periode.index')->with('success', 'Periode Pemantauan ditambahkan.');
    }

    public function edit(PeriodePemantauan $periode): Response
    {
        return Inertia::render('Periode/Form', [
            'periode' => $periode->toOpsi() + ['periode_pembanding_id' => $periode->periode_pembanding_id],
            'kandidatPembanding' => $this->kandidat($periode),
        ]);
    }

    public function update(PeriodePemantauanRequest $request, PeriodePemantauan $periode): RedirectResponse
    {
        $periode->update($request->validated());

        return redirect()->route('pelaporan.periode.index')->with('success', 'Periode Pemantauan diperbarui.');
    }

    public function destroy(PeriodePemantauan $periode): RedirectResponse
    {
        $periode->delete();

        return redirect()->route('pelaporan.periode.index')->with('success', 'Periode Pemantauan dihapus.');
    }
}
