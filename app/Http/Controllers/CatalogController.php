<?php

namespace App\Http\Controllers;

use App\Models\{Product, Category};
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variants']);
        $filters = [];
        $categories = [];

        // Запрос с параметрами в адресной строке не даёт гостю доступ к фильтрам.
        if ($request->user()) {
            $categories = Category::orderBy('name')->get();
            $filters = $request->validate([
                'q' => 'nullable|string|max:255',
                'category' => 'nullable|integer|exists:categories,id',
                'sort' => 'nullable|in:asc,desc',
            ]);
            if (($filters['q'] ?? '') !== '') {
                $query->where('name', 'like', '%'.addcslashes($filters['q'], '%_\\').'%');
            }
            if (!empty($filters['category'])) {
                $query->where('category_id', $filters['category']);
            }
            if (!empty($filters['sort'])) {
                $query->orderBy('price', $filters['sort']);
            }
        }
        $products = $query->orderBy('id')->get();
        return view('catalog', compact('products', 'categories', 'filters'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'variants.size']);
        return view('product', compact('product'));
    }

    public function api()
    {
        $products = Product::with(['category', 'variants.size'])->orderBy('id')->get();
        return response()->json($products->map(fn ($p) => [
            'id' => $p->id, 'name' => $p->name, 'category' => $p->category->name,
            'manufacturer' => $p->manufacturer, 'description' => $p->description,
            'composition' => $p->composition, 'image' => asset($p->image),
            'price' => $p->price, 'currency' => 'RUB', 'quantity' => $p->stock,
            'sizes' => $p->variants->map(fn ($v) => [
                'size' => $v->size->label, 'quantity' => $v->stock, 'available' => $v->stock > 0,
            ]),
        ]), 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
