<div class="space-y-6">
    <!-- Header Halaman -->
    <div data-gsap-header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-foreground">Laporan &amp; Ekspor Gudang</h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                Rekapitulasi transaksi barang masuk, retur, dan progres proses rekondisi drum sesuai rentang tanggal.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="<?php echo e(route('laporan.ekspor.pdf', ['start_date' => $startDate, 'end_date' => $endDate])); ?>"
                target="_blank"
                class="btn btn-primary min-h-[42px] cursor-pointer"
            >
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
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
                <span>Cetak PDF</span>
            </a>
            <a
                href="<?php echo e(route('laporan.ekspor.excel-semua', ['start_date' => $startDate, 'end_date' => $endDate])); ?>"
                class="btn btn-outline min-h-[42px] cursor-pointer"
            >
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'file-spreadsheet','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'file-spreadsheet','class' => 'h-4 w-4']); ?>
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
                <span>Unduh Excel (.xlsx)</span>
            </a>
        </div>
    </div>

    <!-- Filter Periode -->
    <div data-gsap-panel class="card p-4">
        <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-3">
            <div class="space-y-1.5">
                <label for="lap_start" class="label block text-xs">Tanggal Mulai</label>
                <input wire:model.live="startDate" id="lap_start" type="date" class="input text-xs" />
            </div>
            <div class="space-y-1.5">
                <label for="lap_end" class="label block text-xs">Tanggal Akhir</label>
                <input wire:model.live="endDate" id="lap_end" type="date" class="input text-xs" />
            </div>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="resetPeriode" class="btn btn-outline min-h-[40px] cursor-pointer text-xs">
                    Bulan Berjalan
                </button>
            </div>
        </div>
    </div>

    <!-- Ringkasan Periode -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Drum Diterima</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground"><?php echo e(number_format($totalDiterima, 0, ',', '.')); ?> unit</p>
            <p class="mt-1 text-[11px] text-muted-foreground"><?php echo e($barangMasuk->count()); ?> transaksi masuk</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Drum Diretur</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-danger"><?php echo e(number_format($totalRetur, 0, ',', '.')); ?> unit</p>
            <p class="mt-1 text-[11px] text-muted-foreground">Ditolak saat kedatangan</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Diproses / Rusak</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground"><?php echo e(number_format($totalDiproses, 0, ',', '.')); ?> unit</p>
            <p class="mt-1 text-[11px] text-danger"><?php echo e(number_format($totalRusak, 0, ',', '.')); ?> unit rusak saat proses</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Estimasi Nilai Jasa</p>
            <p class="mt-1 text-xl font-semibold tabular-nums text-success sm:text-2xl">Rp <?php echo e(number_format($estimasiNilai, 0, ',', '.')); ?></p>
            <p class="mt-1 text-[11px] text-muted-foreground">Berdasarkan tarif master barang</p>
        </div>
    </div>

    <!-- Tabel Preview Barang Masuk -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col justify-between gap-2 border-b px-5 py-3.5 sm:flex-row sm:items-center">
            <h2 class="text-sm font-semibold text-foreground">Rekap Barang Masuk (<?php echo e($barangMasuk->count()); ?>)</h2>
            <a href="<?php echo e(route('laporan.ekspor.excel-barang-masuk', ['start_date' => $startDate, 'end_date' => $endDate])); ?>" class="text-xs font-semibold text-primary hover:underline">
                Ekspor Excel Barang Masuk
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-2.5 whitespace-nowrap">Kode</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Pemasok</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Petugas</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Diterima</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Retur</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $barangMasuk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-2.5 font-mono font-semibold text-foreground whitespace-nowrap"><?php echo e($bm->kode_transaksi); ?></td>
                            <td class="px-4 py-2.5 tabular-nums text-muted-foreground whitespace-nowrap"><?php echo e($bm->tgl_masuk?->format('d/m/Y')); ?></td>
                            <td class="px-4 py-2.5 font-medium text-foreground whitespace-nowrap"><?php echo e($bm->pemasok?->nama_pemasok ?? '-'); ?></td>
                            <td class="px-4 py-2.5 text-muted-foreground whitespace-nowrap"><?php echo e($bm->pengguna?->nama_pengguna ?? '-'); ?></td>
                            <td class="px-4 py-2.5 text-right font-semibold tabular-nums text-foreground whitespace-nowrap"><?php echo e(number_format($bm->total_diterima, 0, ',', '.')); ?></td>
                            <td class="px-4 py-2.5 text-right tabular-nums whitespace-nowrap <?php echo e($bm->total_retur > 0 ? 'font-semibold text-danger' : 'text-muted-foreground'); ?>"><?php echo e(number_format($bm->total_retur, 0, ',', '.')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                Tidak ada transaksi barang masuk pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Preview Proses Drum -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col justify-between gap-2 border-b px-5 py-3.5 sm:flex-row sm:items-center">
            <h2 class="text-sm font-semibold text-foreground">Rekap Proses Drum (<?php echo e($prosesList->count()); ?>)</h2>
            <a href="<?php echo e(route('laporan.ekspor.excel-proses', ['start_date' => $startDate, 'end_date' => $endDate])); ?>" class="text-xs font-semibold text-primary hover:underline">
                Ekspor Excel Proses Drum
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-2.5 whitespace-nowrap">Kode Proses</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Barang Masuk</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Tahap</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Diproses</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Rusak</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $prosesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-2.5 font-mono font-semibold text-foreground whitespace-nowrap"><?php echo e($pr->kode_proses); ?></td>
                            <td class="px-4 py-2.5 font-mono text-muted-foreground whitespace-nowrap"><?php echo e($pr->barangMasuk?->kode_transaksi ?? '-'); ?></td>
                            <td class="px-4 py-2.5 tabular-nums text-muted-foreground whitespace-nowrap"><?php echo e($pr->tgl_proses?->format('d/m/Y')); ?></td>
                            <td class="px-4 py-2.5 text-foreground whitespace-nowrap"><?php echo e($pr->label_tahap); ?></td>
                            <td class="px-4 py-2.5 text-right font-semibold tabular-nums text-foreground whitespace-nowrap"><?php echo e(number_format($pr->jumlah_diproses, 0, ',', '.')); ?></td>
                            <td class="px-4 py-2.5 text-right tabular-nums whitespace-nowrap <?php echo e($pr->jumlah_rusak > 0 ? 'font-semibold text-danger' : 'text-muted-foreground'); ?>"><?php echo e(number_format($pr->jumlah_rusak, 0, ',', '.')); ?></td>
                            <td class="px-4 py-2.5 whitespace-nowrap">
                                <span class="badge <?php echo e($pr->status_proses === 'selesai' ? 'badge-success' : 'badge-warning'); ?>">
                                    <?php echo e($pr->status_proses === 'selesai' ? 'Selesai' : 'Dalam Proses'); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                Tidak ada catatan proses drum pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php /**PATH C:\Project_Akhir\resources\views/livewire/laporan-index.blade.php ENDPATH**/ ?>