<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 🟢 Disesuaikan agar bisa menerima input Username (bukan hanya format email)
            'email' => ['required', 'string'], 
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
{
    $this->ensureIsNotRateLimited();

    $loginInput = $this->input('email');
    $password   = $this->input('password');

    // 1. Deteksi input berupa Email atau Username
    $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    // 2. Cari User di Database
    $user = \App\Models\User::where($fieldType, strtolower(trim($loginInput)))->first();

    // 3. Jika User TIDAK ditemukan
    if (! $user) {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'email' => __('Email / Username tidak terdaftar dalam sistem.'),
        ]);
    }

    // 4. 🔒 PERIKSA STATUS AKTIF TERLEBIH DAHULU (GUARDRAIL AKUN DIBEKUKAN)
    if (! $user->is_active) {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'email' => __('Akun Anda telah dinonaktifkan/dibekukan oleh Admin. Silakan hubungi Tim Pengelola SPBE Diskominfo.'),
        ]);
    }

    // 5. Cek Kesesuaian Password
    if (! \Illuminate\Support\Facades\Hash::check($password, $user->password)) {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'email' => __('Password yang Anda masukkan salah.'),
        ]);
    }

    // 6. Login Berhasil
    \Illuminate\Support\Facades\Auth::login($user, $this->boolean('remember'));
    RateLimiter::clear($this->throttleKey());
}

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}