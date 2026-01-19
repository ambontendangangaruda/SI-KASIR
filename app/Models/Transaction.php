<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    public $timestamps = false;

    protected $casts = [
    'created_at' => 'datetime',
];

    protected $fillable = [
        'user_id',
        'total',
        'bayar',
        'kembalian',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
