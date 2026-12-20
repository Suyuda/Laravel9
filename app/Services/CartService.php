<?php

namespace App\Services;

use App\Models\{Order, User, Variant};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    // Изменения одной корзины выполняются последовательно даже из разных вкладок.
    public function change(User $user, int $variantId, int $quantity, bool $add): void
    {
        DB::transaction(function () use ($user, $variantId, $quantity, $add) {
            User::lockForUpdate()->findOrFail($user->id);
            $variant = Variant::lockForUpdate()->findOrFail($variantId);
            $line = $user->cart()->where('variant_id', $variantId)->first();
            if (!$add && !$line) {
                abort(404);
            }
            $count = $quantity + ($add ? ($line->quantity ?? 0) : 0);
            if ($count > $variant->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Недостаточно пар. В наличии {$variant->stock}, в корзине уже ".($line->quantity ?? 0).'.',
                ]);
            }
            $user->cart()->updateOrCreate(['variant_id' => $variantId], ['quantity' => $count]);
        }, 3);
    }

    public function summary(User $user, bool $lock = false): array
    {
        $query = $user->cart()->orderBy('variant_id');
        if ($lock) {
            $query->lockForUpdate();
        }
        $items = $query->with([
            'variant' => function ($query) use ($lock) {
                if ($lock) {
                    $query->lockForUpdate();
                }
            },
            'variant.size',
            'variant.product' => function ($query) use ($lock) {
                if ($lock) {
                    $query->lockForUpdate();
                }
            },
        ])->get();
        $total = '0.00';
        $lines = [];
        $available = $items->isNotEmpty();
        foreach ($items as $item) {
            $total = bcadd($total, $item->subtotal, 2);
            $available = $available && $item->quantity <= $item->variant->stock;
            $lines[] = [$item->id, $item->quantity, $item->variant->product->price, $item->variant->product->name];
        }
        $revision = hash('sha256', json_encode($lines));
        return compact('items', 'total', 'available', 'revision');
    }

    public function checkout(User $user, string $revision): Order
    {
        return DB::transaction(function () use ($user, $revision) {
            User::lockForUpdate()->findOrFail($user->id);
            // Проверяем цены и остатки под блокировкой до первого списания.
            $cart = $this->summary($user, true);
            if (!$cart['available'] || $revision !== $cart['revision']) {
                throw ValidationException::withMessages([
                    'cart' => 'Корзина, цена или наличие изменились. Проверьте позиции перед оформлением.',
                ]);
            }
            $order = Order::create([
                'user_id' => $user->id, 'customer' => $user->full_name, 'total' => $cart['total'],
            ]);
            foreach ($cart['items'] as $item) {
                $variant = $item->variant;
                $order->items()->create([
                    'name' => $variant->product->name, 'size' => $variant->size->label,
                    'price' => $variant->product->price, 'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                ]);
                $variant->decrement('stock', $item->quantity);
            }
            $user->cart()->delete();
            return $order;
        }, 3);
    }
}
