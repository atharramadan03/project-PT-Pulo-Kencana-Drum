<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';
    public string $password_confirmation = '';

    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ], [
                'password.required' => 'Password baru wajib diisi.',
                'password.min' => 'Password baru minimal harus :min karakter.',
                'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            ]);
        } catch (ValidationException $e) {
            $this->reset('password', 'password_confirmation');

            throw $e;
        }

        $user = Auth::user();
        $user->update([
            'password' => $validated['password'],
        ]);

        $this->reset('password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section x-data="{ showNewPassword: false, showConfirmPassword: false }">
    <div class="flex items-center gap-3 border-b px-6 py-4">
        <span class="avatar avatar-sm avatar-warning">
            <x-icon name="lock" class="h-4 w-4" />
        </span>
        <div>
            <h2 class="card-title text-sm">Ganti Password Baru</h2>
            <p class="card-desc text-xs">Buat password baru (minimal 8 karakter) dan konfirmasi secara langsung</p>
        </div>
    </div>

    <form wire:submit="updatePassword" class="space-y-4 p-6">
        <div class="space-y-1.5">
            <label for="update_password_password" class="label block text-xs">
                Password Baru <span class="text-danger">*</span> <span class="font-normal text-muted-foreground">(Minimal 8 karakter)</span>
            </label>
            <div class="relative">
                <input
                    wire:model="password"
                    id="update_password_password"
                    name="password"
                    :type="showNewPassword ? 'text' : 'password'"
                    placeholder="Masukkan password baru (min. 8 karakter)"
                    class="input pr-9"
                    autocomplete="new-password"
                    required
                />
                <button type="button" @click="showNewPassword = !showNewPassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-muted-foreground hover:text-foreground cursor-pointer" tabindex="-1">
                    <x-icon name="eye" class="h-4 w-4" x-show="!showNewPassword" />
                    <x-icon name="eye-off" class="h-4 w-4" x-show="showNewPassword" x-cloak />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="space-y-1.5">
            <label for="update_password_password_confirmation" class="label block text-xs">
                Konfirmasi Password Baru <span class="text-danger">*</span>
            </label>
            <div class="relative">
                <input
                    wire:model="password_confirmation"
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    :type="showConfirmPassword ? 'text' : 'password'"
                    placeholder="Ulangi password baru"
                    class="input pr-9"
                    autocomplete="new-password"
                    required
                />
                <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute inset-y-0 right-0 flex items-center pr-3 text-muted-foreground hover:text-foreground cursor-pointer" tabindex="-1">
                    <x-icon name="eye" class="h-4 w-4" x-show="!showConfirmPassword" />
                    <x-icon name="eye-off" class="h-4 w-4" x-show="showConfirmPassword" x-cloak />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t pt-4">
            <x-action-message class="inline-flex items-center gap-1.5 rounded-md border border-success/25 bg-success-soft px-2.5 py-1 text-xs font-medium text-success" on="password-updated">
                <x-icon name="circle-check" class="h-3.5 w-3.5 text-success" />
                <span>Password baru berhasil disimpan!</span>
            </x-action-message>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="updatePassword"
                class="btn btn-primary btn-sm ml-auto cursor-pointer"
            >
                <span wire:loading wire:target="updatePassword" class="spinner h-3.5 w-3.5"></span>
                <span wire:loading.remove wire:target="updatePassword">Simpan Password Baru</span>
                <span wire:loading wire:target="updatePassword">Menyimpan...</span>
            </button>
        </div>
    </form>
</section>

