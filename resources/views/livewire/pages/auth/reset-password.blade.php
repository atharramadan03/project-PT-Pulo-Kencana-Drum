<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest', ['title' => 'Atur Kata Sandi Baru'])] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="grid min-h-screen lg:grid-cols-2 bg-background text-foreground">
    <div class="relative flex flex-col justify-center bg-card px-6 py-12 sm:px-12 lg:px-16">
        <button type="button" data-theme-toggle aria-label="Ganti tema" class="btn btn-outline btn-icon absolute right-4 top-4 cursor-pointer">
            <svg class="h-4 w-4" aria-hidden="true"><use class="js-theme-icon" href="{{ asset('icons.svg') }}#i-moon"/></svg>
        </button>

        <div class="mx-auto w-full max-w-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-sm">
                    <x-application-logo class="h-6 w-6" />
                </span>
                <div class="leading-tight">
                    <span class="block text-base font-semibold text-foreground">{{ config('kenanga.brand.workspace') }}</span>
                    <span class="block text-xs text-muted-foreground">{{ config('kenanga.brand.description') }}</span>
                </div>
            </div>

            <h1 class="mt-8 text-2xl font-semibold tracking-tight text-foreground">Atur Kata Sandi Baru</h1>
            <p class="mt-1 text-sm text-muted-foreground">Masukkan kata sandi baru yang aman untuk akun operasional Anda.</p>

            <form wire:submit="resetPassword" class="mt-6 space-y-4">
                <div class="space-y-1.5">
                    <label for="email" class="label block">Alamat Email</label>
                    <input wire:model="email" id="email" type="email" name="email" required autofocus autocomplete="username" class="input h-10" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="space-y-1.5" x-data="{ showPassword: false }">
                    <label for="password" class="label block">Kata Sandi Baru</label>
                    <div class="relative flex items-center">
                        <input wire:model="password" id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="input h-10 pr-10" />
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-0 inset-y-0 px-3 flex items-center justify-center text-muted-foreground hover:text-foreground cursor-pointer" tabindex="-1">
                            <span x-show="!showPassword"><x-icon name="eye" class="h-4 w-4" /></span>
                            <span x-show="showPassword" x-cloak><x-icon name="eye-off" class="h-4 w-4" /></span>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="label block">Konfirmasi Kata Sandi Baru</label>
                    <input wire:model="password_confirmation" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="input h-10" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <button type="submit" class="btn btn-primary h-10 w-full cursor-pointer" wire:loading.attr="disabled" wire:target="resetPassword">
                    <span wire:loading wire:target="resetPassword" class="spinner"></span>
                    <span>Simpan Kata Sandi Baru</span>
                </button>
            </form>

            <div class="mt-8 border-t pt-4 text-center text-xs text-muted-foreground">
                © {{ date('Y') }} PT Pulo Kencana Drum Industri. All rights reserved.
            </div>
        </div>
    </div>

    <div class="relative hidden overflow-hidden bg-slate-900 lg:flex lg:flex-col lg:justify-between">
        <img src="{{ asset('images/fotoPT.png') }}" alt="Pabrik & Kantor PT PKDI" class="absolute inset-0 h-full w-full object-cover object-center" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-950/40"></div>
        <div class="relative z-10 flex items-center gap-2 p-10 text-sm font-medium text-white/90">
            <span class="flex h-8 w-8 items-center justify-center rounded-md bg-white/15 backdrop-blur-xs">
                <x-ui.icon name="layers" class="h-4 w-4" />
            </span>
            <span>PT Pulo Kencana Drum Industri</span>
        </div>
        <figure class="relative z-10 max-w-xl p-10 text-white">
            <blockquote class="text-2xl font-medium leading-snug">
                “Sistem Administrasi Operasional Pabrik terintegrasi untuk gudang, pos gerbang, dan keuangan.”
            </blockquote>
            <figcaption class="mt-4 text-sm text-white/75">Divisi Operasional PT PKDI</figcaption>
        </figure>
    </div>
</div>

