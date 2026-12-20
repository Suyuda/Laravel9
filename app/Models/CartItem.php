<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    public $timestamps = false;
    protected $fillable = ['variant_id', 'quantity'];

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }

    public function getSubtotalAttribute(): string
    {
        return bcmul($this->variant->product->price, (string) $this->quantity, 2);
    }
}
