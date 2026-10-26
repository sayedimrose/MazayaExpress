<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::create('ecommerce_categories', function (Blueprint $table) {
            $table->id();
            $table->string('category_code', 100);
            $table->string('category_name', 500);
            $table->string('ecommerce_category_code', 100);
            $table->string('ecommerce_category_name', 500);
            $table->string('ecommerce_category_name_ar', 500);
            $table->string('status', 50);
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);
            $table->unique('category_code', 'uk_category_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecommerce_categories');
    }
};
