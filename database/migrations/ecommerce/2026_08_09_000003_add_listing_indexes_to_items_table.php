<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $timeout = 300;

    public function up(): void
    {
        Schema::connection('mysql')->table('items', function (Blueprint $table) {
            $table->index(['has_image'], 'items_has_image_idx');
            $table->index(['ecommerce_category_code', 'has_image'], 'items_cat_has_image_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('mysql')->table('items', function (Blueprint $table) {
            $table->dropIndex('items_has_image_idx');
            $table->dropIndex('items_cat_has_image_idx');
        });
    }
};
