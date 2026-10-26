<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::create('category_icons', function (Blueprint $table) {
            $table->id();
            $table->string('ecommerce_category_code', 100);
            $table->string('icon', 50)->nullable();
            $table->timestamps();
            $table->unique('ecommerce_category_code', 'uk_category_icons_ecommerce_category_code');
        });

        $seen = [];
        foreach (DB::table('categories')
            ->whereNotNull('icon')
            ->where('icon', '!=', '')
            ->select('ecommerce_category_code', 'icon')
            ->orderBy('id')
            ->get() as $row) {
            if (isset($seen[$row->ecommerce_category_code])) {
                continue;
            }
            $seen[$row->ecommerce_category_code] = true;

            DB::table('category_icons')->insert([
                'ecommerce_category_code' => $row->ecommerce_category_code,
                'icon' => $row->icon,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('category_icons');
    }
};
