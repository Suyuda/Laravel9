<?php

namespace App\Http\Requests;

use App\Models\Size;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()?->role === 'admin';
    }

    public function rules()
    {
        $editing = (bool) $this->route('product');
        $keys = Size::pluck('id')->implode(',');
        return [
            'category_id' => 'required|integer|exists:categories,id',
            'manufacturer' => 'required|string|max:120',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'composition' => 'required|string|max:2000',
            'price' => ['required', 'numeric', 'min:0.01', 'regex:/^\d{1,8}(\.\d{1,2})?$/'],
            'stock' => ['required', 'array:'.$keys, 'min:1'],
            'stock.*' => 'required|integer|between:0,9999',
            // Если файл не меняется, при редактировании используется текущее фото.
            'image' => [$editing ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'revision' => $editing ? 'required|string|size:64' : 'prohibited',
        ];
    }

    public function messages()
    {
        return [
            'price.regex' => 'Введите цену до 99 999 999,99 ₽ с точностью до копеек.',
            'stock.required' => 'Отметьте хотя бы один размер и укажите остаток.',
            'stock.array' => 'Выберите размеры из предложенного списка.',
            'stock.*.between' => 'Остаток должен быть от 0 до 9999 пар.',
        ];
    }
}
