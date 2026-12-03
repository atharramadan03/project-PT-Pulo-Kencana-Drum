@php
    $routeName = request()->route()?->getName() ?? '';
    [$pageGroup, $pageTitle] = match (true) {
        $routeName === 'owner.dashboard' => ['Ringkasan', 'Dashboard Owner'],
        $routeName === 'owner.barang' => ['Master Data', 'Master Barang'],
        $routeName === 'owner.pemasok' => ['Master Data', 'Master Pemasok'],
        $routeName === 'owner.pengguna' => ['Master Data', 'Kelola Pengguna'],
        $routeName === 'owner.barang-masuk' => ['Monitoring Gudang', 'Barang Masuk'],
        $routeName === 'owner.proses-drum' => ['Monitoring Gudang', 'Proses Drum'],
        $routeName === 'owner.laporan' => ['Monitoring Gudang', 'Laporan & Ekspor'],
        $routeName === 'gudang.dashboard' => ['Utama', 'Dashboard Gudang'],
        $routeName === 'gudang.barang-masuk' => ['Transaksi Gudang', 'Barang Masuk'],
        $routeName === 'gudang.proses-drum' => ['Transaksi Gudang', 'Proses Drum'],
        $routeName === 'gudang.laporan' => ['Transaksi Gudang', 'Laporan & Ekspor'],
        $routeName === 'gudang.barang' => ['Referensi Master', 'Daftar Barang'],
        $routeName === 'gudang.pemasok' => ['Referensi Master', 'Daftar Pemasok'],
        $routeName === 'profile' => ['Akun', 'Profil Saya'],
        default => ['Sistem Gudang', 'PT Pulo Kencana Drum Industri'],
    };
@endphp

<x-layouts.admin :title="$title ?? $pageTitle" :group="$group ?? $pageGroup">
    @isset($header)
        <div class="mb-2">
            {{ $header }}
        </div>
    @endisset

    {{ $slot }}
</x-layouts.admin>
