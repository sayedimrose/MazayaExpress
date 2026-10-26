<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public $timeout = 600;

    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('search_key', 500)->nullable()->after('item_description_2');
        });

        DB::connection('mysql')->statement('ALTER TABLE items ADD FULLTEXT INDEX items_desc_ft (item_description, item_description_2)');
        DB::connection('mysql')->statement('ALTER TABLE items ADD FULLTEXT INDEX items_barcode_ft (barcode_no)');
        DB::connection('mysql')->statement('ALTER TABLE items ADD FULLTEXT INDEX items_search_key_ft (search_key)');
    }

    public function down(): void
    {
        DB::connection('mysql')->statement('ALTER TABLE items DROP INDEX items_search_key_ft');
        DB::connection('mysql')->statement('ALTER TABLE items DROP INDEX items_barcode_ft');
        DB::connection('mysql')->statement('ALTER TABLE items DROP INDEX items_desc_ft');

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('search_key');
        });
    }
};
