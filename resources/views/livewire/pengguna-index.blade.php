<div class="space-y-6" @keydown.escape.window="$wire.set('showModal', false); $wire.set('showDeleteModal', false)">
    <!-- Header Halaman -->
    <div data-gsap-header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-foreground">Kelola Akun Pengguna</h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                Atur akun karyawan yang berhak masuk ke sistem berdasarkan level akses Owner dan Admin Gudang.
            </p>
        </div>
        <button type="button" wire:click="bukaTambah" class="btn btn-primary min-h-[44px] shrink-0 cursor-pointer">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Pengguna</span>
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success text-xs font-medium">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger text-xs font-medium">{{ session('error') }}</div>
    @endif

    <!-- Ringkasan Akun -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Akun Owner</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground">{{ $totalOwner }}</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Akun Admin Gudang</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground">{{ $totalGudang }}</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Status Akun Aktif</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-success">{{ $totalAktif }}</p>
        </div>
    </div>

    <!-- Tabel Pengguna -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted-foreground">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari nama, username, email..."
                    class="input pl-9 text-xs"
                />
            </div>

            <select wire:model.live="filterLevel" class="select w-full text-xs sm:w-44" aria-label="Filter level akses">
                <option value="">Semua Level Akses</option>
                <option value="owner">Owner</option>
                <option value="gudang">Admin Gudang</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Pengguna</th>
                        <th class="px-4 py-3 whitespace-nowrap">Username</th>
                        <th class="px-4 py-3 whitespace-nowrap">Level Akses</th>
                        <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Transaksi Dicatat</th>
                        <th class="px-4 py-3 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($items as $akun)
                        <tr class="transition-colors hover:bg-muted/40">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-2.5">
                                    <span class="avatar avatar-sm">{{ $akun->initials }}</span>
                                    <div>
                                        <p class="font-semibold text-foreground">
                                            {{ $akun->nama_pengguna }}
                                            @if ($akun->id_pengguna === auth()->user()->id_pengguna)
                                                <span class="ml-1 text-[10px] font-normal text-muted-foreground">(Anda)</span>
                                            @endif
                                        </p>
                                        <p class="text-[11px] text-muted-foreground">{{ $akun->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-muted-foreground whitespace-nowrap">{{ $akun->username }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($akun->level_akses === 'owner')
                                    <span class="badge badge-info">Owner</span>
                                @else
                                    <span class="badge badge-soft">Admin Gudang</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($akun->status_akun === 'aktif')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums text-muted-foreground whitespace-nowrap">{{ $akun->barang_masuk_count }} transaksi</td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="bukaEdit({{ $akun->id_pengguna }})" class="btn btn-outline btn-sm cursor-pointer">
                                        Edit
                                    </button>
                                    @if ($akun->id_pengguna !== auth()->user()->id_pengguna)
                                        <button type="button" wire:click="toggleStatus({{ $akun->id_pengguna }})" class="btn btn-ghost btn-sm cursor-pointer">
                                            {{ $akun->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                        <button type="button" wire:click="konfirmasiHapus({{ $akun->id_pengguna }})" class="btn btn-ghost btn-sm text-danger hover:bg-danger-soft cursor-pointer">
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-xs text-muted-foreground">
                                Tidak ada data pengguna sesuai filter pencarian.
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

    <!-- Modal Tambah / Edit Pengguna -->
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showModal', false)">
            <div data-gsap-modal class="card w-full max-w-lg overflow-hidden shadow-xl">
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-foreground">{{ $isEdit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' }}</h2>
                        <p class="text-xs text-muted-foreground">Tentukan level akses antara Owner atau Admin Gudang</p>
                    </div>
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-ghost btn-icon btn-sm cursor-pointer" aria-label="Tutup dialog">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                <form wire:submit="simpan" class="space-y-4 p-5">
                    <div class="space-y-1.5">
                        <label for="u_nama" class="label block text-xs">Nama Lengkap <span class="text-danger">*</span></label>
                        <input wire:model="nama_pengguna" id="u_nama" type="text" placeholder="Contoh: Andi Saputra" class="input" required />
                        @error('nama_pengguna') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="u_username" class="label block text-xs">Username <span class="text-danger">*</span></label>
                            <input wire:model="username" id="u_username" type="text" placeholder="Contoh: gudang_andi" class="input" required />
                            @error('username') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label for="u_email" class="label block text-xs">Email <span class="text-danger">*</span></label>
                            <input wire:model="email" id="u_email" type="email" placeholder="nama@pkdi.co.id" class="input" required />
                            @error('email') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="u_level" class="label block text-xs">Level Akses <span class="text-danger">*</span></label>
                            <select wire:model="level_akses" id="u_level" class="select">
                                <option value="gudang">Admin Gudang</option>
                                <option value="owner">Owner</option>
                            </select>
                            @error('level_akses') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-1.5">
                            <label for="u_status" class="label block text-xs">Status Akun <span class="text-danger">*</span></label>
                            <select wire:model="status_akun" id="u_status" class="select">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                            @error('status_akun') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="u_password" class="label block text-xs">
                            Kata Sandi {{ $isEdit ? '(Kosongkan jika tidak diganti)' : '*' }}
                        </label>
                        <input wire:model="password" id="u_password" type="password" placeholder="Minimal 6 karakter" class="input" @if(! $isEdit) required @endif />
                        @error('password') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col-reverse justify-end gap-2 border-t pt-4 sm:flex-row">
                        <button type="button" wire:click="$set('showModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                        <button type="submit" class="btn btn-primary min-h-[40px] cursor-pointer" wire:loading.attr="disabled">
                            <span wire:loading wire:target="simpan" class="spinner"></span>
                            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showDeleteModal', false)">
            <div data-gsap-modal class="card w-full max-w-md p-5 shadow-xl">
                <h2 class="text-sm font-semibold text-foreground">Hapus Akun Pengguna</h2>
                <p class="mt-2 text-xs leading-relaxed text-muted-foreground">
                    Apakah Anda yakin ingin menghapus akun <strong class="text-foreground">{{ $deleteNama }}</strong>?
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                    <button type="button" wire:click="hapus" class="btn btn-danger min-h-[40px] cursor-pointer">Ya, Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
