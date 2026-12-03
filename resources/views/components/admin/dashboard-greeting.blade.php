@props(['prefix', 'subtitle'])

@php
    $namaPengguna = trim((string) (auth()->user()?->nama_pengguna ?? ''));
    if ($namaPengguna === '') {
        $namaPengguna = 'Rekan';
    }
@endphp

<div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
    <div class="min-w-0 flex-1">
        <h1 class="text-xl font-semibold leading-snug tracking-tight text-foreground">
            Halo <span class="font-semibold">{{ $namaPengguna }}</span>, {{ $prefix }}
        </h1>
        <p class="mt-1 max-w-3xl text-xs leading-relaxed text-muted-foreground sm:text-[13px]">
            {{ $subtitle }}
        </p>
    </div>

    @if (trim($slot))
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
