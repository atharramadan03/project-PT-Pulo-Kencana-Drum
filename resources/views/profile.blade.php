<x-app-layout>
    <div class="space-y-6">
        <div data-gsap-header class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-foreground">Profil Pengguna</h1>
                <p class="mt-0.5 text-xs text-muted-foreground">Kelola informasi identitas akun dan perbarui kata sandi</p>
            </div>
            <span class="badge badge-soft w-fit font-semibold">
                {{ auth()->user()->label_level }}
            </span>
        </div>

        <div
            data-gsap-panel
            x-data="{
                name: @js(auth()->user()->nama_pengguna),
                username: @js(auth()->user()->username ?? ''),
                email: @js(auth()->user()->email),
                initials: @js(auth()->user()->initials)
            }"
            @profile-updated.window="
                if ($event.detail.name) name = $event.detail.name;
                if ($event.detail.username !== undefined) username = $event.detail.username;
                if ($event.detail.email) email = $event.detail.email;
                if ($event.detail.initials) initials = $event.detail.initials;
            "
            class="card flex flex-col items-start justify-between gap-4 p-5 sm:flex-row sm:items-center"
        >
            <div class="flex items-center gap-3.5">
                <div class="avatar avatar-lg bg-primary font-semibold text-primary-foreground" x-text="initials">
                    {{ auth()->user()->initials }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-semibold text-foreground" x-text="name">{{ auth()->user()->nama_pengguna }}</h2>
                        <span class="badge badge-soft">{{ auth()->user()->label_level }}</span>
                    </div>
                    <p class="mt-0.5 text-xs text-muted-foreground">
                        <span x-show="username" class="font-medium text-foreground" x-text="'@' + username">{{ auth()->user()->username ? '@' . auth()->user()->username : '' }}</span>
                        <span x-show="username" class="mx-1 text-border">&bull;</span>
                        <span x-text="email">{{ auth()->user()->email }}</span>
                    </p>
                </div>
            </div>

            <span class="badge badge-success">
                Status: {{ ucfirst(auth()->user()->status_akun ?? 'aktif') }}
            </span>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
            <div data-gsap-panel class="card overflow-hidden">
                <livewire:profile.update-profile-information-form />
            </div>

            <div data-gsap-panel class="card overflow-hidden">
                <livewire:profile.update-password-form />
            </div>
        </div>
    </div>
</x-app-layout>
