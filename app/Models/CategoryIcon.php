<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryIcon extends Model
{
    protected $connection = 'mysql';

    protected $table = 'category_icons';

    protected $fillable = [
        'ecommerce_category_code', 'icon',
    ];
}
