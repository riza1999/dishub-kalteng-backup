<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\BlockIpMiddleware;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\RedirectIfWrongRole;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            // Custom Middleware
            'auth' => Authenticate::class,
            'redirect.authenticated' => RedirectIfAuthenticated::class,
            'redirect.wrongrole' => RedirectIfWrongRole::class,
            'block.ip' => BlockIpMiddleware::class, // 🔒 IP auto blocker

            // Bawaan Laravel
            'account.active' => EnsureAccountIsActive::class,
            'verified' => EnsureEmailIsVerified::class,

            // Spatie Role-Permission
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        // Callback server ke server dari MediaMTX tidak membawa token CSRF.
        $middleware->preventRequestForgery(except: ['internal/relay/otorisasi']);

        // block.ip harus jalan sebelum throttle; urutan bawaan Laravel menaruh throttle lebih dulu.
        $middleware->prependToPriorityList(
            before: \Illuminate\Routing\Middleware\ThrottleRequests::class,
            prepend: BlockIpMiddleware::class,
        );

        /*
        |--------------------------------------------------------------------------
        | 🔐 RATE LIMITER (Throttle) + AUTO BLOCKER
        |--------------------------------------------------------------------------
        | Login = 15/min per IP (+5/min per username), Public = 120/min, API = 60/min
        */
        app()->booted(function () {
            $limiters = [
                'login' => ['limit' => 15, 'block' => 5],
                'public' => ['limit' => 120, 'block' => 5],
                'api' => ['limit' => 60, 'block' => 5],
            ];

            foreach ($limiters as $type => $config) {
                RateLimiter::for($type, function (Request $request) use ($type, $config) {
                    // Saat development (APP_ENV=local) throttle dan auto-blocker dimatikan.
                    if (app()->environment('local')) {
                        return Limit::none();
                    }

                    $ip = $request->ip();
                    // Pengguna yang sudah login dihitung per akun, supaya yang berbagi IP (kantor, CGNAT) tidak saling menghambat.
                    $user = $request->user();
                    $key = $user ? "{$type}:user:{$user->id}" : "{$type}:{$ip}";
                    $limit = Limit::perMinute($config['limit'])->by($key);

                    // Jika melewati limit
                    // Kunci hitungan di middleware throttle adalah md5(namaLimiter.kunci), bukan kunci mentah.
                    if (RateLimiter::tooManyAttempts(md5($type.$key), $limit->maxAttempts)) {
                        $violations = DB::table('rate_limit_logs')
                            ->where('ip', $ip)
                            ->where('type', $type)
                            ->where('created_at', '>=', now()->subMinutes(5))
                            ->count();

                        // Jika sudah 10x melanggar dalam 5 menit => blokir
                        DB::table('rate_limit_logs')->insert([
                            'ip' => $ip,
                            'type' => $type,
                            'user_agent' => $request->userAgent(),
                            'created_at' => now(),
                            'blocked_until' => $violations >= 10
                                ? now()->addMinutes($config['block'])
                                : null,
                        ]);
                    }

                    // Login: tambahan batas per username (5/menit) agar tebak password tetap tertahan walau limit IP longgar.
                    $username = $request->input('username') ?? $request->input('email');
                    if ($type === 'login' && is_string($username) && $username !== '') {
                        return [
                            $limit,
                            Limit::perMinute(5)->by('login:username:'.mb_strtolower($username)),
                        ];
                    }

                    return $limit;
                });
            }
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom 404
        $exceptions->render(function (NotFoundHttpException $e) {
            return response()->view('errors.404', [], 404);
        });

        // Custom 403
        $exceptions->render(function (HttpException $e) {
            if ($e->getStatusCode() === 403) {
                return response()->view('errors.403', [], 403);
            }
        });

        // Custom 429
        $exceptions->render(function (HttpException $e) {
            if ($e->getStatusCode() === 429) {
                return response()->view('errors.429', [], 429);
            }
        });
    })
    ->create();
