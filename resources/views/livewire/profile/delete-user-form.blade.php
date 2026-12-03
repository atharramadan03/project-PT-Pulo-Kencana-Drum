<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ], [
            'password.required' => 'Password akun wajib diisi untuk konfirmasi penghapusan.',
            'password.current_password' => 'Password akun yang Anda masukkan salah.',
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="flex flex-col items-start justify-between gap-4 p-6 sm:flex-row sm:items-center">
    <div>
        <h2 class="card-title text-sm">Hapus Akun Pengguna</h2>
        <p class="card-desc mt-1 text-xs">
            Penghapusan akun bersifat permanen dan hanya dilakukan apabila akun sudah tidak digunakan.
        </p>
    </div>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="btn btn-destructive btn-sm shrink-0 cursor-pointer"
    >
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="space-y-4 p-6">
            <div>
                <h2 class="text-base font-semibold text-foreground">Konfirmasi Hapus Akun</h2>
                <p class="mt-1 text-xs text-muted-foreground">
                    Masukkan password akun Anda untuk mengonfirmasi penghapusan akun secara permanen.
                </p>
            </div>

            <div class="space-y-1.5">
                <label for="delete_account_password" class="label block text-xs">Password</label>
                <input
                    wire:model="password"
                    id="delete_account_password"
                    name="password"
                    type="password"
                    class="input"
                    placeholder="Masukkan password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div class="flex justify-end gap-2 border-t pt-4">
                <button type="button" x-on:click="$dispatch('close')" class="btn btn-outline btn-sm cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="btn btn-destructive btn-sm cursor-pointer">
                    Hapus Permanen
                </button>
            </div>
        </form>
    </x-modal>
</section>

