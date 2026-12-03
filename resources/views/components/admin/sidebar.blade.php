@php
    $user = auth()->user();
    $level = $user?->level_akses ?? 'gudang';
    $groups = config('kenanga.navigation_roles.' . $level, []);
    $roleLabel = $user?->label_level ?? 'Admin Gudang';
    $initials = $user?->initials ?? 'PK';
    $homeRoute = $level === 'owner' ? 'owner.dashboard' : 'gudang.dashboard';
@endphp

<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col overflow-hidden border-r bg-sidebar print:hidden" aria-label="Navigasi utama">
    <div class="border-b p-3">
        <a href="{{ route($homeRoute) }}" wire:navigate class="flex w-full items-center gap-2.5 rounded-md p-1.5 text-left transition-colors hover:bg-accent focus-ring">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-sm">
                <x-application-logo class="h-5 w-5" />
            </span>
            <span class="sb-label min-w-0 flex-1 leading-tight">
                <span class="block truncate text-sm font-semibold text-foreground">{{ config('kenanga.brand.workspace') }}</span>
                <span class="block truncate text-[11px] text-muted-foreground">{{ config('kenanga.brand.description') }}</span>
            </span>
        </a>
    </div>

    <nav class="flex-1 space-y-5 overflow-y-auto overflow-x-hidden px-3 pb-4 pt-3">
        @foreach ($groups as $group)
            <div>
                <p class="sb-label mb-1.5 px-2 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">{{ $group['label'] }}</p>
                <ul class="space-y-0.5">
                    @foreach ($group['items'] as $item)
                        <li><x-admin.nav-link :item="$item" /></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="space-y-2 border-t p-3">
        <a href="{{ route('profile') }}" wire:navigate class="flex min-h-[44px] items-center gap-2.5 rounded-md p-2 transition-colors hover:bg-accent focus-ring">
            <span class="avatar avatar-sm">{{ $initials }}</span>
            <span class="sb-label min-w-0 flex-1 leading-tight">
                <span class="block truncate text-sm font-medium text-foreground">{{ $user?->nama_pengguna ?? 'Pengguna' }}</span>
                <span class="block truncate text-xs text-muted-foreground">{{ $roleLabel }}</span>
            </span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link min-h-[40px] w-full cursor-pointer text-danger hover:bg-danger-soft hover:text-danger">
                <x-ui.icon name="logout" class="h-4 w-4 shrink-0" />
                <span class="sb-label font-medium">Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>
