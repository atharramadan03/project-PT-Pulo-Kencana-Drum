<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title']));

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

foreach (array_filter((['title']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php if (isset($component)) { $__componentOriginalffd1559aa66a8f395998457a9a7970a4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalffd1559aa66a8f395998457a9a7970a4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.head','data' => ['title' => $title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalffd1559aa66a8f395998457a9a7970a4)): ?>
<?php $attributes = $__attributesOriginalffd1559aa66a8f395998457a9a7970a4; ?>
<?php unset($__attributesOriginalffd1559aa66a8f395998457a9a7970a4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalffd1559aa66a8f395998457a9a7970a4)): ?>
<?php $component = $__componentOriginalffd1559aa66a8f395998457a9a7970a4; ?>
<?php unset($__componentOriginalffd1559aa66a8f395998457a9a7970a4); ?>
<?php endif; ?>
</head>
<body class="font-sans text-sm antialiased">
<main id="page-root">
    <?php echo e($slot); ?>

</main>
<div id="toasts" class="pointer-events-none fixed bottom-4 right-4 z-[70] flex w-full max-w-sm flex-col gap-2" aria-live="polite" aria-atomic="true"></div>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH C:\Project_Akhir\resources\views/components/layouts/guest.blade.php ENDPATH**/ ?>