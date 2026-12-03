@props(['title', 'group' => 'Gudang'])
<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$title" />
</head>
<body data-sidebar="closed" class="font-sans text-sm antialiased">
<script>document.body.dataset.sidebar = window.innerWidth >= 1024 ? 'open' : 'closed';</script>
<div id="overlay" class="fixed inset-0 z-40 bg-black/50 print:hidden" aria-hidden="true"></div>
<x-admin.sidebar />

<div id="main" class="flex min-h-screen flex-col print:!pl-0">
    <x-admin.header :title="$title" :group="$group" />
    <main id="page-root" class="mx-auto w-full max-w-7xl flex-1 space-y-6 p-4 sm:p-6">
        {{ $slot }}
    </main>
    <x-admin.footer />
</div>

<x-admin.customizer />
<div id="toasts" class="pointer-events-none fixed bottom-4 right-4 z-[70] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2" aria-live="polite" aria-atomic="true"></div>
@livewireScripts
</body>
</html>
