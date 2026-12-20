<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'manufacturer', 'name', 'image', 'description', 'composition', 'price'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(Variant::class)->orderBy('size_id');
    }

    public function getStockAttribute(): int
    {
        return $this->variants->sum('stock');
    }

    // Позволяет заметить покупку или правку, пока открыт редактор.
    public function revision(): string
    {
        return hash('sha256', json_encode([$this->getAttributes(), $this->variants->pluck('stock', 'size_id')]));
    }
}
