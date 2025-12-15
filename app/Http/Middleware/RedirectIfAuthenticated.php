<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();

                // Role dari Spatie Permission
                if ($user->hasRole('superadmin')) {
                    return redirect()->route('superadmin.dashboard');
                }

                if ($user->hasRole('admin')) {
                    return redirect()->route('admin.dashboard');
                }

                // Kalau user biasa
                return redirect()->route('landing');
            }
        }

        return $next($request);
    }
}
