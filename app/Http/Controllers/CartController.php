<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function index(Request $request, CartService $cart)
    {
        return view('cart', $cart->summary($request->user()));
    }

    public function store(Request $request, CartService $cart)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'variant_id' => ['required', 'integer', Rule::exists('variants', 'id')
                ->where('product_id', (int) $request->input('product_id'))],
            'quantity' => 'required|integer|between:1,9999',
        ]);
        $cart->change($request->user(), $data['variant_id'], $data['quantity'], true);
        return redirect()->route('cart')->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request, Variant $variant, CartService $cart)
    {
        $data = $request->validate(['quantity' => 'required|integer|between:1,9999']);
        $cart->change($request->user(), $variant->id, $data['quantity'], false);
        return redirect()->route('cart')->with('success', 'Количество изменено.');
    }

    public function destroy(Request $request, Variant $variant)
    {
        $request->user()->cart()->where('variant_id', $variant->id)->delete();
        return redirect()->route('cart')->with('success', 'Позиция удалена.');
    }

    public function clear(Request $request)
    {
        $request->user()->cart()->delete();
        return redirect()->route('cart')->with('success', 'Корзина очищена.');
    }
}
