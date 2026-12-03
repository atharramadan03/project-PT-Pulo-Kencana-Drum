<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'value' => 0,
    'prefix' => '',
    'suffix' => '',
    'duration' => 680,
    'class' => '',
]));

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

foreach (array_filter(([
    'value' => 0,
    'prefix' => '',
    'suffix' => '',
    'duration' => 680,
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $numValue = (float) $value;
    $formattedInitial = $prefix . number_format($numValue, 0, ',', '.') . $suffix;
?>

<span
    wire:key="anim-<?php echo e(md5($prefix . $numValue . $suffix)); ?>"
    x-data="{
        target: <?php echo e($numValue); ?>,
        prefix: <?php echo \Illuminate\Support\Js::from($prefix)->toHtml() ?>,
        suffix: <?php echo \Illuminate\Support\Js::from($suffix)->toHtml() ?>,
        duration: <?php echo e($duration); ?>,
        display: <?php echo \Illuminate\Support\Js::from($formattedInitial)->toHtml() ?>,
        lastRounded: -1,
        formatNum(n) {
            window.__pkdiNumFmt = window.__pkdiNumFmt || new Intl.NumberFormat('id-ID');
            return this.prefix + window.__pkdiNumFmt.format(n) + this.suffix;
        },
        startAnimation() {
            if (this.target === 0) {
                this.display = this.formatNum(0);
                return;
            }
            const startTime = performance.now();
            const step = (now) => {
                const elapsed = Math.max(0, now - startTime);
                const progress = Math.min(elapsed / this.duration, 1);
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const rounded = Math.round(this.target * easeOutQuart);
                if (rounded !== this.lastRounded) {
                    this.lastRounded = rounded;
                    this.display = this.formatNum(rounded);
                }
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    this.display = this.formatNum(Math.round(this.target));
                }
            };
            requestAnimationFrame(step);
        }
    }"
    x-init="startAnimation()"
    x-text="display"
    class="tabular-nums inline-block <?php echo e($class); ?>"
><?php echo e($formattedInitial); ?></span>

<?php /**PATH C:\Project_Akhir\resources\views/components/animated-number.blade.php ENDPATH**/ ?>