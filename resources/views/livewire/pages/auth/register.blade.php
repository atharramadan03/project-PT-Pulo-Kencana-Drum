<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest', ['title' => 'Registrasi Akun'])] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex min-h-[calc(100vh-var(--ticker-h,0px))] items-center justify-center bg-background p-4 text-foreground">
    <div class="card w-full max-w-md">
        <div class="card-header">
            <h1 class="card-title text-base">Registrasi Akun</h1>
            <p class="card-desc">Buat akun baru PT Pulo Kencana Drum Industri</p>
        </div>
        <div class="card-content">
            <form wire:submit="register" class="space-y-4">
                <div class="space-y-1.5">
                    <x-input-label for="name" value="Nama Lengkap" />
                    <x-text-input wire:model="name" id="name" type="text" name="name" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div class="space-y-1.5">
                    <x-input-label for="email" value="Email" />
                    <x-text-input wire:model="email" id="email" type="email" name="email" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <div class="space-y-1.5">
                    <x-input-label for="password" value="Kata Sandi" />
                    <x-text-input wire:model="password" id="password" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div class="space-y-1.5">
                    <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
                    <x-text-input wire:model="password_confirmation" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" />
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a class="text-xs font-medium text-primary hover:underline" href="{{ route('login') }}" wire:navigate>
                        Sudah punya akun? Masuk
                    </a>
                    <x-primary-button>Daftar</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</div>

