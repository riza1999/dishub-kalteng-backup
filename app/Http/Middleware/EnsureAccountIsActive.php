<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Mengeluarkan akun (atau Simpul operator) yang dinonaktifkan saat sesinya masih berjalan. */
class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Akun nonaktif, atau Operator Simpul yang Simpul-nya sudah dinonaktifkan.
        if ($user && (! $user->is_active || ($user->hasRole('operator-simpul') && ! $user->simpul?->is_active))) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('pelaporan.login');
        }

        return $next($request);
    }
}
