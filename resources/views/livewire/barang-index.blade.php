<div class="space-y-6" @keydown.escape.window="$wire.set('showModal', false); $wire.set('showDeleteModal', false)">
    <!-- Header Halaman -->
    <div data-gsap-header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-foreground">
                {{ $isOwner ? 'Master Barang (Jenis Drum)' : 'Daftar Master Barang' }}
            </h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                {{ $isOwner
                    ? 'Kelola daftar jenis drum yang diterima perusahaan beserta kapasitas dan tarif jasa rekondisi.'
                    : 'Referensi jenis drum resmi yang ditetapkan Owner untuk pencatatan transaksi barang masuk.' }}
            </p>
        </div>
        @if ($isOwner)
            <button type="button" wire:click="bukaTambah" class="btn btn-primary min-h-[44px] shrink-0 cursor-pointer">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah Jenis Barang</span>
            </button>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success text-xs font-medium">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger text-xs font-medium">{{ session('error') }}</div>
    @endif

    <!-- Ringkasan Singkat -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div data-gsap-card class="card flex items-center justify-between p-4">
            <div>
                <p class="text-xs font-medium text-muted-foreground">Total Jenis Drum Terdaftar</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground">{{ $totalJenis }} Jenis</p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-info-soft text-info">
                <x-icon name="package" class="h-5 w-5" />
            </span>
        </div>
        <div data-gsap-card class="card flex items-center justify-between p-4">
            <div>
                <p class="text-xs font-medium text-muted-foreground">Rata-Rata Harga Jasa Rekondisi</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground">Rp {{ number_format($rataHarga, 0, ',', '.') }}</p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-success-soft text-success">
                <x-icon name="tag" class="h-5 w-5" />
            </span>
        </div>
    </div>

    <!-- Filter & Tabel -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted-foreground">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari nama barang, jenis, kapasitas..."
                    class="input pl-9 text-xs"
                />
            </div>
            @if (! $isOwner)
                <span class="badge badge-soft w-fit text-[11px]">Mode Referensi (Dikelola Owner)</span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID Barang</th>
                        <th class="px-4 py-3 whitespace-nowrap">Nama Barang</th>
                        <th class="px-4 py-3 whitespace-nowrap">Jenis Drum</th>
                        <th class="px-4 py-3 whitespace-nowrap">Kapasitas</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Harga Jasa</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Total Masuk</th>
                        @if ($isOwner)
                            <th class="px-4 py-3 text-center whitespace-nowrap">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($items as $item)
                        <tr class="transition-colors hover:bg-muted/40">
                            <td class="px-4 py-3 font-mono font-semibold text-foreground whitespace-nowrap">{{ $item->kode_barang }}</td>
                            <td class="px-4 py-3 font-medium text-foreground">{{ $item->nama_barang }}</td>
                            <td class="px-4 py-3 text-muted-foreground whitespace-nowrap">{{ $item->jenis_drum }}</td>
                            <td class="px-4 py-3 text-muted-foreground whitespace-nowrap">{{ $item->kapasitas }}</td>
                            <td class="px-4 py-3 text-right font-semibold tabular-nums text-foreground whitespace-nowrap">{{ $item->formatted_harga }}</td>
                            <td class="px-4 py-3 text-right tabular-nums text-muted-foreground whitespace-nowrap">{{ number_format((int) ($item->total_diterima_sum ?? 0), 0, ',', '.') }} unit</td>
                            @if ($isOwner)
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="bukaEdit({{ $item->id_barang }})" class="btn btn-outline btn-sm cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button" wire:click="konfirmasiHapus({{ $item->id_barang }})" class="btn btn-ghost btn-sm text-danger hover:bg-danger-soft cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isOwner ? 7 : 6 }}" class="px-4 py-10 text-center">
                                <p class="text-sm font-medium text-foreground">Belum ada data barang ditemukan</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ $search !== '' ? 'Coba kata kunci pencarian lain.' : ($isOwner ? 'Tambahkan jenis drum pertama agar gudang dapat mencatat barang masuk.' : 'Hubungi Owner untuk menambahkan master jenis drum.') }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="border-t px-4 py-3">{{ $items->links() }}</div>
        @endif
    </div>

    <!-- Modal Tambah / Edit Barang (Khusus Owner) -->
    @if ($showModal && $isOwner)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showModal', false)">
            <div data-gsap-modal class="card w-full max-w-lg overflow-hidden shadow-xl">
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-foreground">{{ $isEdit ? 'Edit Master Barang' : 'Tambah Master Barang Baru' }}</h2>
                        <p class="text-xs text-muted-foreground">Data ini akan muncul sebagai pilihan jenis drum pada transaksi gudang</p>
                    </div>
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-ghost btn-icon btn-sm cursor-pointer" aria-label="Tutup dialog">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                <form wire:submit="simpan" class="space-y-4 p-5">
                    <div class="space-y-1.5">
                        <label for="nama_barang" class="label block text-xs">Nama Barang <span class="text-danger">*</span></label>
                        <input wire:model="nama_barang" id="nama_barang" type="text" placeholder="Contoh: Drum Besi Open Top 200L" class="input" required />
                        @error('nama_barang') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="jenis_drum" class="label block text-xs">Jenis Drum <span class="text-danger">*</span></label>
                            <input wire:model="jenis_drum" id="jenis_drum" type="text" placeholder="Contoh: Drum Besi Open Top" class="input" required />
                            @error('jenis_drum') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label for="kapasitas" class="label block text-xs">Kapasitas <span class="text-danger">*</span></label>
                            <input wire:model="kapasitas" id="kapasitas" type="text" placeholder="Contoh: 200 Liter" class="input" required />
                            @error('kapasitas') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="harga_jasa" class="label block text-xs">Harga Jasa Rekondisi (Rp / Unit) <span class="text-danger">*</span></label>
                        <input wire:model="harga_jasa" id="harga_jasa" type="number" min="0" step="1000" class="input" required />
                        @error('harga_jasa') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col-reverse justify-end gap-2 border-t pt-4 sm:flex-row">
                        <button type="button" wire:click="$set('showModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                        <button type="submit" class="btn btn-primary min-h-[40px] cursor-pointer" wire:loading.attr="disabled">
                            <span wire:loading wire:target="simpan" class="spinner"></span>
                            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    @if ($showDeleteModal && $isOwner)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showDeleteModal', false)">
            <div data-gsap-modal class="card w-full max-w-md p-5 shadow-xl">
                <h2 class="text-sm font-semibold text-foreground">Hapus Master Barang</h2>
                <p class="mt-2 text-xs leading-relaxed text-muted-foreground">
                    Apakah Anda yakin ingin menghapus <strong class="text-foreground">{{ $deleteNama }}</strong> dari daftar master barang?
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                    <button type="button" wire:click="hapus" class="btn btn-danger min-h-[40px] cursor-pointer">Ya, Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
