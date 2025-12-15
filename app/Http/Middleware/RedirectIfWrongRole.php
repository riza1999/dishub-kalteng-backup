<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfWrongRole
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('landing');
        }

        $user = Auth::user();
        $path = $request->path(); // contoh: "superadmin/dashboard"

        // deteksi prefix awal URL
        $isSuperAdminPath = str_starts_with($path, 'superadmin');
        $isAdminPath = str_starts_with($path, 'admin');

        // kalau bukan role yang cocok, arahkan ke dashboard yang benar
        if ($isSuperAdminPath && !$user->hasRole('superadmin')) {
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('landing');
        }

        if ($isAdminPath && !$user->hasRole('admin')) {
            if ($user->hasRole('superadmin')) {
                return redirect()->route('superadmin.dashboard');
            }
            return redirect()->route('landing');
        }

        // kalau sudah benar, lanjut aja
        return $next($request);
    }
}
