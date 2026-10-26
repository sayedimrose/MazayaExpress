<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('house_apt', 100)->nullable()->after('address_line2');
            $table->string('room_office', 100)->nullable()->after('house_apt');
            $table->string('landmark', 255)->nullable()->after('room_office');
        });
    }

    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropColumn(['house_apt', 'room_office', 'landmark']);
        });
    }
};
