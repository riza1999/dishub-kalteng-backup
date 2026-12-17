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

    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()?->hasAnyRole(self::PERAN_PENGELOLA)) {
            return redirect()->route('pelaporan.simpul.index');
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

        if (! $user->hasAnyRole(self::PERAN_PENGELOLA)) {
            throw ValidationException::withMessages(['username' => 'Akun Anda tidak memiliki akses ke halaman ini.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pelaporan.simpul.index');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pelaporan.login');
    }
}
