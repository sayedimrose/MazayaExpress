<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $connection = 'mysql';

    protected $table = 'items';

    public $timestamps = false;

    protected $fillable = [
        'barcode_no', 'item_no', 'unit_of_measure_code', 'item_description',
        'item_description_2', 'item_category_code', 'item_category_name',
        'ecommerce_category_code', 'ecommerce_category_name',
        'ecommerce_category_name_ar', 'sales_price', 'sales_code', 'price_includes_vat', 'has_image', 'status',
    ];
}
