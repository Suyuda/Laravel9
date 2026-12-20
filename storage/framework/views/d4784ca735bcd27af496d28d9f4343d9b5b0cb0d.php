<?php $__env->startSection('title', 'Каталог обуви'); ?>
<?php $__env->startSection('content'); ?>
<section class="intro">
    <div>
        <h1>Каталог обуви</h1>
        <?php if(auth()->guard()->guest()): ?>
            <p><a href="<?php echo e(route('login')); ?>">Войдите</a>, чтобы искать, фильтровать и заказывать обувь.</p>
        <?php else: ?>
            <p>Женская, мужская и детская обувь</p>
        <?php endif; ?>
    </div>
    <div class="decoration" aria-hidden="true"><img src="<?php echo e(asset('images/IMG_WS_174110.png')); ?>" alt=""></div>
</section>
<?php if(auth()->guard()->check()): ?>
    <form action="<?php echo e(route('catalog')); ?>" method="get" class="filter">
        <div class="search">
            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
            <input class="form-control" type="search" maxlength="255" name="q" aria-label="Поиск по названию" placeholder="Поиск по названию" value="<?php echo e($filters['q'] ?? ''); ?>">
        </div>
        <select class="form-select" name="category" aria-label="Категория">
            <option value="">Все категории</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php if(($filters['category'] ?? '') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select class="form-select" name="sort" aria-label="Сортировка по цене">
            <option value="">По умолчанию</option>
            <option value="asc" <?php if(($filters['sort'] ?? '') === 'asc'): echo 'selected'; endif; ?>>Сначала дешевле</option>
            <option value="desc" <?php if(($filters['sort'] ?? '') === 'desc'): echo 'selected'; endif; ?>>Сначала дороже</option>
        </select>
        <button class="btn action">Применить</button>
        <a class="btn light" href="<?php echo e(route('catalog')); ?>">Сбросить</a>
    </form>
<?php endif; ?>
<div class="list-title"><h2><?php echo e(array_filter($filters) ? 'Результаты поиска' : 'Все товары'); ?></h2><span class="count"><?php echo e($products->count()); ?></span></div>
<div class="catalog">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a class="model" href="<?php echo e(route('product', $product)); ?>">
            <img class="photo" src="<?php echo e(asset($product->image)); ?>" alt="<?php echo e($product->name); ?>" <?php if($loop->index > 3): ?> loading="lazy" <?php endif; ?>>
            <div class="info">
                <h3><span><?php echo e($product->manufacturer); ?></span> <b>|</b> <?php echo e($product->name); ?></h3>
                <dl class="facts">
                    <dt>Категория</dt><dd><?php echo e($product->category->name); ?></dd>
                    <dt>Количество</dt><dd><?php echo e($product->stock ? pairs($product->stock) : 'Нет в наличии'); ?></dd>
                    <dt>Состав</dt><dd><?php echo e($product->composition); ?></dd>
                </dl>
            </div>
            <div class="price"><?php echo e(rub($product->price)); ?> <span><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></span></div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="panel text-center"><h2>Товары не найдены</h2><a href="<?php echo e(route('catalog')); ?>">Показать весь каталог</a></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\chudo-obuv\resources\views/catalog.blade.php ENDPATH**/ ?>