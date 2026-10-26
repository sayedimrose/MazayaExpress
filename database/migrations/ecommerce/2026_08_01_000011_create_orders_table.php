<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->index();
            $table->string('order_number', 40)->unique();
            $table->string('status_code', 50)->default('pending')->index();
            $table->string('delivery_type', 20)->default('delivery');
            $table->string('payment_method', 20)->default('cod');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            $table->string('address_label', 100)->nullable();
            $table->text('address_full')->nullable();
            $table->string('landmark', 255)->nullable();
            $table->string('recipient_name', 100)->nullable();
            $table->string('recipient_phone', 50)->nullable();

            $table->string('branch_name', 100)->nullable();
            $table->string('pickup_date', 20)->nullable();
            $table->string('pickup_time', 50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
