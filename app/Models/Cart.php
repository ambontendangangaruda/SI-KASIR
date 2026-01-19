<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'unit_id',
        'satuan',
        'qty',
        'harga',
        'subtotal',
    ];

    // 🔗 RELASI KE PRODUK
    public function unit()
{
    return $this->belongsTo(ProductUnit::class, 'unit_id');
}

public function product()
{
    return $this->belongsTo(Product::class, 'product_id');
}
}