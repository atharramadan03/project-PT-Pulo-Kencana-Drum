<div class="space-y-6" @keydown.escape.window="$wire.set('showModal', false); $wire.set('showDeleteModal', false)">
    <!-- Header Halaman -->
    <div data-gsap-header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-foreground">
                {{ $isOwner ? 'Master Pemasok' : 'Daftar Pemasok Rekanan' }}
            </h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                {{ $isOwner
                    ? 'Kelola daftar perusahaan pemasok atau klien tetap yang mengirimkan drum untuk direkondisi.'
                    : 'Referensi pemasok aktif yang ditetapkan Owner untuk pencatatan transaksi barang masuk.' }}
            </p>
        </div>
        @if ($isOwner)
            <button type="button" wire:click="bukaTambah" class="btn btn-primary min-h-[44px] shrink-0 cursor-pointer">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah Pemasok</span>
            </button>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success text-xs font-medium">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger text-xs font-medium">{{ session('error') }}</div>
    @endif

    <!-- Tabel Pemasok -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted-foreground">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari nama pemasok, alamat, telepon..."
                    class="input pl-9 text-xs"
                />
            </div>
            <span class="badge badge-soft w-fit text-xs">Total: {{ $totalPemasok }} Pemasok</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID Pemasok</th>
                        <th class="px-4 py-3 whitespace-nowrap">Nama Pemasok</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3 whitespace-nowrap">No. Telepon</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Riwayat Masuk</th>
                        @if ($isOwner)
                            <th class="px-4 py-3 text-center whitespace-nowrap">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($items as $item)
                        <tr class="transition-colors hover:bg-muted/40">
                            <td class="px-4 py-3 font-mono font-semibold text-foreground whitespace-nowrap">{{ $item->kode_pemasok }}</td>
                            <td class="px-4 py-3 font-medium text-foreground whitespace-nowrap">{{ $item->nama_pemasok }}</td>
                            <td class="max-w-xs px-4 py-3 text-muted-foreground">{{ $item->alamat }}</td>
                            <td class="px-4 py-3 font-mono text-muted-foreground whitespace-nowrap">{{ $item->no_telepon }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <span class="font-semibold tabular-nums text-foreground">{{ $item->barang_masuk_count }}x</span>
                                <span class="block text-[11px] tabular-nums text-muted-foreground">{{ number_format((int) ($item->total_drum_sum ?? 0), 0, ',', '.') }} unit</span>
                            </td>
                            @if ($isOwner)
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="bukaEdit({{ $item->id_pemasok }})" class="btn btn-outline btn-sm cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button" wire:click="konfirmasiHapus({{ $item->id_pemasok }})" class="btn btn-ghost btn-sm text-danger hover:bg-danger-soft cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isOwner ? 6 : 5 }}" class="px-4 py-10 text-center">
                                <p class="text-sm font-medium text-foreground">Belum ada data pemasok</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ $search !== '' ? 'Tidak ditemukan pemasok sesuai kata kunci.' : 'Tambahkan data pemasok tetap agar dapat dipilih saat pencatatan barang masuk.' }}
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

    <!-- Modal Tambah / Edit Pemasok -->
    @if ($showModal && $isOwner)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showModal', false)">
            <div data-gsap-modal class="card w-full max-w-lg overflow-hidden shadow-xl">
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-foreground">{{ $isEdit ? 'Edit Data Pemasok' : 'Tambah Pemasok Baru' }}</h2>
                        <p class="text-xs text-muted-foreground">Lengkapi identitas perusahaan pemasok atau klien tetap</p>
                    </div>
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-ghost btn-icon btn-sm cursor-pointer" aria-label="Tutup dialog">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                <form wire:submit="simpan" class="space-y-4 p-5">
                    <div class="space-y-1.5">
                        <label for="nama_pemasok" class="label block text-xs">Nama Pemasok <span class="text-danger">*</span></label>
                        <input wire:model="nama_pemasok" id="nama_pemasok" type="text" placeholder="Contoh: PT Mitra Logam Bersama" class="input" required />
                        @error('nama_pemasok') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="no_telepon" class="label block text-xs">Nomor Telepon <span class="text-danger">*</span></label>
                        <input wire:model="no_telepon" id="no_telepon" type="text" placeholder="Contoh: 0812-9876-5432" class="input" required />
                        @error('no_telepon') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="alamat" class="label block text-xs">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea wire:model="alamat" id="alamat" rows="3" placeholder="Masukkan alamat lengkap pabrik atau kantor pemasok" class="textarea" required></textarea>
                        @error('alamat') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col-reverse justify-end gap-2 border-t pt-4 sm:flex-row">
                        <button type="button" wire:click="$set('showModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                        <button type="submit" class="btn btn-primary min-h-[40px] cursor-pointer" wire:loading.attr="disabled">
                            <span wire:loading wire:target="simpan" class="spinner"></span>
                            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pemasok' }}</span>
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
                <h2 class="text-sm font-semibold text-foreground">Hapus Data Pemasok</h2>
                <p class="mt-2 text-xs leading-relaxed text-muted-foreground">
                    Apakah Anda yakin ingin menghapus pemasok <strong class="text-foreground">{{ $deleteNama }}</strong>?
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                    <button type="button" wire:click="hapus" class="btn btn-danger min-h-[40px] cursor-pointer">Ya, Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
