<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->boolean('has_image')->default(false)->after('price_includes_vat');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('has_image');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->string('image', 255)->nullable()->after('price_includes_vat');
        });
    }
};
