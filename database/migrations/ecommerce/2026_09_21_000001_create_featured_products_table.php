<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::connection('mysql')->create('featured_products', function (Blueprint $table) {
            $table->id();
            $table->string('item_no', 100);
            $table->string('barcode_no', 100)->nullable();
            $table->string('unit_of_measure_code', 50)->default('');
            $table->integer('sort_order')->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->unique(['item_no', 'barcode_no', 'unit_of_measure_code'], 'uq_featured_item_variant');
            $table->index('status', 'idx_featured_status');
            $table->index('sort_order', 'idx_featured_sort');
        });
    }

    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('featured_products');
    }
};
