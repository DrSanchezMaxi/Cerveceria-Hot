<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // Desbloqueamos asignación masiva
    protected $guarded = [];

    // (opcional) casteos útiles
    protected $casts = [
        'qty'        => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }
}
