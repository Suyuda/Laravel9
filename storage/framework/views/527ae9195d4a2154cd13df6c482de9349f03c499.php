<?php $__env->startSection('title', 'Вход'); ?>
<?php $__env->startSection('content'); ?>
<section class="panel auth-form">
    <h1>Вход</h1>
    <form method="post" action="<?php echo e(route('login')); ?>" class="fields">
        <?php echo csrf_field(); ?>
        <?php if(request()->integer('product') > 0): ?>
            <input type="hidden" name="product" value="<?php echo e(request()->integer('product')); ?>">
        <?php endif; ?>
        <label>Электронная почта<input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control" required maxlength="255" autocomplete="email"></label>
        <label>Пароль<input type="password" name="password" class="form-control" required autocomplete="current-password"></label>
        <button class="btn action">Войти</button>
    </form>
    <p class="mt-4 mb-0">Нет аккаунта? <a href="<?php echo e(route('register')); ?>">Зарегистрироваться</a></p>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\chudo-obuv\resources\views/auth/login.blade.php ENDPATH**/ ?>