<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturedProduct extends Model
{
    protected $connection = 'mysql';

    protected $table = 'featured_products';

    protected $fillable = [
        'item_no',
        'barcode_no',
        'unit_of_measure_code',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
