<?php $__env->startSection('title', $product->name); ?>
<?php $__env->startSection('content'); ?>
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
<?php endif; ?>К каталогу</a>
<article class="detail">
    <div class="showcase"><img src="<?php echo e(asset($product->image)); ?>" alt="<?php echo e($product->name); ?>"></div>
    <div>
        <p class="eyebrow"><?php echo e($product->category->name); ?> · <?php echo e($product->manufacturer); ?></p>
        <h1><?php echo e($product->name); ?></h1>
        <div class="d-flex align-items-center gap-3 my-4 flex-wrap">
            <strong class="fs-3"><?php echo e(rub($product->price)); ?></strong>
            <span class="count"><?php echo e($product->stock ? 'В наличии · '.pairs($product->stock) : 'Нет в наличии'); ?></span>
        </div>
        <h2>Описание</h2><p><?php echo e($product->description); ?></p>
        <h2>Состав</h2><p><?php echo e($product->composition); ?></p>
        <?php ($buy = auth()->user()?->role === 'buyer' && $product->stock); ?>
        <form method="post" action="<?php echo e(route('cart.add')); ?>" class="purchase">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
            <fieldset>
                <legend>Размер обуви</legend>
                <div class="d-flex flex-wrap gap-2">
                    <?php $__currentLoopData = $product->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="size <?php echo e($variant->stock ? '' : 'sold'); ?>">
                            <?php if($buy): ?>
                                <input type="radio" name="variant_id" value="<?php echo e($variant->id); ?>" required data-stock="<?php echo e($variant->stock); ?>"
                                    <?php if(!$variant->stock): echo 'disabled'; endif; ?> <?php if(old('variant_id') == $variant->id && $variant->stock): echo 'checked'; endif; ?>>
                            <?php endif; ?>
                            <span><?php echo e($variant->size->label); ?></span>
                            <small><?php echo e($variant->stock ? $variant->stock.' шт.' : 'нет'); ?></small>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </fieldset>
            <?php if($buy): ?>
                <div class="buy mt-4">
                    <label>Количество<input class="form-control" type="number" min="1" max="9999" name="quantity" value="<?php echo e(old('quantity', 1)); ?>" required></label>
                    <button class="btn action"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'bag']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bag']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>В корзину</button>
                </div>
            <?php endif; ?>
        </form>
        <?php if(auth()->guard()->guest()): ?>
            <a class="btn action mt-4" href="<?php echo e(route('login', ['product' => $product->id])); ?>">Войти для покупки</a>
        <?php endif; ?>
        <?php if(auth()->user()?->role === 'admin'): ?>
            <a class="btn action mt-4" href="<?php echo e(route('admin.products.edit', $product)); ?>">Редактировать товар</a>
        <?php endif; ?>
    </div>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\chudo-obuv\resources\views/product.blade.php ENDPATH**/ ?>