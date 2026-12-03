<?php
    $user = auth()->user();
    $level = $user?->level_akses ?? 'gudang';
    $groups = config('kenanga.navigation_roles.' . $level, []);
    $roleLabel = $user?->label_level ?? 'Admin Gudang';
    $initials = $user?->initials ?? 'PK';
    $homeRoute = $level === 'owner' ? 'owner.dashboard' : 'gudang.dashboard';
?>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col overflow-hidden border-r bg-sidebar print:hidden" aria-label="Navigasi utama">
    <div class="border-b p-3">
        <a href="<?php echo e(route($homeRoute)); ?>" wire:navigate class="flex w-full items-center gap-2.5 rounded-md p-1.5 text-left transition-colors hover:bg-accent focus-ring">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-sm">
                <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => ['class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $attributes = $__attributesOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $component = $__componentOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__componentOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
            </span>
            <span class="sb-label min-w-0 flex-1 leading-tight">
                <span class="block truncate text-sm font-semibold text-foreground"><?php echo e(config('kenanga.brand.workspace')); ?></span>
                <span class="block truncate text-[11px] text-muted-foreground"><?php echo e(config('kenanga.brand.description')); ?></span>
            </span>
        </a>
    </div>

    <nav class="flex-1 space-y-5 overflow-y-auto overflow-x-hidden px-3 pb-4 pt-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <p class="sb-label mb-1.5 px-2 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground"><?php echo e($group['label']); ?></p>
                <ul class="space-y-0.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php if (isset($component)) { $__componentOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.nav-link','data' => ['item' => $item]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['item' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9)): ?>
<?php $attributes = $__attributesOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9; ?>
<?php unset($__attributesOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9)): ?>
<?php $component = $__componentOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9; ?>
<?php unset($__componentOriginal2a216ff9e9eb80e1c598e0a42b5b7ec9); ?>
<?php endif; ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </nav>

    <div class="space-y-2 border-t p-3">
        <a href="<?php echo e(route('profile')); ?>" wire:navigate class="flex min-h-[44px] items-center gap-2.5 rounded-md p-2 transition-colors hover:bg-accent focus-ring">
            <span class="avatar avatar-sm"><?php echo e($initials); ?></span>
            <span class="sb-label min-w-0 flex-1 leading-tight">
                <span class="block truncate text-sm font-medium text-foreground"><?php echo e($user?->nama_pengguna ?? 'Pengguna'); ?></span>
                <span class="block truncate text-xs text-muted-foreground"><?php echo e($roleLabel); ?></span>
            </span>
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="nav-link min-h-[40px] w-full cursor-pointer text-danger hover:bg-danger-soft hover:text-danger">
                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'logout','class' => 'h-4 w-4 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'logout','class' => 'h-4 w-4 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                <span class="sb-label font-medium">Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>
<?php /**PATH C:\Project_Akhir\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>