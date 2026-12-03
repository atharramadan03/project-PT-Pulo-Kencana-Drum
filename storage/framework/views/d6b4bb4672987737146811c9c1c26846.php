<div class="space-y-6" @keydown.escape.window="$wire.set('showModal', false); $wire.set('showDetailModal', false); $wire.set('showDeleteModal', false)">
    <!-- Header Halaman -->
    <div data-gsap-header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-foreground">
                <?php echo e($isGudang ? 'Transaksi Barang Masuk & Retur' : 'Monitoring Barang Masuk & Retur'); ?>

            </h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                <?php echo e($isGudang
                    ? 'Catat penerimaan drum dari pemasok beserta rincian jumlah diterima dan jumlah retur untuk setiap jenis drum.'
                    : 'Pantau seluruh riwayat penerimaan drum dari pemasok beserta rincian barang diterima dan retur.'); ?>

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
                <span>Catat Barang Masuk</span>
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success text-xs font-medium"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="alert alert-danger text-xs font-medium"><?php echo e(session('error')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Ringkasan Barang Masuk -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Total Transaksi Masuk</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground"><?php echo e(number_format($totalTransaksi, 0, ',', '.')); ?></p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Total Drum Diterima</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-success"><?php echo e(number_format($totalDiterima, 0, ',', '.')); ?> unit</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Total Drum Diretur</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-danger"><?php echo e(number_format($totalRetur, 0, ',', '.')); ?> unit</p>
        </div>
    </div>

    <!-- Filter & Tabel -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative w-full sm:max-w-xs">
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
                    placeholder="Cari pemasok, jenis drum, catatan..."
                    class="input pl-9 text-xs"
                />
            </div>

            <select wire:model.live="filterPemasok" class="select w-full text-xs sm:w-56" aria-label="Filter pemasok">
                <option value="">Semua Pemasok</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pemasokList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pmk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pmk->id_pemasok); ?>"><?php echo e($pmk->nama_pemasok); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Kode Masuk</th>
                        <th class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-3 whitespace-nowrap">Pemasok</th>
                        <th class="px-4 py-3">Rincian Jenis Drum</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Diterima</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Retur</th>
                        <th class="px-4 py-3 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition-colors hover:bg-muted/40">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="block font-mono font-semibold text-foreground"><?php echo e($bm->kode_transaksi); ?></span>
                                <span class="text-[11px] text-muted-foreground">Oleh: <?php echo e($bm->pengguna?->nama_pengguna ?? '-'); ?></span>
                            </td>
                            <td class="px-4 py-3 tabular-nums text-muted-foreground whitespace-nowrap"><?php echo e($bm->tgl_masuk?->format('d/m/Y')); ?></td>
                            <td class="px-4 py-3 font-medium text-foreground whitespace-nowrap"><?php echo e($bm->pemasok?->nama_pemasok ?? '-'); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bm->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $det): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge badge-soft text-[11px]">
                                            <?php echo e($det->barang?->nama_barang ?? 'Drum'); ?> (<?php echo e($det->jumlah_diterima); ?>)
                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold tabular-nums text-foreground whitespace-nowrap">
                                <?php echo e(number_format($bm->total_diterima, 0, ',', '.')); ?>

                            </td>
                            <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap <?php echo e($bm->total_retur > 0 ? 'font-semibold text-danger' : 'text-muted-foreground'); ?>">
                                <?php echo e(number_format($bm->total_retur, 0, ',', '.')); ?>

                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="lihatDetail(<?php echo e($bm->id_barang_masuk); ?>)" class="btn btn-outline btn-sm cursor-pointer">
                                        Detail
                                    </button>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isGudang): ?>
                                        <button type="button" wire:click="bukaEdit(<?php echo e($bm->id_barang_masuk); ?>)" class="btn btn-ghost btn-sm cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button" wire:click="konfirmasiHapus(<?php echo e($bm->id_barang_masuk); ?>)" class="btn btn-ghost btn-sm text-danger hover:bg-danger-soft cursor-pointer">
                                            Hapus
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center">
                                <p class="text-sm font-medium text-foreground">Belum ada transaksi barang masuk</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    <?php echo e($isGudang ? 'Klik tombol Catat Barang Masuk untuk merekam kedatangan drum pertama.' : 'Belum ada catatan barang masuk dari tim gudang.'); ?>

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

    <!-- Modal Input / Edit Barang Masuk + Multi-Item Detail (Khusus Gudang) -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal && $isGudang): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showModal', false)">
            <div data-gsap-modal class="card my-auto flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden shadow-xl">
                <div class="flex shrink-0 items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-foreground"><?php echo e($isEdit ? 'Edit Transaksi Barang Masuk' : 'Catat Transaksi Barang Masuk'); ?></h2>
                        <p class="text-xs text-muted-foreground">Pilih pemasok dan rincikan jenis drum diterima serta retur (jika ada)</p>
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

                <form wire:submit="simpan" class="flex min-h-0 flex-1 flex-col overflow-hidden">
                    <div class="flex-1 space-y-5 overflow-y-auto p-5">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <label for="bm_pemasok" class="label block text-xs">Pemasok Pengirim <span class="text-danger">*</span></label>
                                <select wire:model="id_pemasok" id="bm_pemasok" class="select" required>
                                    <option value="">Pilih pemasok</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $pemasokList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pmk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($pmk->id_pemasok); ?>"><?php echo e($pmk->nama_pemasok); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_pemasok'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="space-y-1.5">
                                <label for="bm_tgl" class="label block text-xs">Tanggal Masuk <span class="text-danger">*</span></label>
                                <input wire:model="tgl_masuk" id="bm_tgl" type="date" class="input" required />
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tgl_masuk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- Rincian Multi-Item (detail_barang_masuk) -->
                        <div class="space-y-3 rounded-xl border bg-muted/30 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-xs font-semibold text-foreground">Rincian Detail Barang Masuk</h3>
                                    <p class="text-[11px] text-muted-foreground">Satu transaksi dapat memuat beberapa jenis drum sekaligus</p>
                                </div>
                                <button type="button" wire:click="tambahBaris" class="btn btn-outline btn-sm cursor-pointer">
                                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-3.5 w-3.5']); ?>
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
                                    <span>Tambah Jenis</span>
                                </button>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['rincian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="alert alert-danger py-2 text-xs"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="space-y-2.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $rincian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div wire:key="rincian-row-<?php echo e($idx); ?>" class="grid grid-cols-1 items-end gap-2.5 rounded-lg border bg-card p-3 sm:grid-cols-12">
                                        <div class="space-y-1 sm:col-span-6">
                                            <label class="text-[11px] font-medium text-muted-foreground">Jenis Drum (Master)</label>
                                            <select wire:model="rincian.<?php echo e($idx); ?>.id_barang" class="select text-xs" required>
                                                <option value="">Pilih jenis barang</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $barangList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($brg->id_barang); ?>"><?php echo e($brg->nama_barang); ?> (<?php echo e($brg->kapasitas); ?>)</option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </select>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ["rincian.{$idx}.id_barang"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[11px] text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div class="space-y-1 sm:col-span-2">
                                            <label class="text-[11px] font-medium text-muted-foreground">Diterima</label>
                                            <input wire:model="rincian.<?php echo e($idx); ?>.jumlah_diterima" type="number" min="0" class="input text-xs" required />
                                        </div>

                                        <div class="space-y-1 sm:col-span-2">
                                            <label class="text-[11px] font-medium text-muted-foreground">Retur</label>
                                            <input wire:model="rincian.<?php echo e($idx); ?>.jumlah_retur" type="number" min="0" class="input text-xs" required />
                                        </div>

                                        <div class="flex justify-end sm:col-span-2">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($rincian) > 1): ?>
                                                <button type="button" wire:click="hapusBaris(<?php echo e($idx); ?>)" class="btn btn-ghost btn-sm text-danger hover:bg-danger-soft cursor-pointer" title="Hapus baris">
                                                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash-2','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash-2','class' => 'h-4 w-4']); ?>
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
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="bm_ket" class="label block text-xs">Keterangan / Catatan Penerimaan</label>
                            <textarea wire:model="keterangan" id="bm_ket" rows="2" placeholder="Opsional: kondisi fisik kiriman atau alasan retur" class="textarea"></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-xs text-danger"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col-reverse justify-end gap-2 border-t bg-muted/20 px-5 py-3.5 sm:flex-row">
                        <button type="button" wire:click="$set('showModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                        <button type="submit" class="btn btn-primary min-h-[40px] cursor-pointer" wire:loading.attr="disabled">
                            <span wire:loading wire:target="simpan" class="spinner"></span>
                            <span><?php echo e($isEdit ? 'Simpan Perubahan' : 'Simpan Barang Masuk'); ?></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Modal Detail Transaksi Barang Masuk -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDetailModal && $selectedTransaksi): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showDetailModal', false)">
            <div data-gsap-modal class="card my-auto w-full max-w-xl overflow-hidden shadow-xl">
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-foreground">Detail <?php echo e($selectedTransaksi->kode_transaksi); ?></h2>
                        <p class="text-xs text-muted-foreground"><?php echo e($selectedTransaksi->pemasok?->nama_pemasok ?? '-'); ?> &middot; <?php echo e($selectedTransaksi->tgl_masuk?->format('d M Y')); ?></p>
                    </div>
                    <button type="button" wire:click="$set('showDetailModal', false)" class="btn btn-ghost btn-icon btn-sm cursor-pointer" aria-label="Tutup dialog">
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

                <div class="space-y-4 p-5 text-xs">
                    <div class="grid grid-cols-2 gap-3 rounded-lg border bg-muted/30 p-3">
                        <div>
                            <p class="text-[11px] text-muted-foreground">Dicatat Oleh</p>
                            <p class="font-semibold text-foreground"><?php echo e($selectedTransaksi->pengguna?->nama_pengguna ?? '-'); ?></p>
                        </div>
                        <div>
                            <p class="text-[11px] text-muted-foreground">Total Diterima / Retur</p>
                            <p class="font-semibold tabular-nums text-foreground">
                                <?php echo e($selectedTransaksi->total_diterima); ?> diterima /
                                <span class="<?php echo e($selectedTransaksi->total_retur > 0 ? 'text-danger' : 'text-muted-foreground'); ?>"><?php echo e($selectedTransaksi->total_retur); ?> retur</span>
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-lg border">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase text-muted-foreground">
                                <tr>
                                    <th class="px-3 py-2">Jenis Drum</th>
                                    <th class="px-3 py-2 text-right">Diterima</th>
                                    <th class="px-3 py-2 text-right">Retur</th>
                                    <th class="px-3 py-2 text-right">Estimasi Jasa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $selectedTransaksi->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $det): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="px-3 py-2.5 font-medium text-foreground">
                                            <?php echo e($det->barang?->nama_barang ?? '-'); ?>

                                            <span class="block text-[11px] font-normal text-muted-foreground"><?php echo e($det->barang?->kapasitas ?? ''); ?></span>
                                        </td>
                                        <td class="px-3 py-2.5 text-right font-semibold tabular-nums text-foreground"><?php echo e($det->jumlah_diterima); ?></td>
                                        <td class="px-3 py-2.5 text-right tabular-nums <?php echo e($det->jumlah_retur > 0 ? 'font-semibold text-danger' : 'text-muted-foreground'); ?>"><?php echo e($det->jumlah_retur); ?></td>
                                        <td class="px-3 py-2.5 text-right tabular-nums text-muted-foreground">
                                            Rp <?php echo e(number_format((int) $det->jumlah_diterima * (int) ($det->barang?->harga_jasa ?? 0), 0, ',', '.')); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedTransaksi->keterangan): ?>
                        <div class="rounded-lg border bg-muted/20 p-3">
                            <p class="text-[11px] font-semibold text-muted-foreground">Keterangan</p>
                            <p class="mt-1 text-foreground"><?php echo e($selectedTransaksi->keterangan); ?></p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="flex justify-end border-t pt-3">
                        <button type="button" wire:click="$set('showDetailModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Modal Konfirmasi Hapus -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDeleteModal && $isGudang): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" wire:click.self="$set('showDeleteModal', false)">
            <div data-gsap-modal class="card w-full max-w-md p-5 shadow-xl">
                <h2 class="text-sm font-semibold text-foreground">Hapus Transaksi Barang Masuk</h2>
                <p class="mt-2 text-xs leading-relaxed text-muted-foreground">
                    Menghapus <strong class="text-foreground"><?php echo e($deleteKode); ?></strong> juga akan menghapus rincian detail barang masuk serta proses drum terkait. Lanjutkan?
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="btn btn-outline min-h-[40px] cursor-pointer">Batal</button>
                    <button type="button" wire:click="hapus" class="btn btn-danger min-h-[40px] cursor-pointer">Ya, Hapus</button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Project_Akhir\resources\views/livewire/barang-masuk-index.blade.php ENDPATH**/ ?>