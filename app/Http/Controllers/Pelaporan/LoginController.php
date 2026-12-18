<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    /** Peran yang boleh masuk ke area pengelolaan Pelaporan. */
    public const PERAN_PENGELOLA = ['admin-pelaporan', 'superadmin'];

    /** Semua peran yang boleh masuk lewat /login-pelaporan. */
    public const PERAN_LOGIN = ['admin-pelaporan', 'superadmin', 'operator-simpul', 'operator-posko'];

    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()?->hasAnyRole(self::PERAN_LOGIN)) {
            return $this->tujuan($request->user());
        }

        return Inertia::render('Auth/Login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $data['username'])->first();

        // Pesan sama untuk username salah dan password salah, supaya username tidak bisa ditebak.
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['username' => 'Username atau password salah.']);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages(['username' => 'Akun Anda dinonaktifkan. Hubungi Admin Pelaporan.']);
        }

        if (! $user->hasAnyRole(self::PERAN_LOGIN)) {
            throw ValidationException::withMessages(['username' => 'Akun Anda tidak memiliki akses ke halaman ini.']);
        }

        if ($user->hasRole('operator-simpul')) {
            if (! $user->simpul) {
                throw ValidationException::withMessages(['username' => 'Akun Anda belum terikat ke Simpul. Hubungi Admin Pelaporan.']);
            }
            if (! $user->simpul->is_active) {
                throw ValidationException::withMessages(['username' => 'Simpul Anda dinonaktifkan. Hubungi Admin Pelaporan.']);
            }
        }

        if ($user->hasRole('operator-posko') && ! $user->kabupaten_kota_id) {
            throw ValidationException::withMessages(['username' => 'Akun Anda belum terikat ke kabupaten/kota. Hubungi Admin Pelaporan.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->tujuan($user);
    }

    private function tujuan(User $user): RedirectResponse
    {
        return match (true) {
            $user->hasRole('operator-simpul') => redirect()->route('pelaporan.beranda'),
            $user->hasRole('operator-posko') => redirect()->route('pelaporan.posko.beranda'),
            default => redirect()->route('pelaporan.simpul.index'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pelaporan.login');
    }
}
