<?php

return [
    'name' => env('ADMIN_NAME', 'PT Pulo Kencana Drum Industri'),
    'brand' => [
        'name' => env('ADMIN_BRAND_NAME', 'PT Pulo Kencana Drum Industri'),
        'workspace' => env('ADMIN_WORKSPACE', 'Pulo Kencana'),
        'description' => env('ADMIN_WORKSPACE_DESCRIPTION', 'Drum Industri'),
        'footer' => 'Sistem Manajemen Gudang Drum',
    ],
    'showcase' => (bool) env('ADMIN_SHOWCASE', false),
    'navigation_roles' => [
        'owner' => [
            [
                'label' => 'Ringkasan',
                'items' => [
                    ['label' => 'Dashboard Owner', 'route' => 'owner.dashboard', 'active' => 'owner.dashboard', 'icon' => 'layout-dashboard'],
                ],
            ],
            [
                'label' => 'Master Data',
                'items' => [
                    ['label' => 'Master Barang', 'route' => 'owner.barang', 'active' => 'owner.barang', 'icon' => 'package'],
                    ['label' => 'Master Pemasok', 'route' => 'owner.pemasok', 'active' => 'owner.pemasok', 'icon' => 'truck'],
                    ['label' => 'Kelola Pengguna', 'route' => 'owner.pengguna', 'active' => 'owner.pengguna', 'icon' => 'users'],
                ],
            ],
            [
                'label' => 'Monitoring Gudang',
                'items' => [
                    ['label' => 'Barang Masuk', 'route' => 'owner.barang-masuk', 'active' => 'owner.barang-masuk', 'icon' => 'arrow-down-left'],
                    ['label' => 'Proses Drum', 'route' => 'owner.proses-drum', 'active' => 'owner.proses-drum', 'icon' => 'layers'],
                    ['label' => 'Laporan & Ekspor', 'route' => 'owner.laporan', 'active' => 'owner.laporan', 'icon' => 'file-text'],
                ],
            ],
            [
                'label' => 'Akun',
                'items' => [
                    ['label' => 'Profil Saya', 'route' => 'profile', 'active' => 'profile', 'icon' => 'user'],
                ],
            ],
        ],
        'gudang' => [
            [
                'label' => 'Utama',
                'items' => [
                    ['label' => 'Dashboard Gudang', 'route' => 'gudang.dashboard', 'active' => 'gudang.dashboard', 'icon' => 'layout-dashboard'],
                ],
            ],
            [
                'label' => 'Transaksi Gudang',
                'items' => [
                    ['label' => 'Barang Masuk', 'route' => 'gudang.barang-masuk', 'active' => 'gudang.barang-masuk', 'icon' => 'arrow-down-left'],
                    ['label' => 'Proses Drum', 'route' => 'gudang.proses-drum', 'active' => 'gudang.proses-drum', 'icon' => 'layers'],
                    ['label' => 'Laporan & Ekspor', 'route' => 'gudang.laporan', 'active' => 'gudang.laporan', 'icon' => 'file-text'],
                ],
            ],
            [
                'label' => 'Referensi Master',
                'items' => [
                    ['label' => 'Daftar Barang', 'route' => 'gudang.barang', 'active' => 'gudang.barang', 'icon' => 'package'],
                    ['label' => 'Daftar Pemasok', 'route' => 'gudang.pemasok', 'active' => 'gudang.pemasok', 'icon' => 'truck'],
                ],
            ],
            [
                'label' => 'Akun',
                'items' => [
                    ['label' => 'Profil Saya', 'route' => 'profile', 'active' => 'profile', 'icon' => 'user'],
                ],
            ],
        ],
    ],
    'navigation' => [],
    'accents' => [
        ['id' => 'zinc', 'name' => 'Zinc', 'hex' => '#18181b'], ['id' => 'blue', 'name' => 'Biru', 'hex' => '#2563eb'],
        ['id' => 'indigo', 'name' => 'Indigo', 'hex' => '#4f46e5'], ['id' => 'violet', 'name' => 'Violet', 'hex' => '#7c3aed'],
        ['id' => 'pink', 'name' => 'Pink', 'hex' => '#db2777'], ['id' => 'rose', 'name' => 'Rose', 'hex' => '#e11d48'],
        ['id' => 'orange', 'name' => 'Oranye', 'hex' => '#c2410c'], ['id' => 'amber', 'name' => 'Amber', 'hex' => '#f59e0b'],
        ['id' => 'green', 'name' => 'Hijau', 'hex' => '#15803d'], ['id' => 'emerald', 'name' => 'Emerald', 'hex' => '#059669'],
        ['id' => 'teal', 'name' => 'Teal', 'hex' => '#0d9488'], ['id' => 'cyan', 'name' => 'Cyan', 'hex' => '#0e7490'],
    ],
    'radii' => [
        ['value' => '0', 'name' => 'Tajam'], ['value' => '0.3', 'name' => 'Kecil'],
        ['value' => '0.5', 'name' => 'Sedang'], ['value' => '0.75', 'name' => 'Besar'], ['value' => '1', 'name' => 'Bulat'],
    ],
    'demo' => [],
];
