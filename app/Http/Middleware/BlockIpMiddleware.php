<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class BlockIpMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        // Cek apakah IP sedang diblokir
        $blocked = DB::table('rate_limit_logs')
            ->where('ip', $ip)
            ->whereNotNull('blocked_until')
            ->where('blocked_until', '>', now())
            ->orderByDesc('blocked_until')
            ->first();

        if ($blocked) {
            return response()->view('errors.blocked', [
                'ip' => $ip,
                'until' => $blocked->blocked_until,
            ], 429);
        }

        return $next($request);
    }
}
