<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\AkunRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AdminPelaporanController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('AdminPelaporan/Index', [
            'admins' => User::role('admin-pelaporan')->orderBy('name')->get()
                ->map(fn (User $u) => $u->only(['id', 'name', 'username', 'is_active'])),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('AdminPelaporan/Form');
    }

    public function store(AkunRequest $request): RedirectResponse
    {
        User::create($request->validated())->assignRole('admin-pelaporan');

        return redirect()->route('pelaporan.admin-pelaporan.index')->with('success', 'Admin Pelaporan ditambahkan.');
    }
}
