<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::connection('mysql')->table('offer_lines', function (Blueprint $table) {
            $table->unsignedInteger('min_order_qty')->after('offer_price')->default(1);
            $table->unsignedInteger('max_order_qty')->after('min_order_qty')->nullable();
        });
    }

    public function down(): void
    {
        Schema::connection('mysql')->table('offer_lines', function (Blueprint $table) {
            $table->dropColumn('min_order_qty', 'max_order_qty');
        });
    }
};