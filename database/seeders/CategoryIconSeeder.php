<?php

namespace Database\Seeders;

use App\Models\CategoryIcon;
use Illuminate\Database\Seeder;

class CategoryIconSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'ECAT01' => 'beverages',
            'ECAT02' => 'groceries',
            'ECAT03' => 'dairy',
            'ECAT04' => 'frozen',
            'ECAT05' => 'health',
            'ECAT06' => 'default',
            'ECAT07' => 'meat',
            'ECAT08' => 'bakery',
            'ECAT09' => 'roastery',
            'ECAT10' => 'deli',
            'ECAT11' => 'home',
            'ECAT12' => 'stationery',
            'ECAT13' => 'toys',
            'ECAT14' => 'travel',
            'ECAT15' => 'electronics',
            'ECAT16' => 'appliances',
            'ECAT17' => 'fashion',
            'ECAT18' => 'produce',
            'ECAT19' => 'local',
            'ECAT20' => 'gifts',
            'ECAT21' => 'loyalty',
            'ECAT22' => 'pets',
        ];

        foreach ($map as $code => $icon) {
            CategoryIcon::updateOrCreate(
                ['ecommerce_category_code' => $code],
                ['icon' => $icon]
            );
        }
    }
}
