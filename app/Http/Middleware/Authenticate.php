<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Tentukan ke mana user diarahkan kalau belum login.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // 🔐 arahkan ke halaman login rahasia dengan key
        return route('login', ['key' => 'dishubkalteng2025']);

        // atau, kalau kamu mau fallback ke landing jika route login error:
        // return route('landing');
    }
}
