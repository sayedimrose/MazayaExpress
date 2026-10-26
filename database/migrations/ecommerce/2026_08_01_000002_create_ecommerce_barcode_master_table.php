<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::create('ecommerce_barcode_master', function (Blueprint $table) {
            $table->id();
            $table->string('barcode_no', 100);
            $table->string('item_no', 100);
            $table->string('unit_of_measure_code', 50);
            $table->string('item_description', 500)->nullable();
            $table->string('item_description_2', 500)->nullable();
            $table->string('item_category_code', 100)->nullable();
            $table->string('item_category_name', 500)->default('');
            $table->string('ecommerce_category_code', 100)->default('');
            $table->string('ecommerce_category_name', 500)->default('');
            $table->string('ecommerce_category_name_ar', 500)->default('');
            $table->decimal('sales_price', 16, 2)->default(0);
            $table->string('sales_code', 100)->default('');
            $table->string('price_includes_vat', 3)->default('');
            $table->index('item_no', 'idx_item_no');
            $table->index('barcode_no', 'idx_barcode_no');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecommerce_barcode_master');
    }
};
