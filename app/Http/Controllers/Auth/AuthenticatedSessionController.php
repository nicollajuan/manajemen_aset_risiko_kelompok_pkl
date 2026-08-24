<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->input('email');
        $password   = $request->input('password');

        // 1. Tentukan pencarian via Email atau Username
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // 2. Cari User di Database
        $user = User::where($fieldType, strtolower(trim($loginInput)))->first();

        // 3. Jika User TIDAK ditemukan
        if (! $user) {
            throw ValidationException::withMessages([
                'email' => __('Email atau Username tidak terdaftar.'),
            ]);
        }

        // 4. 🔒 LANGSUNG CEK STATUS AKTIF/DIBEKUKAN (GUARDRAIL SPBE)
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => __('Akun Anda telah dinonaktifkan/dibekukan oleh Admin. Silakan hubungi Tim Pengelola SPBE Diskominfo.'),
            ]);
        }

        // 5. Cek Kesesuaian Password
        if (! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => __('Password yang Anda masukkan salah.'),
            ]);
        }

        // 6. Sesi Login Berhasil
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}