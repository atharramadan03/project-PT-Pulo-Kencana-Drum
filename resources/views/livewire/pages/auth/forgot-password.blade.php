<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest', ['title' => 'Pemulihan Kata Sandi'])] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div class="grid min-h-[calc(100vh-var(--ticker-h,0px))] lg:grid-cols-2 bg-background text-foreground">
    <div class="relative flex flex-col justify-center bg-card px-6 py-12 sm:px-12 lg:px-16">
        <button type="button" data-theme-toggle aria-label="Ganti tema" class="btn btn-outline btn-icon absolute right-4 top-4 cursor-pointer">
            <svg class="h-4 w-4" aria-hidden="true"><use class="js-theme-icon" href="{{ asset('icons.svg') }}#i-moon"/></svg>
        </button>

        <div class="mx-auto w-full max-w-sm">
            <a href="{{ route('login') }}" wire:navigate class="mb-6 inline-flex items-center gap-2 text-xs font-medium text-muted-foreground hover:text-primary transition-colors">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                <span>Kembali ke Halaman Login</span>
            </a>

            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-sm">
                    <x-application-logo class="h-6 w-6" />
                </span>
                <div class="leading-tight">
                    <span class="block text-base font-semibold text-foreground">{{ config('kenanga.brand.workspace') }}</span>
                    <span class="block text-xs text-muted-foreground">{{ config('kenanga.brand.description') }}</span>
                </div>
            </div>

            <h1 class="mt-8 text-2xl font-semibold tracking-tight text-foreground">Pemulihan Kata Sandi</h1>
            <p class="mt-1 text-sm text-muted-foreground">Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>

            <x-auth-session-status class="mt-4" :status="session('status')" />

            <form wire:submit="sendPasswordResetLink" class="mt-6 space-y-4">
                <div class="space-y-1.5">
                    <label for="email" class="label block">Alamat Email</label>
                    <input
                        wire:model="email"
                        id="email"
                        type="email"
                        name="email"
                        required
                        autofocus
                        placeholder="Masukkan email akun terdaftar Anda"
                        class="input h-10"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <button type="submit" class="btn btn-primary h-10 w-full cursor-pointer" wire:loading.attr="disabled" wire:target="sendPasswordResetLink">
                    <span wire:loading wire:target="sendPasswordResetLink" class="spinner"></span>
                    <span>Kirim Tautan Reset Password</span>
                </button>

                <a href="{{ route('login') }}" wire:navigate class="btn btn-outline h-10 w-full">
                    Batal & Kembali ke Login
                </a>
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
                “Keamanan akses akun operasional terjaga dengan pemulihan kata sandi terverifikasi.”
            </blockquote>
            <figcaption class="mt-4 text-sm text-white/75">Divisi IT & Administrasi PT PKDI</figcaption>
        </figure>
    </div>
</div>

