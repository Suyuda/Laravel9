<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('surname', 80);
            $t->string('name', 80);
            $t->string('patronymic', 80);
            $t->string('email')->unique();
            $t->string('password');
            $t->enum('role', ['buyer', 'admin'])->default('buyer');
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
        });
        Schema::create('sizes', function (Blueprint $t) {
            $t->id();
            $t->string('label', 5)->unique();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained();
            $t->string('manufacturer', 120);
            $t->string('name');
            $t->string('image');
            $t->text('composition');
            $t->text('description');
            $t->decimal('price', 10, 2);
            $t->timestamps();
        });

        // Отсутствие строки означает, что размер не входит в ряд модели.
        // Нулевой остаток означает временно недоступный размер.
        Schema::create('variants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('size_id')->constrained();
            $t->unsignedSmallInteger('stock');
            $t->unique(['product_id', 'size_id']);
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('variant_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('quantity');
            $t->unique(['user_id', 'variant_id']);
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('customer');
            $t->decimal('total', 18, 2);
            $t->timestamps();
        });

        // Снимок позиции сохраняется даже при удалении модели из каталога.
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('size', 5);
            $t->decimal('price', 10, 2);
            $t->unsignedSmallInteger('quantity');
            $t->decimal('subtotal', 16, 2);
        });
    }

    public function down()
    {
        foreach (['order_items', 'orders', 'cart_items', 'variants', 'products', 'sizes', 'categories', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
