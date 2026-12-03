<?php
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
?>

<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => $title ?? $pageTitle,'group' => $group ?? $pageGroup]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title ?? $pageTitle),'group' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($group ?? $pageGroup)]); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($header)): ?>
        <div class="mb-2">
            <?php echo e($header); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php echo e($slot); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $attributes = $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $component = $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php /**PATH C:\Project_Akhir\resources\views/layouts/app.blade.php ENDPATH**/ ?>