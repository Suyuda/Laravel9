<?php $__env->startSection('title', $heading); ?>
<?php $__env->startSection('content'); ?>
<section class="panel text-center">
    <h1><?php echo e($heading); ?></h1>
    <p><?php echo e($detail); ?></p>
    <a class="btn action" href="<?php echo e(route('catalog')); ?>">Перейти в каталог</a>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\chudo-obuv\resources\views/errors/status.blade.php ENDPATH**/ ?>