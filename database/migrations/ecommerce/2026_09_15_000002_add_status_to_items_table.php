<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::connection('mysql')->table('items', function (Blueprint $table) {
            $table->string('status', 20)->default('active');
        });
    }

    public function down(): void
    {
        Schema::connection('mysql')->table('items', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};