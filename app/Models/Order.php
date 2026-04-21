<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'orders';
    protected $fillable = [
        'product_id',
        'customer_name',
        'phone',
        'backup_phone',
        'quantity',
        'address',
        'notes',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
