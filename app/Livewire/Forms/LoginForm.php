<?php

namespace App\Livewire\Forms;

use App\Models\Pengguna;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;

class LoginForm extends Form
{
    #[Validate('required', message: 'Username atau alamat email wajib diisi.')]
    #[Validate('string')]
    public string $email = '';

    #[Validate('required', message: 'Kata sandi akun wajib diisi.')]
    #[Validate('string')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $remember = false;

    /**
     * Autentikasi akun berdasarkan Email, Username, atau Nama Pengguna.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $loginInput = trim($this->email);
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $authenticated = Auth::attempt([
            $fieldType => $loginInput,
            'password' => $this->password,
        ], $this->remember);

        if (! $authenticated && $fieldType === 'username') {
            $authenticated = Auth::attempt([
                'nama_pengguna' => $loginInput,
                'password' => $this->password,
            ], $this->remember);
        }

        if (! $authenticated) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.email' => 'Username, email, atau kata sandi tidak sesuai.',
            ]);
        }

        /** @var Pengguna|null $user */
        $user = Auth::user();
        if ($user && $user->status_akun !== 'aktif') {
            Auth::logout();

            throw ValidationException::withMessages([
                'form.email' => 'Akun Anda sedang dinonaktifkan. Hubungi Owner perusahaan.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'form.email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}
