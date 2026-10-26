<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status', 20)->default('pending')->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'payment_id')) {
                $table->string('payment_id', 64)->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('orders', 'payment_error')) {
                $table->string('payment_error', 255)->nullable()->after('payment_id');
            }
            if (!Schema::hasColumn('orders', 'gateway_payload')) {
                $table->text('gateway_payload')->nullable()->after('payment_error');
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('gateway_payload');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['payment_status', 'payment_id', 'payment_error', 'gateway_payload', 'paid_at'] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
