<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->uuid('uuid')->unique();
            $table->string('name', 255);
            $table->string('username', 100)->nullable()->unique();
            $table->string('email', 255)->unique();
            $table->string('phone', 50)->nullable()->unique();
            $table->string('phone_country_code', 5)->nullable();
            $table->string('password', 255);
            $table->string('avatar', 500)->nullable();
            $table->enum('type', ['customer', 'staff', 'admin'])->default('customer');
            $table->enum('status', ['active', 'inactive', 'suspended', 'banned'])->default('active');
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->text('last_user_agent')->nullable();
            $table->boolean('is_super_admin')->default(false);
            $table->string('locale', 10)->default('en');
            $table->string('timezone', 50)->default('UTC');
            $table->json('metadata')->nullable();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['company_id', 'type', 'status']);
            $table->index(['email', 'status']);
            $table->index('uuid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
