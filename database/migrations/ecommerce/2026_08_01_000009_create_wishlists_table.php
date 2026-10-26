<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->index();
            $table->string('item_no', 100);
            $table->string('uom', 50)->default('');
            $table->string('barcode', 100)->default('');
            $table->timestamps();

            $table->unique(['user_id', 'item_no', 'uom', 'barcode'], 'idx_wishlist_user_line');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
