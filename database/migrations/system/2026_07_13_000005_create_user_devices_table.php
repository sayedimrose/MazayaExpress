<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('user_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('device_name', 255)->nullable();
            $table->enum('device_type', ['mobile', 'desktop', 'tablet', 'unknown'])->default('unknown');
            $table->string('device_os', 100)->nullable();
            $table->string('os_version', 50)->nullable();
            $table->string('browser', 100)->nullable();
            $table->string('browser_version', 50)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('mac_address', 100)->nullable();
            $table->string('fingerprint', 255)->nullable();
            $table->boolean('is_trusted')->default(false);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'fingerprint']);
            $table->index(['user_id', 'is_trusted']);
            $table->index('ip_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_devices');
    }
};
