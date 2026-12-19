<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

/**
 * Middleware Inertia khusus modul Pelaporan Transportasi.
 * Dipasang per-route (bukan global) supaya halaman Blade/Livewire tidak tersentuh.
 */
class HandlePelaporanInertia extends Middleware
{
    protected $rootView = 'pelaporan';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => fn () => $request->user() ? [
                'name' => $request->user()->name,
                'roles' => $request->user()->getRoleNames(),
            ] : null,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'warning' => fn () => $request->session()->get('warning'),
            ],
        ];
    }
}
