<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\{Category, Product, Size};
use Illuminate\Support\Facades\{DB, File};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'variants'])->orderByDesc('id')->get();
        return view('admin.index', compact('products'));
    }

    public function create()
    {
        return $this->edit(new Product());
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $sizes = Size::orderBy('id')->get();
        return view('admin.form', compact('product', 'categories', 'sizes'));
    }

    public function store(ProductRequest $request)
    {
        return $this->save($request, new Product());
    }

    public function update(ProductRequest $request, Product $product)
    {
        return $this->save($request, $product);
    }

    private function save(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $stock = $data['stock'];
        unset($data['stock'], $data['revision'], $data['image']);
        $oldImage = $product->image;
        if ($file = $request->file('image')) {
            $filename = Str::uuid().'.'.$file->extension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = 'uploads/'.$filename;
        }

        try {
            DB::transaction(function () use ($product, $data, $stock, $request) {
                if ($product->exists) {
                    $product = Product::lockForUpdate()->findOrFail($product->id);
                    $product->setRelation('variants', $product->variants()->lockForUpdate()->get());
                    if ($request->revision !== $product->revision()) {
                        throw ValidationException::withMessages([
                            'revision' => 'Товар или остатки изменились. Откройте редактор заново из списка товаров.',
                        ]);
                    }
                }
                $product->fill($data)->save();
                // Сохраняем идентификаторы существующих размеров и связи с корзинами.
                $product->variants()->whereNotIn('size_id', array_keys($stock))->delete();
                foreach ($stock as $size => $count) {
                    $product->variants()->updateOrCreate(['size_id' => $size], ['stock' => $count]);
                }
            });
        } catch (\Throwable $error) {
            $this->removeUpload($data['image'] ?? null);
            throw $error;
        }
        if (isset($data['image'])) {
            $this->removeUpload($oldImage);
        }
        return redirect()->route('admin.products.index')->with('success', 'Товар сохранён.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        $this->removeUpload($product->image);
        return redirect()->route('admin.products.index')->with('success', 'Товар удалён из каталога.');
    }

    private function removeUpload(?string $image)
    {
        // Оригиналы из media нужны для повторного заполнения базы.
        if ($image && str_starts_with($image, 'uploads/')) {
            File::delete(public_path($image));
        }
    }
}
