<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'satuan',
        'harga',
        'qty',
        'subtotal'
    ];

    public $timestamps = false;

    // ✅ relasi ke transaksi (BENAR)
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
