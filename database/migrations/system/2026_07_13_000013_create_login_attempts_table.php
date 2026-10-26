<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email', 255)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device_fingerprint', 255)->nullable();
            $table->enum('attempt_type', ['login', '2fa', 'otp', 'social'])->default('login');
            $table->enum('status', ['success', 'failure', 'locked', 'blocked'])->default('failure');
            $table->string('failure_reason', 255)->nullable();
            $table->string('location_city', 100)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['company_id', 'status', 'created_at']);
            $table->index(['user_id', 'status']);
            $table->index('ip_address');
            $table->index('email');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
    }
};
