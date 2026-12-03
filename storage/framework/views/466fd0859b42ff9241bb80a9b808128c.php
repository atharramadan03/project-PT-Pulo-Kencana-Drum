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
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo e($title); ?> · <?php echo e(config('kenanga.name')); ?></title>
<script>
    (function () {
        var CUSTOM_VARS = ['--p-light', '--pf-light', '--p-dark', '--pf-dark', '--soft-light', '--soft-dark', '--sf-light', '--sf-dark'];
        function normHex(v) {
            if (!v) return null;
            var s = String(v).trim().replace(/^#/, '');
            if (/^[0-9a-fA-F]{3}$/.test(s)) s = s[0] + s[0] + s[1] + s[1] + s[2] + s[2];
            return /^[0-9a-fA-F]{6}$/.test(s) ? '#' + s.toLowerCase() : null;
        }
        function hexToHsl(hex) {
            var n = parseInt(hex.slice(1), 16);
            var rn = ((n >> 16) & 255) / 255, gn = ((n >> 8) & 255) / 255, bn = (n & 255) / 255;
            var max = Math.max(rn, gn, bn), min = Math.min(rn, gn, bn), h = 0, s = 0, l = (max + min) / 2;
            if (max !== min) {
                var d = max - min;
                s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
                if (max === rn) h = (gn - bn) / d + (gn < bn ? 6 : 0);
                else if (max === gn) h = (bn - rn) / d + 2;
                else h = (rn - gn) / d + 4;
                h /= 6;
            }
            var lin = function (c) { return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4); };
            var lum = 0.2126 * lin(rn) + 0.7152 * lin(gn) + 0.0722 * lin(bn);
            return { h: +(h * 360).toFixed(1), s: +(s * 100).toFixed(1), l: +(l * 100).toFixed(1), lum: lum };
        }
        function applyCustomVars(root, hex) {
            var norm = normHex(hex);
            if (!norm) return;
            var c = hexToHsl(norm);
            var pfLight = c.lum > 0.36 ? '224 30% 10%' : '0 0% 100%';
            var darkL = c.l < 38 ? 58 : (c.l > 90 ? 84 : c.l);
            var pfDark = c.l < 38 ? '224 30% 10%' : pfLight;
            root.style.setProperty('--p-light', c.h + ' ' + c.s + '% ' + c.l + '%');
            root.style.setProperty('--pf-light', pfLight);
            root.style.setProperty('--p-dark', c.h + ' ' + c.s + '% ' + darkL + '%');
            root.style.setProperty('--pf-dark', pfDark);
            root.style.setProperty('--soft-light', c.h + ' ' + Math.min(c.s, 95).toFixed(1) + '% 96%');
            root.style.setProperty('--soft-dark', c.h + ' ' + Math.min(c.s, 45).toFixed(1) + '% 17%');
            root.style.setProperty('--sf-light', c.h + ' ' + Math.min(c.s, 90).toFixed(1) + '% ' + Math.max(22, Math.min(c.l, 38)).toFixed(1) + '%');
            root.style.setProperty('--sf-dark', c.h + ' ' + Math.min(c.s, 92).toFixed(1) + '% 80%');
        }
        function clearCustomVars(root) {
            CUSTOM_VARS.forEach(function (v) { root.style.removeProperty(v); });
        }
        window.__kenangaPrefs = { normHex: normHex, applyCustomVars: applyCustomVars, clearCustomVars: clearCustomVars };
        try {
            var root = document.documentElement;
            var get = function (key) { return localStorage.getItem(key); };
            var theme = get('theme');
            if (theme === 'light' || theme === 'dark') root.dataset.theme = theme;
            var accent = get('accent');
            if (accent === 'custom') {
                var customHex = normHex(get('accent_custom'));
                if (customHex) {
                    root.dataset.accent = 'custom';
                    applyCustomVars(root, customHex);
                }
            } else if (accent && accent !== 'indigo') {
                root.dataset.accent = accent;
            }
            var radius = get('radius');
            if (radius) root.style.setProperty('--radius', radius + 'rem');
            if (get('sbmode') === 'mini') root.dataset.sbmode = 'mini';
        } catch (error) {}
    })();
</script>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
<?php /**PATH C:\Project_Akhir\resources\views/components/layouts/head.blade.php ENDPATH**/ ?>