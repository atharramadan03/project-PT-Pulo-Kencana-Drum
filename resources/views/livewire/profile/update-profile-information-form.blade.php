<?php

use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $nama_pengguna = '';

    public string $username = '';

    public string $email = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->nama_pengguna = $user->nama_pengguna;
        $this->username = $user->username ?? '';
        $this->email = $user->email;
    }

    public function updateProfileInformation(): void
    {
        /** @var Pengguna $user */
        $user = Auth::user();

        $validated = $this->validate([
            'nama_pengguna' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:80', Rule::unique(Pengguna::class, 'username')->ignore($user->id_pengguna, 'id_pengguna')],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', Rule::unique(Pengguna::class, 'email')->ignore($user->id_pengguna, 'id_pengguna')],
        ], [
            'nama_pengguna.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username login wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch(
            'profile-updated',
            name: $user->nama_pengguna,
            username: $user->username ?? '',
            email: $user->email,
            initials: $user->initials
        );
    }

    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <div class="flex items-center gap-3 border-b px-6 py-4">
        <span class="avatar avatar-sm bg-soft text-soft-foreground">
            <x-icon name="user" class="h-4 w-4" />
        </span>
        <div>
            <h2 class="card-title text-sm">Informasi Profil</h2>
            <p class="card-desc text-xs">Perbarui nama lengkap, username, dan alamat email akun Anda</p>
        </div>
    </div>

    <form wire:submit="updateProfileInformation" class="space-y-4 p-6">
        <div class="space-y-1.5">
            <label for="nama_pengguna" class="label block text-xs">
                Nama Lengkap <span class="text-danger">*</span>
            </label>
            <input wire:model="nama_pengguna" id="nama_pengguna" name="nama_pengguna" type="text" placeholder="Masukkan nama lengkap" class="input" required autofocus autocomplete="name" />
            <x-input-error class="mt-1" :messages="$errors->get('nama_pengguna')" />
        </div>

        <div class="space-y-1.5">
            <label for="username" class="label block text-xs">
                Username Login <span class="text-danger">*</span>
            </label>
            <input wire:model="username" id="username" name="username" type="text" placeholder="Contoh: admin_gudang" class="input" required autocomplete="username" />
            <p class="field-help">Dapat digunakan untuk login selain menggunakan alamat email.</p>
            <x-input-error class="mt-1" :messages="$errors->get('username')" />
        </div>

        <div class="space-y-1.5">
            <label for="email" class="label block text-xs">
                Alamat Email <span class="text-danger">*</span>
            </label>
            <input wire:model="email" id="email" name="email" type="email" placeholder="Masukkan alamat email resmi" class="input" required autocomplete="email" />
            <x-input-error class="mt-1" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn btn-primary min-h-[44px] cursor-pointer" wire:loading.attr="disabled">
                <span wire:loading wire:target="updateProfileInformation" class="spinner"></span>
                <span>Simpan Perubahan</span>
            </button>

            <x-action-message class="text-xs font-medium text-success" on="profile-updated">
                Profil berhasil diperbarui.
            </x-action-message>
        </div>
    </form>
</section>
