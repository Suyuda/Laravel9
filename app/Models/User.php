<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['surname', 'name', 'patronymic', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    public function getFullNameAttribute(): string
    {
        return "{$this->surname} {$this->name} {$this->patronymic}";
    }

    public function cart()
    {
        return $this->hasMany(CartItem::class);
    }
}
