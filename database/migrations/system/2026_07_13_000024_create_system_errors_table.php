<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('system_errors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('level', ['debug', 'info', 'warning', 'error', 'critical'])->default('error');
            $table->text('message');
            $table->longText('stack_trace')->nullable();
            $table->string('file', 500)->nullable();
            $table->integer('line')->nullable();
            $table->string('code', 50)->nullable();
            $table->text('url')->nullable();
            $table->json('request_data')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'level', 'created_at']);
            $table->index('level');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_errors');
    }
};
