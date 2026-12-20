<?php

use App\Models\{Product, Size};
use Illuminate\Support\Facades\{Artisan, DB};

// Проверка установки без изменения данных и без вывода пароля или ключа.
Artisan::command('shop:check', function () {
    $this->line('PHP CLI '.PHP_VERSION.' | Laravel '.app()->version());
    $this->line('APP_URL '.config('app.url'));
    $problems = [];
    if (!config('app.key')) {
        $problems[] = 'Выполните php artisan key:generate.';
    }
    foreach (['bootstrap/cache', 'storage/framework/views', 'storage/framework/sessions',
        'storage/framework/cache/data', 'storage/logs', 'public/uploads'] as $path) {
        if (!is_writable(base_path($path))) {
            $problems[] = 'Нет прав на запись в '.$path;
        }
    }
    $files = ['favicon.ico', 'images/logo.png', 'assets/shop.css', 'assets/shop.js',
        'assets/bootstrap.min.css', 'assets/bootstrap.bundle.min.js', 'assets/icons.svg',
        'assets/manrope-cyrillic.woff2', 'assets/manrope-latin.woff2'];
    try {
        $this->line('MySQL '.DB::selectOne('SELECT VERSION() AS version')->version.' | '.DB::connection()->getDatabaseName());
        $this->line('Товаров — '.Product::count().', размеров — '.Size::count());
        $files = array_merge($files, Product::pluck('image')->all());
        foreach (['users', 'variants', 'categories', 'cart_items', 'orders', 'order_items'] as $table) {
            DB::table($table)->count();
        }
    } catch (\Throwable $error) {
        $problems[] = 'Не удалось прочитать базу. Проверьте MySQL, .env и импорт SQL. Код '.$error->getCode();
    }
    foreach ($files as $file) {
        if (!is_readable(public_path($file))) {
            $problems[] = 'Не найден файл public/'.$file;
        }
    }
    foreach ($problems as $message) {
        $this->error($message);
    }
    if (!$problems) {
        $this->info('Проверка пройдена. Версию PHP для Apache проверьте отдельно в браузере.');
    }

    return count($problems) ? 1 : 0;
})->purpose('Проверить настройки, базу и локальные файлы магазина');
