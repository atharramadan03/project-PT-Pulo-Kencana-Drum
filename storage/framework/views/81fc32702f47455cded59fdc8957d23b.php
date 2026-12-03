<div class="space-y-6">
    <!-- Header Sambutan -->
    <div data-gsap-header>
        <?php if (isset($component)) { $__componentOriginal9c4c8515e2388c7665cc052e71a22247 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9c4c8515e2388c7665cc052e71a22247 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.dashboard-greeting','data' => ['prefix' => $isOwner ? 'Ringkasan Pemantauan Gudang' : 'Pusat Operasional Gudang','subtitle' => $isOwner
                ? 'Pantau kedatangan drum, hasil sortir retur, progres rekondisi, serta kelola master barang, pemasok, dan akun pengguna.'
                : 'Catat transaksi barang masuk dari pemasok, kelola retur drum, dan perbarui progres tahapan rekondisi gudang.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.dashboard-greeting'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['prefix' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isOwner ? 'Ringkasan Pemantauan Gudang' : 'Pusat Operasional Gudang'),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isOwner
                ? 'Pantau kedatangan drum, hasil sortir retur, progres rekondisi, serta kelola master barang, pemasok, dan akun pengguna.'
                : 'Catat transaksi barang masuk dari pemasok, kelola retur drum, dan perbarui progres tahapan rekondisi gudang.')]); ?>
            <div class="inline-flex items-center gap-2 rounded-lg border bg-card px-3 py-2 text-xs text-muted-foreground whitespace-nowrap">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'calendar','class' => 'h-3.5 w-3.5 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'calendar','class' => 'h-3.5 w-3.5 shrink-0']); ?>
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
                <span><?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></span>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOwner): ?>
                <a href="<?php echo e(route('owner.barang')); ?>" wire:navigate class="btn btn-primary min-h-[40px] cursor-pointer">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'package','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'package','class' => 'h-4 w-4']); ?>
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
                    <span>Master Barang</span>
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('gudang.barang-masuk')); ?>" wire:navigate class="btn btn-primary min-h-[40px] cursor-pointer">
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
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9c4c8515e2388c7665cc052e71a22247)): ?>
<?php $attributes = $__attributesOriginal9c4c8515e2388c7665cc052e71a22247; ?>
<?php unset($__attributesOriginal9c4c8515e2388c7665cc052e71a22247); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9c4c8515e2388c7665cc052e71a22247)): ?>
<?php $component = $__componentOriginal9c4c8515e2388c7665cc052e71a22247; ?>
<?php unset($__componentOriginal9c4c8515e2388c7665cc052e71a22247); ?>
<?php endif; ?>
    </div>

    <!-- Baris 1: 4 Kartu Metrik Utama (Asli dari Database) -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <p class="truncate text-xs font-medium text-muted-foreground">Total Drum Diterima</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-info-soft text-info">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-down-left','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-down-left','class' => 'h-4 w-4']); ?>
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
            </div>
            <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                <?php if (isset($component)) { $__componentOriginal2744d58b74d899fb61e584ff302f6487 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2744d58b74d899fb61e584ff302f6487 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.animated-number','data' => ['value' => $totalDrumDiterima]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('animated-number'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalDrumDiterima)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2744d58b74d899fb61e584ff302f6487)): ?>
<?php $attributes = $__attributesOriginal2744d58b74d899fb61e584ff302f6487; ?>
<?php unset($__attributesOriginal2744d58b74d899fb61e584ff302f6487); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2744d58b74d899fb61e584ff302f6487)): ?>
<?php $component = $__componentOriginal2744d58b74d899fb61e584ff302f6487; ?>
<?php unset($__componentOriginal2744d58b74d899fb61e584ff302f6487); ?>
<?php endif; ?>
            </h3>
            <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                <span class="font-medium text-foreground"><?php echo e(number_format($totalTransaksiMasuk, 0, ',', '.')); ?> transaksi</span>
                <span class="text-muted-foreground"><?php echo e(number_format($totalDrumRetur, 0, ',', '.')); ?> retur</span>
            </div>
        </div>

        <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <p class="truncate text-xs font-medium text-muted-foreground">Sedang Diproses</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-warning-soft text-warning">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'layers','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'layers','class' => 'h-4 w-4']); ?>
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
            </div>
            <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                <?php if (isset($component)) { $__componentOriginal2744d58b74d899fb61e584ff302f6487 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2744d58b74d899fb61e584ff302f6487 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.animated-number','data' => ['value' => $totalSedangDiproses]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('animated-number'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalSedangDiproses)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2744d58b74d899fb61e584ff302f6487)): ?>
<?php $attributes = $__attributesOriginal2744d58b74d899fb61e584ff302f6487; ?>
<?php unset($__attributesOriginal2744d58b74d899fb61e584ff302f6487); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2744d58b74d899fb61e584ff302f6487)): ?>
<?php $component = $__componentOriginal2744d58b74d899fb61e584ff302f6487; ?>
<?php unset($__componentOriginal2744d58b74d899fb61e584ff302f6487); ?>
<?php endif; ?>
            </h3>
            <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                <span class="font-medium text-foreground"><?php echo e(number_format($totalSelesaiDiproses, 0, ',', '.')); ?> selesai</span>
                <span class="text-muted-foreground">Tahap rekondisi</span>
            </div>
        </div>

        <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <p class="truncate text-xs font-medium text-muted-foreground">Drum Rusak Proses</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-danger-soft text-danger">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'triangle-alert','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'triangle-alert','class' => 'h-4 w-4']); ?>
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
            </div>
            <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                <?php if (isset($component)) { $__componentOriginal2744d58b74d899fb61e584ff302f6487 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2744d58b74d899fb61e584ff302f6487 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.animated-number','data' => ['value' => $totalDrumRusak]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('animated-number'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalDrumRusak)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2744d58b74d899fb61e584ff302f6487)): ?>
<?php $attributes = $__attributesOriginal2744d58b74d899fb61e584ff302f6487; ?>
<?php unset($__attributesOriginal2744d58b74d899fb61e584ff302f6487); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2744d58b74d899fb61e584ff302f6487)): ?>
<?php $component = $__componentOriginal2744d58b74d899fb61e584ff302f6487; ?>
<?php unset($__componentOriginal2744d58b74d899fb61e584ff302f6487); ?>
<?php endif; ?>
            </h3>
            <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                <span class="font-medium text-danger">Gagal saat proses</span>
                <span class="text-muted-foreground">Terpisah dari retur</span>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOwner): ?>
            <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
                <div class="flex items-center justify-between gap-2">
                    <p class="truncate text-xs font-medium text-muted-foreground">Estimasi Nilai Jasa</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-success-soft text-success">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trending-up','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trending-up','class' => 'h-4 w-4']); ?>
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
                </div>
                <h3 class="mt-2 text-xl font-semibold leading-tight tabular-nums text-foreground sm:text-2xl">
                    Rp <?php echo e(number_format($estimasiNilaiJasa, 0, ',', '.')); ?>

                </h3>
                <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                    <span class="font-medium text-foreground"><?php echo e($totalMasterBarang); ?> jenis drum</span>
                    <span class="text-muted-foreground"><?php echo e($totalMasterPemasok); ?> pemasok</span>
                </div>
            </div>
        <?php else: ?>
            <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
                <div class="flex items-center justify-between gap-2">
                    <p class="truncate text-xs font-medium text-muted-foreground">Referensi Master Aktif</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-success-soft text-success">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'package','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'package','class' => 'h-4 w-4']); ?>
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
                </div>
                <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                    <?php echo e($totalMasterBarang); ?> Jenis
                </h3>
                <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                    <span class="font-medium text-foreground"><?php echo e($totalMasterPemasok); ?> pemasok terdaftar</span>
                    <span class="text-muted-foreground">Dikelola Owner</span>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Baris 2: Grafik 8 Hari Terakhir (2 kolom) + Distribusi 4 Tahap Proses (1 kolom) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div
            data-gsap-panel
            x-data="{
                activeIdx: null,
                showMasuk: true,
                showProses: true,
                showRusak: true,
                days: <?php echo \Illuminate\Support\Js::from($trackerData)->toHtml() ?>
            }"
            class="card flex flex-col justify-between p-5 lg:col-span-2"
        >
            <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-foreground">Volume Barang Masuk &amp; Proses Drum (8 Hari Terakhir)</h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">Arahkan kursor atau ketuk titik tanggal untuk rincian harian</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-muted-foreground">
                    <button type="button" @click="showMasuk = !showMasuk" :class="showMasuk ? 'opacity-100 font-medium text-foreground' : 'opacity-40'" class="inline-flex cursor-pointer items-center gap-1.5 transition">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#2563EB]"></span>
                        <span>Masuk</span>
                    </button>
                    <button type="button" @click="showProses = !showProses" :class="showProses ? 'opacity-100 font-medium text-foreground' : 'opacity-40'" class="inline-flex cursor-pointer items-center gap-1.5 transition">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#10B981]"></span>
                        <span>Diproses</span>
                    </button>
                    <button type="button" @click="showRusak = !showRusak" :class="showRusak ? 'opacity-100 font-medium text-foreground' : 'opacity-40'" class="inline-flex cursor-pointer items-center gap-1.5 transition">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#EF4444]"></span>
                        <span>Rusak</span>
                    </button>
                </div>
            </div>

            <div class="relative w-full select-none pt-1" @mouseleave="activeIdx = null">
                <div
                    x-show="activeIdx !== null"
                    x-cloak
                    x-transition.opacity.duration.150ms
                    :style="activeIdx !== null ? (activeIdx > 4 ? 'right: ' + (100 - days[activeIdx].pctX + 3) + '%; left: auto;' : 'left: ' + Math.max(6, days[activeIdx].pctX + 3) + '%;') : ''"
                    class="pointer-events-none absolute top-2 z-20 w-48 rounded-xl border bg-popover p-3 text-xs text-popover-foreground shadow-lg"
                >
                    <template x-if="activeIdx !== null">
                        <div class="space-y-1.5">
                            <div class="border-b pb-1.5 text-[11px] font-semibold text-muted-foreground" x-text="days[activeIdx].fullDate"></div>
                            <div class="flex items-center justify-between" x-show="showMasuk">
                                <span class="text-muted-foreground">Barang Masuk</span>
                                <span class="font-semibold tabular-nums text-foreground" x-text="days[activeIdx].masuk + ' unit'"></span>
                            </div>
                            <div class="flex items-center justify-between" x-show="showProses">
                                <span class="text-muted-foreground">Diproses</span>
                                <span class="font-semibold tabular-nums text-foreground" x-text="days[activeIdx].proses + ' unit'"></span>
                            </div>
                            <div class="flex items-center justify-between" x-show="showRusak">
                                <span class="text-muted-foreground">Rusak Proses</span>
                                <span class="font-semibold tabular-nums text-danger" x-text="days[activeIdx].rusak + ' unit'"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <svg viewBox="0 0 640 205" class="h-52 w-full overflow-visible">
                    <defs>
                        <linearGradient id="gradMasukPkdi" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#2563EB" stop-opacity="0.18" />
                            <stop offset="100%" stop-color="#2563EB" stop-opacity="0.0" />
                        </linearGradient>
                        <linearGradient id="gradProsesPkdi" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#10B981" stop-opacity="0.18" />
                            <stop offset="100%" stop-color="#10B981" stop-opacity="0.0" />
                        </linearGradient>
                    </defs>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [1, 0.75, 0.5, 0.25, 0]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ratio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $yPos = round(176 - ($ratio * 158), 1);
                            $yVal = (int) round($yMax * $ratio);
                        ?>
                        <line x1="42" y1="<?php echo e($yPos); ?>" x2="620" y2="<?php echo e($yPos); ?>" stroke="currentColor" class="text-border" stroke-width="1" />
                        <text x="34" y="<?php echo e($yPos + 4); ?>" text-anchor="end" class="fill-muted-foreground text-[10px] font-medium"><?php echo e($yVal); ?></text>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chartMasuk['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <text
                            x="<?php echo e($pt['x']); ?>"
                            y="196"
                            text-anchor="middle"
                            :class="activeIdx === <?php echo e($idx); ?> ? 'fill-primary font-bold' : 'fill-muted-foreground font-medium'"
                            class="text-[10px] transition-colors"
                        ><?php echo e($xLabels[$idx]); ?></text>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <path x-show="showMasuk" d="<?php echo e($chartMasuk['area']); ?>" fill="url(#gradMasukPkdi)" />
                    <path x-show="showProses" d="<?php echo e($chartProses['area']); ?>" fill="url(#gradProsesPkdi)" />

                    <path x-show="showMasuk" d="<?php echo e($chartMasuk['line']); ?>" fill="none" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" />
                    <path x-show="showProses" d="<?php echo e($chartProses['line']); ?>" fill="none" stroke="#10B981" stroke-width="2.2" stroke-linecap="round" />
                    <path x-show="showRusak" d="<?php echo e($chartRusak['line']); ?>" fill="none" stroke="#EF4444" stroke-width="1.8" stroke-dasharray="4 3" stroke-linecap="round" />

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chartMasuk['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <circle x-show="showMasuk" cx="<?php echo e($pt['x']); ?>" cy="<?php echo e($pt['y']); ?>" :r="activeIdx === <?php echo e($idx); ?> ? 5 : 3.2" fill="#2563EB" stroke="hsl(var(--card))" stroke-width="1.5" />
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chartProses['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <circle x-show="showProses" cx="<?php echo e($pt['x']); ?>" cy="<?php echo e($pt['y']); ?>" :r="activeIdx === <?php echo e($idx); ?> ? 5 : 3.2" fill="#10B981" stroke="hsl(var(--card))" stroke-width="1.5" />
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chartMasuk['points']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $colWidth = 72;
                            $rectX = max(36, round($pt['x'] - ($colWidth / 2), 1));
                        ?>
                        <rect
                            x="<?php echo e($rectX); ?>"
                            y="10"
                            width="<?php echo e($colWidth); ?>"
                            height="185"
                            fill="transparent"
                            class="cursor-pointer"
                            @mouseenter="activeIdx = <?php echo e($idx); ?>"
                            @click="activeIdx = activeIdx === <?php echo e($idx); ?> ? null : <?php echo e($idx); ?>"
                        />
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </svg>
            </div>
        </div>

        <!-- Ringkasan 4 Tahap Rekondisi -->
        <div data-gsap-panel class="card flex flex-col justify-between p-5">
            <div>
                <h2 class="text-sm font-semibold text-foreground">Distribusi 4 Tahap Proses</h2>
                <p class="mt-0.5 text-xs text-muted-foreground">Akumulasi unit pada lini rekondisi drum</p>

                <div class="mt-5 space-y-4">
                    <?php
                        $stages = [
                            ['label' => 'Penyortiran', 'val' => $tahapSummary['penyortiran'], 'bar' => 'bg-blue-600'],
                            ['label' => 'Peniupan (Denting)', 'val' => $tahapSummary['peniupan'], 'bar' => 'bg-amber-500'],
                            ['label' => 'Pencucian', 'val' => $tahapSummary['pencucian'], 'bar' => 'bg-cyan-600'],
                            ['label' => 'Pengecatan', 'val' => $tahapSummary['pengecatan'], 'bar' => 'bg-emerald-600'],
                        ];
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $pct = (int) round(($stage['val'] / $totalUnitTerproses) * 100); ?>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-foreground"><?php echo e($stage['label']); ?></span>
                                <span class="tabular-nums text-muted-foreground"><?php echo e(number_format($stage['val'], 0, ',', '.')); ?> unit (<?php echo e($pct); ?>%)</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-muted">
                                <div class="h-full rounded-full <?php echo e($stage['bar']); ?> transition-all duration-500" style="width: <?php echo e($pct); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOwner): ?>
                <div class="mt-6 flex items-center justify-between border-t pt-3.5 text-xs">
                    <span class="text-muted-foreground">Akun aktif terdaftar</span>
                    <a href="<?php echo e(route('owner.pengguna')); ?>" wire:navigate class="font-semibold text-primary hover:underline">
                        <?php echo e($totalPenggunaAktif); ?> Pengguna
                    </a>
                </div>
            <?php else: ?>
                <div class="mt-6 border-t pt-3.5">
                    <a href="<?php echo e(route('gudang.proses-drum')); ?>" wire:navigate class="btn btn-outline w-full min-h-[40px] cursor-pointer text-xs">
                        <span>Buka Halaman Proses Drum</span>
                    </a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Baris 3: Barang Masuk Terbaru & Proses Drum Terbaru -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Barang Masuk Terbaru -->
        <div data-gsap-panel class="card overflow-hidden">
            <div class="flex items-center justify-between border-b px-5 py-3.5">
                <div>
                    <h2 class="text-sm font-semibold text-foreground">Transaksi Barang Masuk Terbaru</h2>
                    <p class="text-xs text-muted-foreground">Kedatangan drum terakhir beserta retur sortir</p>
                </div>
                <a href="<?php echo e(route($isOwner ? 'owner.barang-masuk' : 'gudang.barang-masuk')); ?>" wire:navigate class="text-xs font-semibold text-primary hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-2.5 whitespace-nowrap">Kode</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Pemasok</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Diterima</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Retur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestMasuk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="transition-colors hover:bg-muted/40">
                                <td class="px-4 py-3 font-mono font-semibold text-foreground whitespace-nowrap"><?php echo e($bm->kode_transaksi); ?></td>
                                <td class="px-4 py-3 text-foreground">
                                    <span class="block max-w-[180px] truncate font-medium"><?php echo e($bm->pemasok?->nama_pemasok ?? '-'); ?></span>
                                    <span class="text-[11px] text-muted-foreground"><?php echo e($bm->details->count()); ?> jenis drum</span>
                                </td>
                                <td class="px-4 py-3 tabular-nums text-muted-foreground whitespace-nowrap"><?php echo e($bm->tgl_masuk?->format('d/m/Y')); ?></td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums text-foreground whitespace-nowrap"><?php echo e(number_format($bm->total_diterima, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap <?php echo e($bm->total_retur > 0 ? 'font-semibold text-danger' : 'text-muted-foreground'); ?>">
                                    <?php echo e(number_format($bm->total_retur, 0, ',', '.')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                    Belum ada transaksi barang masuk yang tercatat.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Proses Drum Terbaru -->
        <div data-gsap-panel class="card overflow-hidden">
            <div class="flex items-center justify-between border-b px-5 py-3.5">
                <div>
                    <h2 class="text-sm font-semibold text-foreground">Aktivitas Proses Drum Terbaru</h2>
                    <p class="text-xs text-muted-foreground">Progres pengerjaan rekondisi berdasarkan barang masuk</p>
                </div>
                <a href="<?php echo e(route($isOwner ? 'owner.proses-drum' : 'gudang.proses-drum')); ?>" wire:navigate class="text-xs font-semibold text-primary hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-2.5 whitespace-nowrap">Kode Proses</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Tahap</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Diproses</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Rusak</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestProses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="transition-colors hover:bg-muted/40">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="block font-mono font-semibold text-foreground"><?php echo e($pr->kode_proses); ?></span>
                                    <span class="text-[11px] text-muted-foreground"><?php echo e($pr->barangMasuk?->kode_transaksi ?? '-'); ?></span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="font-medium text-foreground"><?php echo e($pr->label_tahap); ?></span>
                                    <span class="block text-[11px] text-muted-foreground"><?php echo e($pr->tgl_proses?->format('d/m/Y')); ?></span>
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
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                    Belum ada catatan proses rekondisi drum.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\Project_Akhir\resources\views/livewire/dashboard-utama.blade.php ENDPATH**/ ?>