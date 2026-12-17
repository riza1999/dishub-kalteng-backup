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
            'flash' => ['success' => fn () => $request->session()->get('success')],
        ];
    }
}
