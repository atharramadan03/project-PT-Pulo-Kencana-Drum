<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest', ['title' => 'Masuk Sistem'])] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $user = auth()->user();
        if ($user && $user->isOwner()) {
            $this->redirectIntended(default: route('owner.dashboard', absolute: false), navigate: true);

            return;
        }

        $this->redirectIntended(default: route('gudang.dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-950 px-4 py-8 sm:px-6">
    <img
        src="{{ asset('images/fotoPT.png') }}"
        alt="Pabrik dan Kantor PT Pulo Kencana Drum Industri"
        class="absolute inset-0 h-full w-full object-cover object-center"
    />
    <div aria-hidden="true" class="absolute inset-0 bg-slate-950/65"></div>
    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-br from-slate-950/75 via-slate-900/45 to-black/75"></div>

    <div data-gsap-panel class="relative z-10 w-full max-w-[430px] rounded-2xl bg-white p-7 text-slate-900 shadow-2xl ring-1 ring-black/10 sm:p-9">
        <div class="flex items-center gap-3.5">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-sm">
                <x-application-logo class="h-6 w-6" />
            </span>
            <div class="leading-tight">
                <span class="block text-base font-bold tracking-tight text-slate-900">
                    {{ config('kenanga.brand.workspace') }} {{ config('kenanga.brand.description') }}
                </span>
                <span class="mt-0.5 block text-xs font-medium text-slate-500">
                    PT Pulo Kencana Drum Industri
                </span>
            </div>
        </div>

        <div class="mt-6">
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Masuk ke akun Anda</h1>
            <p class="mt-1 text-sm text-slate-500">Sistem Manajemen Gudang Drum (Owner &amp; Gudang)</p>
        </div>

        <x-auth-session-status class="mt-4" :status="session('status')" />

        <form wire:submit="login" class="mt-6 space-y-4" novalidate>
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-semibold text-slate-700">Username atau Email</label>
                <input
                    wire:model="form.email"
                    id="email"
                    type="text"
                    name="email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Contoh: owner_pkdi atau admin_gudang"
                    class="h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                />
                <x-input-error :messages="$errors->get('form.email')" class="mt-1" />
            </div>

            <div class="space-y-1.5" x-data="{ showPassword: false }">
                <label for="password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                <div class="relative flex items-center">
                    <input
                        wire:model="form.password"
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="h-11 w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-11 text-sm text-slate-900 placeholder:text-slate-400 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 flex min-w-[44px] cursor-pointer items-center justify-center px-3 text-slate-500 transition-colors hover:text-slate-800"
                        title="Tampilkan atau sembunyikan kata sandi"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                    >
                        <span x-show="!showPassword"><x-icon name="eye" class="h-4 w-4" /></span>
                        <span x-show="showPassword" x-cloak><x-icon name="eye-off" class="h-4 w-4" /></span>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('form.password')" class="mt-1" />
            </div>

            <div class="flex items-center justify-between gap-2 pt-0.5">
                <label for="remember" class="inline-flex min-h-[44px] cursor-pointer select-none items-center gap-2 text-xs font-medium text-slate-700">
                    <input
                        wire:model="form.remember"
                        id="remember"
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-slate-300 accent-primary"
                    />
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-semibold text-primary hover:underline">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <button
                type="submit"
                class="flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground shadow-sm transition-colors hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:ring-offset-2 disabled:opacity-60"
                wire:loading.attr="disabled"
                wire:target="login"
            >
                <span wire:loading wire:target="login" class="spinner"></span>
                <span>Masuk Sistem</span>
            </button>
        </form>

        <div class="mt-6 border-t border-slate-200 pt-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} PT Pulo Kencana Drum Industri
        </div>
    </div>
</div>
