<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $connection = 'mysql';

    protected $table = 'categories';

    protected $fillable = [
        'category_code', 'category_name', 'ecommerce_category_code',
        'ecommerce_category_name', 'ecommerce_category_name_ar', 'status', 'icon',
    ];
}
