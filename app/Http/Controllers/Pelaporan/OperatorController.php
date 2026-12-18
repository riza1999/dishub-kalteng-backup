<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\AkunRequest;
use App\Models\Simpul;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OperatorController extends Controller
{
    public function index(Simpul $simpul): Response
    {
        return Inertia::render('Operator/Index', [
            'simpul' => $simpul->only(['id', 'nama']),
            'operators' => $simpul->operators()->role('operator-simpul')->orderBy('name')->get()
                ->map(fn (User $u) => $u->only(['id', 'name', 'username', 'is_active'])),
        ]);
    }

    public function create(Simpul $simpul): Response
    {
        return Inertia::render('Operator/Form', ['simpul' => $simpul->only(['id', 'nama'])]);
    }

    public function store(AkunRequest $request, Simpul $simpul): RedirectResponse
    {
        $operator = User::create([...$request->validated(), 'simpul_id' => $simpul->id]);
        $operator->assignRole('operator-simpul');

        return $this->kembali($simpul->id, 'Operator Simpul ditambahkan.');
    }

    public function resetPassword(Request $request, int $operator): RedirectResponse
    {
        $operator = $this->operator($operator);
        $data = $request->validate(['password' => ['required', 'string', 'min:8', 'max:255']]);
        $operator->update(['password' => $data['password']]);

        return $this->kembali($operator, 'Password diatur ulang.');
    }

    public function nonaktifkan(int $operator): RedirectResponse
    {
        $operator = $this->operator($operator);
        $operator->update(['is_active' => false]);

        return $this->kembali($operator, 'Akun dinonaktifkan.');
    }

    public function aktifkan(int $operator): RedirectResponse
    {
        $operator = $this->operator($operator);
        $operator->update(['is_active' => true]);

        return $this->kembali($operator, 'Akun diaktifkan kembali.');
    }

    /** Hanya akun Operator Simpul dan Operator Posko yang bisa dikelola lewat sini, bukan akun peran lain. */
    private function operator(int $id): User
    {
        return User::role(['operator-simpul', 'operator-posko'])->findOrFail($id);
    }

    private function kembali(User|int $operator, string $pesan): RedirectResponse
    {
        $tujuan = $operator instanceof User && $operator->hasRole('operator-posko')
            ? redirect()->route('pelaporan.operator-posko.index')
            : redirect()->route('pelaporan.simpul.operator.index', $operator instanceof User ? $operator->simpul_id : $operator);

        return $tujuan->with('success', $pesan);
    }
}
