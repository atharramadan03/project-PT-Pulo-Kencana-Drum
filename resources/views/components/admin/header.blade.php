@props(['title', 'group' => 'Gudang'])
@php
    $user = auth()->user();
    $isOwner = $user?->isOwner() ?? false;
    $roleBadge = $user?->label_level ?? 'Admin Gudang';

    $notifications = [];
    try {
        $berjalanCount = \App\Models\ProsesDrum::where('status_proses', 'dalam_proses')->count();
        $returCount = \App\Models\DetailBarangMasuk::where('jumlah_retur', '>', 0)->count();
        $rusakTotal = (int) \App\Models\ProsesDrum::sum('jumlah_rusak');

        if ($berjalanCount > 0) {
            $notifications[] = [
                'icon' => 'layers',
                'tone' => 'avatar-warning',
                'title' => "{$berjalanCount} proses drum sedang berjalan",
                'sub' => 'Pantau status pengerjaan di gudang',
                'href' => route($isOwner ? 'owner.proses-drum' : 'gudang.proses-drum'),
            ];
        }

        if ($returCount > 0) {
            $notifications[] = [
                'icon' => 'arrow-down-left',
                'tone' => 'avatar-danger',
                'title' => "{$returCount} rincian barang memiliki retur",
                'sub' => 'Periksa daftar barang masuk & retur',
                'href' => route($isOwner ? 'owner.barang-masuk' : 'gudang.barang-masuk'),
            ];
        }

        if ($rusakTotal > 0) {
            $notifications[] = [
                'icon' => 'alert-triangle',
                'tone' => 'avatar-info',
                'title' => "{$rusakTotal} unit drum rusak saat proses",
                'sub' => 'Tercatat pada rekap laporan gudang',
                'href' => route($isOwner ? 'owner.laporan' : 'gudang.laporan'),
            ];
        }
    } catch (\Throwable) {
        $notifications = [];
    }
@endphp

<header class="app-header sticky top-0 z-30 flex h-14 items-center gap-2 border-b bg-card px-4 print:hidden">
    <button id="sidebarToggle" type="button" aria-label="Buka atau tutup sidebar" class="btn btn-ghost btn-icon min-h-[40px] min-w-[40px] cursor-pointer text-muted-foreground">
        <x-ui.icon name="panel" />
    </button>
    <div class="mx-1 hidden h-4 w-px bg-border sm:block"></div>
    <nav aria-label="Breadcrumb" class="hidden min-w-0 items-center gap-1.5 text-sm sm:flex">
        <span class="text-muted-foreground">{{ $group }}</span>
        <x-ui.icon name="chevron-right" class="h-3.5 w-3.5 text-muted-foreground" />
        <span class="truncate font-medium text-foreground">{{ $title }}</span>
    </nav>

    <div class="ml-auto flex items-center gap-2">
        <span class="hidden items-center rounded-md border bg-muted/60 px-2.5 py-1 text-xs font-medium text-foreground md:inline-flex">
            {{ $roleBadge }}
        </span>

        <div class="relative" data-dropdown>
            <button type="button" data-dropdown-toggle aria-expanded="false" aria-label="Notifikasi" class="btn btn-outline btn-icon relative min-h-[40px] min-w-[40px] cursor-pointer">
                <x-ui.icon name="bell" />
                @if (count($notifications) > 0)
                    <span class="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full bg-danger" aria-hidden="true"></span>
                @endif
            </button>
            <div class="menu menu-right hidden w-80" role="menu">
                <div class="menu-label flex items-center justify-between">
                    <span>Ringkasan Notifikasi</span>
                    <span class="badge badge-soft">{{ count($notifications) }}</span>
                </div>
                <div class="menu-sep"></div>
                @forelse ($notifications as $notif)
                    <a href="{{ $notif['href'] }}" wire:navigate class="menu-item items-start py-2">
                        <span class="avatar {{ $notif['tone'] }} avatar-sm mt-0.5"><x-ui.icon :name="$notif['icon']" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-medium text-foreground">{{ $notif['title'] }}</span>
                            <span class="block truncate text-xs text-muted-foreground">{{ $notif['sub'] }}</span>
                        </span>
                    </a>
                @empty
                    <div class="px-3 py-4 text-center text-xs text-muted-foreground">
                        Semua aktivitas gudang berjalan normal.
                    </div>
                @endforelse
            </div>
        </div>

        <button type="button" data-modal-open="#customizer" aria-label="Kustomisasi tampilan" data-tip="Kustomisasi" data-tip-pos="bottom left" class="btn btn-outline btn-icon min-h-[40px] min-w-[40px] cursor-pointer">
            <x-ui.icon name="palette" />
        </button>
        <button type="button" data-theme-toggle aria-label="Ganti tema terang atau gelap" class="btn btn-outline btn-icon min-h-[40px] min-w-[40px] cursor-pointer">
            <svg class="h-4 w-4" aria-hidden="true"><use class="js-theme-icon" href="{{ asset('icons.svg') }}#i-moon"/></svg>
        </button>
    </div>
</header>
