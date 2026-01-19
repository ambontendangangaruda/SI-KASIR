<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama',
        'stok',
    ];

    public function units()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}
