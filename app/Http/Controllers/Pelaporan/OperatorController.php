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
        $operator = $this->operatorSimpul($operator);
        $data = $request->validate(['password' => ['required', 'string', 'min:8', 'max:255']]);
        $operator->update(['password' => $data['password']]);

        return $this->kembali($operator->simpul_id, 'Password diatur ulang.');
    }

    public function nonaktifkan(int $operator): RedirectResponse
    {
        $operator = $this->operatorSimpul($operator);
        $operator->update(['is_active' => false]);

        return $this->kembali($operator->simpul_id, 'Akun dinonaktifkan.');
    }

    public function aktifkan(int $operator): RedirectResponse
    {
        $operator = $this->operatorSimpul($operator);
        $operator->update(['is_active' => true]);

        return $this->kembali($operator->simpul_id, 'Akun diaktifkan kembali.');
    }

    /** Hanya akun Operator Simpul yang bisa dikelola lewat sini, bukan akun peran lain. */
    private function operatorSimpul(int $id): User
    {
        return User::role('operator-simpul')->findOrFail($id);
    }

    private function kembali(int $simpulId, string $pesan): RedirectResponse
    {
        return redirect()->route('pelaporan.simpul.operator.index', $simpulId)->with('success', $pesan);
    }
}
