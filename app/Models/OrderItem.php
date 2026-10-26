<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $connection = 'mysql';

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'item_no',
        'uom',
        'barcode',
        'product_name',
        'price',
        'qty',
        'subtotal',
    ];
}
