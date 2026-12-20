<?php $__env->startSection('title', 'Корзина'); ?>
<?php $__env->startSection('content'); ?>
<h1>Корзина</h1>
<a class="back" href="<?php echo e(route('catalog')); ?>"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-left']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-left']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>Продолжить покупки</a>
<?php if($items->isEmpty()): ?>
    <div class="panel text-center"><h2>Корзина пока пуста</h2>Выберите модель и размер в каталоге.</div>
<?php else: ?>
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($v = $item->variant); ?>
        <article class="panel cart-row">
            <img class="thumb" src="<?php echo e(asset($v->product->image)); ?>" alt="">
            <div>
                <h2><a href="<?php echo e(route('product', $v->product)); ?>"><?php echo e($v->product->name); ?></a></h2>
                <p class="mb-1">Размер <?php echo e($v->size->label); ?> · В наличии <?php echo e($v->stock); ?> шт.</p>
                <small><?php echo e(rub($v->product->price)); ?> за пару</small>
                <?php if($item->quantity > $v->stock): ?>
                    <div class="text-danger">Уменьшите количество или удалите позицию.</div>
                <?php endif; ?>
            </div>
            <form class="quantity" method="post" action="<?php echo e(route('cart.update', $v)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <label>Количество<input class="form-control" type="number" name="quantity" value="<?php echo e($item->quantity); ?>" min="1" max="<?php echo e($v->stock); ?>" required <?php if(!$v->stock): echo 'disabled'; endif; ?>></label>
                <button class="btn light" <?php if(!$v->stock): echo 'disabled'; endif; ?>>Сохранить</button>
            </form>
            <strong><?php echo e(rub($item->subtotal)); ?></strong>
            <form method="post" action="<?php echo e(route('cart.remove', $v)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn remove" title="Удалить позицию" aria-label="Удалить позицию"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash3']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></button>
            </form>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <section class="summary">
        <h2>Итого &nbsp; <?php echo e(rub($total)); ?></h2>
        <form method="post" action="<?php echo e(route('cart.clear')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="btn light">Отказаться от заказа</button>
        </form>
        <form method="post" action="<?php echo e(route('checkout')); ?>" id="checkout"><?php echo csrf_field(); ?>
            <input type="hidden" name="revision" value="<?php echo e($revision); ?>">
            <button class="btn action" <?php if(!$available): echo 'disabled'; endif; ?>>Оформить заказ</button>
        </form>
    </section>
    <p class="mt-3" id="unsaved" hidden>Сохраните изменения количества перед оформлением заказа.</p>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\chudo-obuv\resources\views/cart.blade.php ENDPATH**/ ?>