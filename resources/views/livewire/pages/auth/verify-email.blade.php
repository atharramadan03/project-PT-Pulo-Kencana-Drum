<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest', ['title' => 'Verifikasi Email'])] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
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
                    <h1 class="card-title text-base">Verifikasi Alamat Email</h1>
                    <p class="card-desc">Akun Operasional PT Pulo Kencana Drum Industri</p>
                </div>
            </div>
        </div>
        <div class="card-content space-y-4">
            <p class="text-sm text-muted-foreground">
                Silakan verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan. Jika belum menerima email, Anda dapat meminta pengiriman ulang.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success text-xs font-medium text-success">
                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                </div>
            @endif

            <div class="flex items-center justify-between gap-3 pt-2">
                <x-primary-button wire:click="sendVerification">
                    Kirim Ulang Verifikasi
                </x-primary-button>

                <button wire:click="logout" type="button" class="btn btn-outline btn-sm cursor-pointer">
                    Keluar
                </button>
            </div>
        </div>
    </div>
</div>

