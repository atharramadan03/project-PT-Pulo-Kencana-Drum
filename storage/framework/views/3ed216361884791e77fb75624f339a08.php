<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="space-y-6">
        <div data-gsap-header class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-foreground">Profil Pengguna</h1>
                <p class="mt-0.5 text-xs text-muted-foreground">Kelola informasi identitas akun dan perbarui kata sandi</p>
            </div>
            <span class="badge badge-soft w-fit font-semibold">
                <?php echo e(auth()->user()->label_level); ?>

            </span>
        </div>

        <div
            data-gsap-panel
            x-data="{
                name: <?php echo \Illuminate\Support\Js::from(auth()->user()->nama_pengguna)->toHtml() ?>,
                username: <?php echo \Illuminate\Support\Js::from(auth()->user()->username ?? '')->toHtml() ?>,
                email: <?php echo \Illuminate\Support\Js::from(auth()->user()->email)->toHtml() ?>,
                initials: <?php echo \Illuminate\Support\Js::from(auth()->user()->initials)->toHtml() ?>
            }"
            @profile-updated.window="
                if ($event.detail.name) name = $event.detail.name;
                if ($event.detail.username !== undefined) username = $event.detail.username;
                if ($event.detail.email) email = $event.detail.email;
                if ($event.detail.initials) initials = $event.detail.initials;
            "
            class="card flex flex-col items-start justify-between gap-4 p-5 sm:flex-row sm:items-center"
        >
            <div class="flex items-center gap-3.5">
                <div class="avatar avatar-lg bg-primary font-semibold text-primary-foreground" x-text="initials">
                    <?php echo e(auth()->user()->initials); ?>

                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-semibold text-foreground" x-text="name"><?php echo e(auth()->user()->nama_pengguna); ?></h2>
                        <span class="badge badge-soft"><?php echo e(auth()->user()->label_level); ?></span>
                    </div>
                    <p class="mt-0.5 text-xs text-muted-foreground">
                        <span x-show="username" class="font-medium text-foreground" x-text="'@' + username"><?php echo e(auth()->user()->username ? '@' . auth()->user()->username : ''); ?></span>
                        <span x-show="username" class="mx-1 text-border">&bull;</span>
                        <span x-text="email"><?php echo e(auth()->user()->email); ?></span>
                    </p>
                </div>
            </div>

            <span class="badge badge-success">
                Status: <?php echo e(ucfirst(auth()->user()->status_akun ?? 'aktif')); ?>

            </span>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
            <div data-gsap-panel class="card overflow-hidden">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('profile.update-profile-information-form', []);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2419982742-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>

            <div data-gsap-panel class="card overflow-hidden">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('profile.update-password-form', []);

$__key = null;

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2419982742-1', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key);

echo $__html;

unset($__html);
unset($__key);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Project_Akhir\resources\views/profile.blade.php ENDPATH**/ ?>