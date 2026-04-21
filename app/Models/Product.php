<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'image',
        'type',
        'brand',
        'description',
        'old_price',
        'new_price',
        'stock',
    ];
}
