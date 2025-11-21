<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'style',
        'size_ml',
        'price',
        'stock',
        'active',
        'image_path', // <- AÑADIR ESTO
    ];
}

