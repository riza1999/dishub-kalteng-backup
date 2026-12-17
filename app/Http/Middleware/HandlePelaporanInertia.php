<?php

namespace App\Http\Middleware;

use Inertia\Middleware;

/**
 * Middleware Inertia khusus modul Pelaporan Transportasi.
 * Dipasang per-route (bukan global) supaya halaman Blade/Livewire tidak tersentuh.
 */
class HandlePelaporanInertia extends Middleware
{
    protected $rootView = 'pelaporan';
}
