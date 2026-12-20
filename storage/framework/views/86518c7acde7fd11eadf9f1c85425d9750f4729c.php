<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['name']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['name']); ?>
<?php foreach (array_filter((['name']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<svg class="icon" width="20" height="20" fill="currentColor" aria-hidden="true">
    <use href="<?php echo e(asset('assets/icons.svg')); ?>#<?php echo e($name); ?>"></use>
</svg>
<?php /**PATH C:\OSPanel\domains\chudo-obuv\resources\views/components/icon.blade.php ENDPATH**/ ?>