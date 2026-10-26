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
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique('idx_cart_user_item');
            $table->string('uom', 50)->default('');
            $table->string('barcode', 100)->default('');
        });

        DB::table('cart_items')->orderBy('id')->get(['id', 'item_no'])->each(function ($row) {
            $item = DB::table('items')
                ->where('item_no', $row->item_no)
                ->orderBy('id')
                ->first(['unit_of_measure_code', 'barcode_no']);

            if ($item) {
                DB::table('cart_items')->where('id', $row->id)->update([
                    'uom' => $item->unit_of_measure_code,
                    'barcode' => $item->barcode_no,
                ]);
            }
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->unique(['user_id', 'item_no', 'uom', 'barcode'], 'idx_cart_user_line');
        });
    }

    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique('idx_cart_user_line');
            $table->dropColumn(['uom', 'barcode']);
            $table->unique(['user_id', 'item_no'], 'idx_cart_user_item');
        });
    }
};
