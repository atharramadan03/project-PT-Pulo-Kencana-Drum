<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest', ['title' => 'Konfirmasi Kata Sandi'])] class extends Component
{
    public string $password = '';

    /**
     * Confirm the current user's password.
     */
    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => Auth::user()->email,
            'password' => $this->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex min-h-screen items-center justify-center bg-background p-4 text-foreground">
    <div class="card w-full max-w-md">
        <div class="card-header">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                    <x-application-logo class="h-5 w-5" />
                </span>
                <div>
                    <h1 class="card-title text-base">Konfirmasi Kata Sandi</h1>
                    <p class="card-desc">Area aman sistem PT Pulo Kencana Drum Industri.</p>
                </div>
            </div>
        </div>
        <div class="card-content space-y-4">
            <p class="text-sm text-muted-foreground">
                Silakan konfirmasi kata sandi Anda sebelum melanjutkan ke bagian ini.
            </p>

            <form wire:submit="confirmPassword" class="space-y-4">
                <div class="space-y-1.5">
                    <x-input-label for="password" value="Kata Sandi" />
                    <x-text-input wire:model="password" id="password" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="flex justify-end">
                    <x-primary-button>Konfirmasi</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>

