<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        DB::connection('mysql')->table('categories')
            ->where('category_code', '16')
            ->where('ecommerce_category_name', 'Tobacco')
            ->update(['status' => 'inactive']);
    }

    public function down(): void
    {
        DB::connection('mysql')->table('categories')
            ->where('category_code', '16')
            ->where('ecommerce_category_name', 'Tobacco')
            ->update(['status' => 'active']);
    }
};
