<?php

namespace Database\Seeders;

use App\Models\{Category, Product, Size, User};
use App\Services\CartService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Данные из двух таблиц media дополнены учебными остатками.
        $data = json_decode(file_get_contents(__DIR__.'/catalog.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($data['sizes'] as $label) {
            Size::create(compact('label'));
        }
        foreach ($data['products'] as $row) {
            $row['category_id'] = Category::firstOrCreate(['name' => $row['category']])->id;
            $variants = $row['variants'];
            unset($row['category'], $row['variants']);
            Product::create($row)->variants()->createMany($variants);
        }
        foreach ([
            ['Смирнова', 'Анна', 'Игоревна', 'buyer@example.test', 'Buyer2026!', 'buyer'],
            ['Орлов', 'Иван', 'Петрович', 'admin@example.test', 'Admin2026!', 'admin'],
            ['Зотов', 'Пётр', 'Андреевич', 'petr@example.test', bin2hex(random_bytes(20)), 'buyer'],
        ] as [$surname, $name, $patronymic, $email, $demo, $role]) {
            $password = Hash::make($demo);
            $user = User::create(compact('surname', 'name', 'patronymic', 'email', 'password', 'role'));
            if ($role === 'buyer') {
                $user->cart()->create(['variant_id' => $user->id === 1 ? 2 : 10, 'quantity' => 1]);
                $cart = app(CartService::class);
                $cart->checkout($user, $cart->summary($user)['revision']);
            }
        }
    }
}
