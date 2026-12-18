<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\AkunPoskoRequest;
use App\Http\Requests\Pelaporan\UbahOperatorPoskoRequest;
use App\Models\Provinsi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/** Akun Operator Posko, dikelola Admin Pelaporan. Reset password dan aktif/nonaktif lewat OperatorController. */
class OperatorPoskoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('OperatorPosko/Index', [
            'operators' => User::role('operator-posko')->with('kabupatenKota')
                ->join('kabupaten_kotas', 'kabupaten_kotas.id', '=', 'users.kabupaten_kota_id')
                ->orderBy('kabupaten_kotas.nama')->orderBy('users.name')
                ->select('users.*')->get()
                ->map(fn (User $u) => [
                    ...$u->only(['id', 'name', 'username', 'is_active', 'kabupaten_kota_id']),
                    'kabupaten_kota' => $u->kabupatenKota?->nama,
                ]),
            'wilayahOptions' => $this->wilayahOptions(),
        ]);
    }

    public function store(AkunPoskoRequest $request): RedirectResponse
    {
        User::create($request->validated())->assignRole('operator-posko');

        return redirect()->route('pelaporan.operator-posko.index')->with('success', 'Operator Posko ditambahkan.');
    }

    public function update(UbahOperatorPoskoRequest $request, int $operator): RedirectResponse
    {
        User::role('operator-posko')->findOrFail($operator)->update($request->validated());

        return redirect()->route('pelaporan.operator-posko.index')->with('success', 'Operator Posko diubah.');
    }

    /** Pilihan kabupaten/kota: hanya Kalimantan Tengah. */
    private function wilayahOptions(): array
    {
        return Provinsi::where('nama', 'Kalimantan Tengah')->with(['kabupatenKotas' => fn ($q) => $q->orderBy('nama')])->orderBy('kode')->get()
            ->map(fn (Provinsi $p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'kabupaten_kotas' => $p->kabupatenKotas->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama])->values(),
            ])->all();
    }
}
