<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::create('return_requests', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('order_id')->unsigned()->index();
            $table->bigInteger('user_id')->unsigned()->nullable()->index();
            $table->string('type', 20)->default('full');
            $table->text('reason')->nullable();
            $table->json('items')->nullable();
            $table->decimal('refund_amount', 12, 2)->default(0);
            $table->string('status', 30)->default('pending_review')->index();
            $table->string('refund_method', 20)->nullable();
            $table->string('moyasar_refund_id', 100)->nullable();
            $table->text('refund_error')->nullable();
            $table->text('reject_reason')->nullable();
            $table->bigInteger('processed_by')->unsigned()->nullable();
            $table->bigInteger('approved_by')->unsigned()->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->string('otp_code', 100)->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_requests');
    }
};
