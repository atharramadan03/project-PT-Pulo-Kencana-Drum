<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['prefix', 'subtitle']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['prefix', 'subtitle']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $namaPengguna = trim((string) (auth()->user()?->nama_pengguna ?? ''));
    if ($namaPengguna === '') {
        $namaPengguna = 'Rekan';
    }
?>

<div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
    <div class="min-w-0 flex-1">
        <h1 class="text-xl font-semibold leading-snug tracking-tight text-foreground">
            Halo <span class="font-semibold"><?php echo e($namaPengguna); ?></span>, <?php echo e($prefix); ?>

        </h1>
        <p class="mt-1 max-w-3xl text-xs leading-relaxed text-muted-foreground sm:text-[13px]">
            <?php echo e($subtitle); ?>

        </p>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim($slot)): ?>
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            <?php echo e($slot); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Project_Akhir\resources\views/components/admin/dashboard-greeting.blade.php ENDPATH**/ ?>