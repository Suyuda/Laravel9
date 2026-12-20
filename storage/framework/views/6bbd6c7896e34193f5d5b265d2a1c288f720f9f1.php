<?php $__env->startSection('title', $product->exists ? 'Изменение товара' : 'Новый товар'); ?>
<?php $__env->startSection('content'); ?>
<a class="back" href="<?php echo e(route('admin.products.index')); ?>"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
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
<?php endif; ?>Управление товарами</a>
<h1><?php echo $__env->yieldContent('title'); ?></h1>
<form class="panel fields editor" method="post" enctype="multipart/form-data" action="<?php echo e($product->exists ? route('admin.products.update', $product) : route('admin.products.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($product->exists): ?>
        <?php echo method_field('PUT'); ?>
        <input type="hidden" name="revision" value="<?php echo e(old('revision', $product->revision())); ?>">
    <?php endif; ?>
    <label>Наименование<input class="form-control" required name="name" maxlength="255" value="<?php echo e(old('name', $product->name)); ?>"></label>
    <div class="row g-3">
        <label class="col-md-4">Категория
            <select class="form-select" required name="category_id">
                <option value="">Выберите категорию</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $product->category_id) == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <label class="col-md-5">Производство<input class="form-control" required name="manufacturer" maxlength="120" value="<?php echo e(old('manufacturer', $product->manufacturer)); ?>"></label>
        <label class="col-md-3">Цена, ₽<input class="form-control" type="number" min="0.01" max="99999999.99" step="0.01" name="price" required value="<?php echo e(old('price', $product->price)); ?>"></label>
    </div>
    <?php $__currentLoopData = ['composition' => 'Состав', 'description' => 'Описание']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label><?php echo e($label); ?><textarea class="form-control" name="<?php echo e($key); ?>" maxlength="<?php echo e($key === 'description' ? 5000 : 2000); ?>" rows="3" required><?php echo e(old($key, $product->$key)); ?></textarea></label>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($product->exists): ?>
        <div><img class="thumb" src="<?php echo e(asset($product->image)); ?>" alt="Текущее фото">
            <label><input type="checkbox" id="replace"> Заменить фото</label>
        </div>
    <?php endif; ?>
    <label id="upload" <?php if($product->exists): ?> hidden <?php endif; ?>>Фото товара · JPG, PNG или WebP до 2 МБ
        <input type="file" accept="image/jpeg,image/png,image/webp" name="image" class="form-control" required <?php if($product->exists): echo 'disabled'; endif; ?>>
    </label>
    <fieldset>
        <legend>Размерный ряд и остатки</legend>
        <p>Отметьте размеры модели и введите число пар. Укажите 0, если размер закончился. Снятие отметки удалит размер из корзин.</p>
        <?php ($stocks = old('stock', $product->variants->pluck('stock','size_id')->all())); ?>
        <div class="stocks">
            <?php $__currentLoopData = $sizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($selected = isset($stocks[$size->id])); ?>
                <div>
                    <label><input class="form-check-input toggle" type="checkbox" <?php if($selected): echo 'checked'; endif; ?>> <?php echo e($size->label); ?></label>
                    <input class="form-control" type="number" name="stock[<?php echo e($size->id); ?>]" aria-label="Остаток размера <?php echo e($size->label); ?>" required min="0" max="9999" value="<?php echo e($stocks[$size->id] ?? 0); ?>" <?php if(!$selected): echo 'disabled'; endif; ?>>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </fieldset>
    <div class="d-flex gap-3"><button class="btn action">Сохранить товар</button>
        <a class="btn light" href="<?php echo e(route('admin.products.index')); ?>">Отмена</a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\OSPanel\domains\chudo-obuv\resources\views/admin/form.blade.php ENDPATH**/ ?>