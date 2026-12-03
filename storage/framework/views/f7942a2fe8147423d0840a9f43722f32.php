<div class="space-y-6" @keydown.escape.window="$wire.set('showModal', false); $wire.set('showDeleteModal', false)">
    <!-- Header Halaman -->
    <div data-gsap-header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-foreground">
                <?php echo e($isGudang ? 'Proses Rekondisi Drum' : 'Monitoring Proses Drum'); ?>

            </h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                <?php echo e($isGudang
                    ? 'Catat pengerjaan 4 tahap rekondisi drum (penyortiran, peniupan, pencucian, pengecatan) berdasarkan transaksi barang masuk.'
                    : 'Pantau status pengerjaan 4 tahap rekondisi drum serta jumlah drum rusak selama proses.'); ?>

            </p>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isGudang): ?>
            <button type="button" wire:click="bukaTambah" class="btn btn-primary min-h-[44px] shrink-0 cursor-pointer">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                <span>Catat Proses Drum</span>
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success text-xs font-medium"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Ringkasan Proses -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Total Unit Diproses</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground"><?php echo e(number_format($totalDiproses, 0, ',', '.')); ?></p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Aktivitas Berjalan</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-warning"><?php echo e($totalDalamProses); ?></p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Aktivitas Selesai</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-success"><?php echo e($totalSelesai); ?></p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Total Drum Rusak</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-danger"><?php echo e(number_format($totalRusak, 0, ',', '.')); ?></p>
        </div>
    </div>

    <!-- Filter & Tabel -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col gap-3 border-b p-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative w-full lg:max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted-foreground">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                </span>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Cari pemasok, tahap, catatan..."
                    class="input pl-9 text-xs"
                />
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <select wire:model.live="filterTahap" class="select text-xs sm:w-44" aria-label="Filter tahap proses">
                    <option value="">Semua Tahap</option>
                    <option value="penyortiran">Penyortiran</option>
                    <option value="peniupan">Peniupan (Denting)</option>
                    <option value="pencucian">Pencucian</option>
                    <option value="pengecatan">Pengecatan</option>
                </select>

                <select wire:model.live="filterStatus" class="select text-xs sm:w-40" aria-label="Filter status proses">
                    <option value="">Semua Status</option>
                    <option value="dalam_proses">Dalam Proses</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Kode Proses</th>
                        <th class="px-4 py-3 whitespace-nowrap">Barang Masuk</th>
                        <th class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-3 whitespace-nowrap">Tahap Proses</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Diproses</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Rusak</th>
                        <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isGudang): ?>
                            <th class="px-4 py-3 text-center whitespace-nowrap">Aksi</th>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition-colors hover:bg-muted/40">
                            <td class="px-4 py-3 font-mono font-semibold text-foreground whitespace-nowrap"><?php echo e($pr->kode_proses); ?></td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="block font-mono font-medium text-foreground"><?php echo e($pr->barangMasuk?->kode_transaksi ?? '-'); ?></span>
                                <span class="text-[11px] text-muted-foreground"><?php echo e($pr->barangMasuk?->pemasok?->nama_pemasok ?? '-'); ?></span>
                            </td>
                            <td class="px-4 py-3 tabular-nums text-muted-foreground whitespace-nowrap"><?php echo e($pr->tgl_proses?->format('d/m/Y')); ?></td>
                            <td class="px-4 py-3">
                                <span class="badge badge-info whitespace-nowrap"><?php echo e($pr->label_tahap); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pr->catatan): ?>
                                    <span class="mt-1 block max-w-[200px] truncate text-[11px] text-muted-foreground"><?php echo e($pr->catatan); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold tabular-nums text-foreground whitespace-nowrap"><?php echo e(number_format($pr->jumlah_diproses, 0, ',', '.')); ?></td>
                            <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap <?php echo e($pr->jumlah_rusak > 0 ? 'font-semibold text-danger' : 'text-muted-foreground'); ?>">
                                <?php echo e(number_format($pr->jumlah_rusak, 0, ',', '.')); ?>

                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pr->status_proses === 'selesai'): ?>
                                    <span class="badge badge-success">Selesai</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Dalam Proses</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isGudang): ?>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="tandaiSelesai(<?php echo e($pr->id_proses); ?>)" class="btn btn-outline btn-sm cursor-pointer">
                                            <?php echo e($pr->status_proses === 'selesai' ? 'Buka Ulang' : 'Selesai'); ?>

                                        </button>
                                        <button type="button" wire:click="bukaEdit(<?php echo e($pr->id_proses); ?>)" class="btn btn-ghost btn-sm cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button" wire:click="konfirmasiHapus(<?php echo e($pr->id_proses); ?>)" class="btn btn-ghost btn-sm text-danger hover:bg-danger-soft cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e($isGudang ? 8 : 7); ?>" class="px-4 py-10 text-center">
                                <p class="text-sm font-medium text-foreground">Belum ada catatan proses drum</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    <?php echo e($isGudang ? 'Mulai dengan memilih transaksi barang masuk lalu catat tahapan prosesnya.' : 'Belum ada catatan pengerjaan dari tim gudang.'); ?>

                                </p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->hasPages()): ?>
            <div class="border-t px-4 py-3"><?php echo e($items->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Modal Input / Edit Proses Drum (Khusus Gudang) -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal && $isGudang): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showModal', false)">
            <div data-gsap-modal class="card my-auto w-full max-w-lg overflow-hidden shadow-xl">
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-foreground"><?php echo e($isEdit ? 'Edit Proses Drum' : 'Catat Proses Drum Baru'); ?></h2>
                        <p class="text-xs text-muted-foreground">Relasi langsung ke transaksi barang masuk (id_barang_masuk)</p>
                    </div>
                    <button type="button" wire:click="$set('showModal', false)" class="btn btn-ghost btn-icon btn-sm cursor-pointer" aria-label="Tutup dialog">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                    </button>
                </div>

                <form wire:submit="simpan" class="space-y-4 p-5">
                    <div class="space-y-1.5">
                        <label for="pr_bm" class="label block text-xs">Transaksi Barang Masuk <span class="text-danger">*</span></label>
                        <select wire:model="id_barang_masuk" id="pr_bm" class="select" required>
                            <option value="">Pilih transaksi barang masuk</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $barangMasukList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bm->id_barang_masuk); ?>">
                                    <?php echo e($bm->kode_transaksi); ?> (<?php echo e($bm->pemasok?->nama_pemasok ?? '-'); ?>, <?php echo e($bm->total_jumlah); ?> unit)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_barang_masuk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="pr_tgl" class="label block text-xs">Tanggal Proses <span class="text-danger">*</span></label>
                            <input wire:model="tgl_proses" id="pr_tgl" type="date" class="input" required />
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tgl_proses'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="space-y-1.5">
                            <label for="pr_tahap" class="label block text-xs">Tahap Proses <span class="text-danger">*</span></label>
                            <select wire:model="tahap_proses" id="pr_tahap" class="select" required>
                                <option value="penyortiran">Penyortiran</option>
                                <option value="peniupan">Peniupan (Denting)</option>
                                <option value="pencucian">Pencucian</option>
                                <option value="pengecatan">Pengecatan</option>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tahap_proses'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5">
                            <label for="pr_jml" class="label block text-xs">Jumlah Diproses <span class="text-danger">*</span></label>
                            <input wire:model="jumlah_diproses" id="pr_jml" type="number" min="1" class="input" required />
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['jumlah_diproses'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="space-y-1.5">
                            <label for="pr_rusak" class="label block text-xs">Jumlah Rusak</label>
                            <input wire:model="jumlah_rusak" id="pr_rusak" type="number" min="0" class="input" required />
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['jumlah_rusak'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="space-y-1.5">
                            <label for="pr_status" class="label block text-xs">Status Proses <span class="text-danger">*</span></label>
                            <select wire:model="status_proses" id="pr_status" class="select" required>
                                <option value="dalam_proses">Dalam Proses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status_proses'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="pr_catatan" class="label block text-xs">Catatan Pengerjaan</label>
                        <textarea wire:model="catatan" id="pr_catatan" rows="2" placeholder="Opsional: hasil pengecekan kualitas atau detail kerusakan" class="textarea"></textarea>
                    </div>

                    <div class="flex flex-col-reverse justify-end gap-2 border-t pt-4 sm:flex-row">
                        <button type="button" wire:click="$set('showModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                        <button type="submit" class="btn btn-primary min-h-[40px] cursor-pointer" wire:loading.attr="disabled">
                            <span wire:loading wire:target="simpan" class="spinner"></span>
                            <span><?php echo e($isEdit ? 'Simpan Perubahan' : 'Simpan Proses'); ?></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Modal Konfirmasi Hapus -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDeleteModal && $isGudang): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showDeleteModal', false)">
            <div data-gsap-modal class="card w-full max-w-md p-5 shadow-xl">
                <h2 class="text-sm font-semibold text-foreground">Hapus Catatan Proses</h2>
                <p class="mt-2 text-xs leading-relaxed text-muted-foreground">
                    Apakah Anda yakin ingin menghapus catatan proses <strong class="text-foreground"><?php echo e($deleteKode); ?></strong>?
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                    <button type="button" wire:click="hapus" class="btn btn-danger min-h-[40px] cursor-pointer">Ya, Hapus</button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Project_Akhir\resources\views/livewire/proses-drum-index.blade.php ENDPATH**/ ?>